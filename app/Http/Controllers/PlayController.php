<?php

namespace App\Http\Controllers;

use App\Game\Curriculum;
use App\Game\GameService;
use App\Models\KidProfile;
use App\Models\Round;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PlayController extends Controller
{
    public function __construct(private GameService $game) {}

    /** "Play" without a station continues the journey where the kid left off. */
    public function continue(Request $request, string $subject): RedirectResponse
    {
        $kid = $this->kid($request);
        $track = $this->game->trackFor($kid, $subject);

        return redirect()->route('play', ['subject' => $subject, 'station' => $this->game->journey($kid, $track)['current']]);
    }

    public function show(Request $request, string $subject, int $station): Response|RedirectResponse
    {
        $kid = $this->kid($request);
        $track = $this->game->trackFor($kid, $subject);
        $definition = $track->find($station);

        if ($definition === null || ! $this->game->isUnlocked($kid, $track, $station)) {
            return redirect()->route('journey', ['subject' => $subject]);
        }

        ['round' => $round, 'questions' => $questions] = $this->game->startRound($kid, $track, $station);

        return Inertia::render('Play', [
            'roundId' => $round->id,
            'subject' => ['id' => $subject, 'name' => Curriculum::SUBJECTS[$subject]],
            'station' => [
                'id' => $definition['id'],
                'title' => $definition['title'],
                'world' => $definition['world'],
                'boss' => $definition['boss'],
                'visual' => $definition['visual'],
            ],
            'worlds' => $track->worlds,
            'questions' => $questions,
        ]);
    }

    public function finish(Request $request, Round $round): JsonResponse
    {
        // A round can only be finished by the kid who started it.
        abort_unless($round->kid_profile_id === $this->kid($request)->id, 403);
        abort_if($round->isFinished(), 409, 'Round already finished');

        $validated = $request->validate([
            'results' => ['required', 'array', 'size:'.$round->size],
            'results.*.first_choice' => ['required', 'integer', 'min:0', 'max:100000'],
            'results.*.mistakes' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        return response()->json($this->game->finishRound($round, array_values($validated['results'])));
    }

    private function kid(Request $request): KidProfile
    {
        return $request->attributes->get('kid');
    }
}
