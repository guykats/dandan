<?php

namespace App\Game;

use App\Models\KidProfile;
use App\Models\Round;
use App\Models\StationProgress;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GameService
{
    public function __construct(private QuestionGenerator $generator) {}

    /** The track a kid plays in a subject, according to the kid's grade. */
    public function trackFor(KidProfile $kid, string $subject): Track
    {
        return Curriculum::track($subject, $kid->grade);
    }

    /** @return Collection<int, StationProgress> keyed by station id */
    private function progress(KidProfile $kid, Track $track): Collection
    {
        return StationProgress::query()
            ->where('kid_profile_id', $kid->id)
            ->where('track', $track->key())
            ->get()
            ->keyBy('station');
    }

    /** A station is open when it is the first one or the previous one has at least one star. */
    public function isUnlocked(KidProfile $kid, Track $track, int $stationId, ?Collection $progress = null): bool
    {
        if ($stationId === 1) {
            return true;
        }

        $progress ??= $this->progress($kid, $track);

        return ($progress->get($stationId - 1)?->best_stars ?? 0) >= 1;
    }

    /**
     * Map data for the journey screen.
     *
     * @return array{stations: list<array<string, mixed>>, current: int}
     */
    public function journey(KidProfile $kid, Track $track): array
    {
        $progress = $this->progress($kid, $track);
        $stations = [];
        $current = null;

        foreach ($track->stations() as $station) {
            $best = $progress->get($station['id'])?->best_stars ?? 0;
            $unlocked = $this->isUnlocked($kid, $track, $station['id'], $progress);

            if ($current === null && $unlocked && $best === 0) {
                $current = $station['id'];
            }

            $stations[] = [
                'id' => $station['id'],
                'world' => $station['world'],
                'title' => $station['title'],
                'boss' => $station['boss'],
                'bestStars' => $best,
                'unlocked' => $unlocked,
            ];
        }

        return ['stations' => $stations, 'current' => $current ?? $track->count()];
    }

    /**
     * Create a new round with stored answers and return it with its questions.
     *
     * @return array{round: Round, questions: list<array<string, mixed>>}
     */
    public function startRound(KidProfile $kid, Track $track, int $stationId): array
    {
        $size = (int) config('dandan.round_size');
        $questions = $this->generator->forStation($track, $stationId, $size, (int) config('dandan.choices'));

        $round = DB::transaction(function () use ($kid, $track, $stationId, $size, $questions) {
            $round = Round::create([
                'kid_profile_id' => $kid->id,
                'track' => $track->key(),
                'station' => $stationId,
                'size' => $size,
            ]);

            foreach ($questions as $i => $q) {
                $equation = $q['type'] === 'equation' ? $q['data'] : null;

                $round->attempts()->create([
                    'position' => $i,
                    'type' => $q['type'],
                    'skill' => $q['skill'],
                    'label' => $q['label'],
                    'operation' => $equation['op'] ?? null,
                    'a' => $equation['a'] ?? null,
                    'b' => $equation['b'] ?? null,
                    'answer' => $q['answer'],
                ]);
            }

            return $round;
        });

        return ['round' => $round, 'questions' => $questions];
    }

    /**
     * Record results for a round. Correctness is judged against the stored answers,
     * never against what the client claims.
     *
     * @param  list<array{first_choice: int, mistakes: int}>  $results
     * @return array<string, mixed>
     */
    public function finishRound(Round $round, array $results): array
    {
        return DB::transaction(function () use ($round, $results) {
            $kid = $round->kid()->lockForUpdate()->firstOrFail();
            $track = Curriculum::fromKey($round->track) ?? Curriculum::track('math', 1);
            $stickersBefore = $kid->stickersUnlocked();
            $correct = 0;

            foreach ($round->attempts as $attempt) {
                $result = $results[$attempt->position] ?? null;
                $firstChoice = $result['first_choice'] ?? null;
                $isCorrect = $firstChoice !== null && (int) $firstChoice === $attempt->answer;

                $attempt->update([
                    'first_choice' => $firstChoice,
                    'mistakes' => (int) ($result['mistakes'] ?? 0),
                    'correct_first_try' => $isCorrect,
                ]);

                $correct += $isCorrect ? 1 : 0;
            }

            $rating = Curriculum::rating($correct, $round->size);

            // One collection star per exercise answered correctly on the first try.
            $round->update([
                'correct_first_try' => $correct,
                'stars' => $correct,
                'rating' => $rating,
                'finished_at' => now(),
            ]);

            $kid->stars += $correct;
            $kid->save();

            $progress = StationProgress::query()->firstOrNew([
                'kid_profile_id' => $kid->id,
                'track' => $track->key(),
                'station' => $round->station,
            ]);
            $firstPass = $rating >= 1 && $progress->completed_at === null;
            $progress->plays += 1;
            $progress->best_stars = max($progress->best_stars, $rating);
            if ($firstPass) {
                $progress->completed_at = now();
            }
            $progress->save();

            $station = $track->find($round->station);
            $nextId = $round->station + 1;
            $hasNext = $track->find($nextId) !== null;

            return [
                'correct' => $correct,
                'stars' => $correct,
                'rating' => $rating,
                'best_rating' => $progress->best_stars,
                'passed' => $rating >= 1,
                'first_pass' => $firstPass,
                'next_station' => $rating >= 1 && $hasNext ? $nextId : null,
                // Passing a world's challenge for the first time opens the next world.
                'world_completed' => $firstPass && $station['boss'] ? $station['world'] : null,
                'journey_completed' => $firstPass && ! $hasNext,
                'total_stars' => $kid->stars,
                'stickers_before' => $stickersBefore,
                'stickers_after' => $kid->stickersUnlocked(),
            ];
        });
    }

    /** Parent override: mark every station before $stationId as passed so it becomes playable. */
    public function unlockUpTo(KidProfile $kid, Track $track, int $stationId): void
    {
        DB::transaction(function () use ($kid, $track, $stationId) {
            for ($id = 1; $id < $stationId; $id++) {
                $progress = StationProgress::query()->firstOrNew([
                    'kid_profile_id' => $kid->id,
                    'track' => $track->key(),
                    'station' => $id,
                ]);
                if ($progress->best_stars < 1) {
                    $progress->best_stars = 1;
                    $progress->completed_at ??= now();
                    $progress->save();
                }
            }
        });
    }
}
