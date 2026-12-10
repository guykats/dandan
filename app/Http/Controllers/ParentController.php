<?php

namespace App\Http\Controllers;

use App\Game\CurrentKid;
use App\Game\Curriculum;
use App\Game\GameService;
use App\Models\Attempt;
use App\Models\KidProfile;
use App\Models\Round;
use App\Models\StationProgress;
use App\Speech\Speech;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ParentController extends Controller
{
    private const SESSION_KEY = 'parent_unlocked_until';

    public static function isUnlocked(Request $request): bool
    {
        $until = $request->session()->get(self::SESSION_KEY);

        return $until && now()->timestamp < $until;
    }

    public function show(Request $request, GameService $game): Response
    {
        $kids = KidProfile::query()->orderBy('id')->get();
        $kid = $kids->firstWhere('id', (int) $request->query('kid')) ?? $kids->first();
        $subject = array_key_exists((string) $request->query('subject'), Curriculum::SUBJECTS) ? (string) $request->query('subject') : 'math';
        $grade = (int) $request->query('grade', 0);
        $grade = array_key_exists($grade, Curriculum::GRADES) ? $grade : ($kid?->grade ?? 1);

        return Inertia::render('Parent', [
            'kids' => $kids->map(fn (KidProfile $k) => [
                'id' => $k->id,
                'name' => $k->name,
                'grade' => $k->grade,
                'avatar' => $k->avatar,
                'stars' => $k->stars,
            ]),
            'avatars' => KidProfile::AVATARS,
            'subjects' => Curriculum::SUBJECTS,
            'selected' => $kid ? $this->kidReport($kid, $subject, $grade, $game) : null,
            'unlockMinutes' => (int) config('dandan.parent_unlock_minutes'),
            'voiceLab' => ($tts = Speech::fromConfig()) ? [
                'voices' => $tts->availableVoices(),
                'defaultVoice' => $tts->voice(),
                'defaultMode' => config('dandan.tts.numbers'),
                'rates' => config('dandan.tts.rates'),
                'defaultRate' => (float) config('dandan.tts.rate'),
                'defaultVocalize' => (bool) config('dandan.tts.vocalize'),
            ] : null,
        ]);
    }

    /** @return array<string, mixed> progress and statistics of one kid in one subject */
    private function kidReport(KidProfile $kid, string $subject, int $grade, GameService $game): array
    {
        $track = Curriculum::track($subject, $grade);
        $finished = Round::query()->finished()->where('kid_profile_id', $kid->id)->where('track', $track->key());
        $attempts = Attempt::query()->whereHas('round', fn ($q) => $q->finished()->where('kid_profile_id', $kid->id)->where('track', $track->key()));

        $bySkill = (clone $attempts)
            ->select('skill', DB::raw('COUNT(*) as total'), DB::raw('SUM(CASE WHEN correct_first_try THEN 1 ELSE 0 END) as correct'))
            ->groupBy('skill')
            ->get()
            ->mapWithKeys(fn ($row) => [$row->skill => [
                'total' => (int) $row->total,
                'correct' => (int) $row->correct,
            ]]);

        $toughest = (clone $attempts)
            ->select('label', DB::raw('COUNT(*) as seen'), DB::raw('SUM(mistakes) as mistakes'))
            ->where('mistakes', '>', 0)
            ->whereNotNull('label')
            ->groupBy('label')
            ->orderByDesc('mistakes')
            ->limit(8)
            ->get()
            ->map(fn ($row) => [
                'label' => $row->label,
                'seen' => (int) $row->seen,
                'mistakes' => (int) $row->mistakes,
            ]);

        $journey = $game->journey($kid, $track);
        $passed = collect($journey['stations'])->where('bestStars', '>=', 1);

        $recentRounds = (clone $finished)
            ->latest('finished_at')
            ->latest('id')
            ->limit(15)
            ->get(['id', 'station', 'size', 'correct_first_try', 'finished_at'])
            ->reverse()
            ->values()
            ->map(fn (Round $r) => [
                'id' => $r->id,
                'station' => $r->station,
                'stationTitle' => $track->find($r->station)['title'] ?? '',
                'size' => $r->size,
                'correct' => $r->correct_first_try,
                'finishedAt' => $r->finished_at->toIso8601String(),
            ]);

        return [
            'kid' => [
                'id' => $kid->id,
                'name' => $kid->name,
                'grade' => $kid->grade,
                'gradeLabel' => Curriculum::GRADES[Curriculum::normalizeGrade($kid->grade)],
                'stars' => $kid->stars,
                'stickers' => $kid->stickersUnlocked(),
            ],
            'subject' => $subject,
            'grade' => $track->grade,
            // Grades this kid has played in this subject, for the parent's grade tabs.
            'playedGrades' => StationProgress::query()->where('kid_profile_id', $kid->id)->where('track', 'like', "{$subject}-%")
                ->distinct()->pluck('track')->map(fn ($t) => (int) explode('-', $t)[1])->sort()->values(),
            'journey' => [
                'current' => $journey['current'],
                'currentTitle' => $track->find($journey['current'])['title'],
                'passed' => $passed->count(),
                'stationStars' => $passed->sum('bestStars'),
                'total' => $track->count(),
                'stations' => collect($journey['stations'])->map(fn ($s) => ['id' => $s['id'], 'title' => $s['title'], 'world' => $s['world']])->all(),
            ],
            'worlds' => $track->worlds,
            'skills' => Curriculum::SKILLS[$subject],
            'stats' => [
                'rounds' => (clone $finished)->count(),
                'bySkill' => $bySkill,
                'toughest' => $toughest,
                'recentRounds' => $recentRounds,
            ],
        ];
    }

    public function unlock(Request $request): RedirectResponse
    {
        $request->validate(['pin' => ['required', 'string', 'max:12']]);

        $key = 'parent-pin:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors(['pin' => "יותר מדי ניסיונות. נסו שוב בעוד {$seconds} שניות"]);
        }

        $pin = (string) config('dandan.parent_pin');
        if ($pin === '') {
            return back()->withErrors(['pin' => 'לא הוגדר קוד הורה בשרת (PARENT_PIN)']);
        }

        if (! hash_equals($pin, (string) $request->input('pin'))) {
            RateLimiter::hit($key, 60);

            return back()->withErrors(['pin' => 'הקוד לא נכון']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->session()->put(
            self::SESSION_KEY,
            now()->addMinutes((int) config('dandan.parent_unlock_minutes'))->timestamp,
        );

        return redirect()->route('parent');
    }

    public function lock(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SESSION_KEY);

        return redirect()->route('home');
    }

    public function storeKid(Request $request): RedirectResponse
    {
        $kid = KidProfile::create($this->validateKid($request));

        return redirect()->route('parent', ['kid' => $kid->id]);
    }

    public function updateKid(Request $request, KidProfile $kid): RedirectResponse
    {
        $kid->update($this->validateKid($request));

        return back();
    }

    public function destroyKid(Request $request, KidProfile $kid): RedirectResponse
    {
        if ($request->session()->get(CurrentKid::SESSION_KEY) === $kid->id) {
            CurrentKid::forget();
        }
        // Rounds, attempts and progress go with the kid (cascading foreign keys).
        DB::transaction(function () use ($kid) {
            Attempt::query()->whereIn('round_id', $kid->rounds()->select('id'))->delete();
            $kid->rounds()->delete();
            $kid->progress()->delete();
            $kid->delete();
        });

        return redirect()->route('parent');
    }

    public function unlockTo(Request $request, KidProfile $kid, GameService $game): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', Rule::in(array_keys(Curriculum::SUBJECTS))],
            'grade' => ['nullable', 'integer', Rule::in(array_keys(Curriculum::GRADES))],
            'station' => ['required', 'integer', 'min:1'],
        ]);
        $track = Curriculum::track($validated['subject'], (int) ($validated['grade'] ?? $kid->grade));
        abort_if($validated['station'] > $track->count(), 422);

        $game->unlockUpTo($kid, $track, (int) $validated['station']);

        return back();
    }

    /** Clears one kid's stars, stickers and history in every subject. */
    public function reset(KidProfile $kid): RedirectResponse
    {
        DB::transaction(function () use ($kid) {
            Attempt::query()->whereIn('round_id', $kid->rounds()->select('id'))->delete();
            $kid->rounds()->delete();
            $kid->progress()->delete();
            $kid->update(['stars' => 0]);
        });

        return back();
    }

    /** @return array{name: string, grade: int, avatar: string} */
    private function validateKid(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:40'],
            'grade' => ['required', 'integer', Rule::in(array_keys(Curriculum::GRADES))],
            'avatar' => ['required', 'string', Rule::in(KidProfile::AVATARS)],
        ], [
            'name.required' => 'צריך לכתוב שם',
        ]);
    }
}
