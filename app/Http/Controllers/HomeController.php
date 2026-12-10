<?php

namespace App\Http\Controllers;

use App\Game\Curriculum;
use App\Game\GameService;
use App\Models\KidProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __construct(private GameService $game) {}

    public function index(Request $request): Response
    {
        $kid = $this->kid($request);

        $subjects = [];
        foreach (Curriculum::SUBJECTS as $subject => $name) {
            $track = $this->game->trackFor($kid, $subject);
            $journey = $this->game->journey($kid, $track);
            $station = $track->find($journey['current']);
            $subjects[] = [
                'id' => $subject,
                'name' => $name,
                'current' => ['id' => $station['id'], 'title' => $station['title']],
                'passed' => collect($journey['stations'])->where('bestStars', '>=', 1)->count(),
                'total' => $track->count(),
            ];
        }

        return Inertia::render('Home', ['subjects' => $subjects]);
    }

    /** Kids may play any grade; every grade is a separate journey with its own progress. */
    public function grade(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'grade' => ['required', 'integer', Rule::in(array_keys(Curriculum::GRADES))],
        ]);
        $this->kid($request)->update(['grade' => (int) $validated['grade']]);

        return redirect()->route('home');
    }

    public function journey(Request $request, string $subject): Response
    {
        $kid = $this->kid($request);
        $track = $this->game->trackFor($kid, $subject);

        return Inertia::render('Journey', [
            ...$this->game->journey($kid, $track),
            'subject' => ['id' => $subject, 'name' => Curriculum::SUBJECTS[$subject]],
            'worlds' => $track->worlds,
            'perWorld' => $track::PER_WORLD,
        ]);
    }

    /** Old bookmark of the single-subject app. */
    public function legacyJourney(): RedirectResponse
    {
        return redirect()->route('journey', ['subject' => 'math']);
    }

    public function stickers(Request $request): Response
    {
        return Inertia::render('Stickers', [
            'unlocked' => $this->kid($request)->stickersUnlocked(),
        ]);
    }

    private function kid(Request $request): KidProfile
    {
        return $request->attributes->get('kid');
    }
}
