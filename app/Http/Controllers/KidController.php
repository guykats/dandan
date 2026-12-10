<?php

namespace App\Http\Controllers;

use App\Game\CurrentKid;
use App\Game\Curriculum;
use App\Models\KidProfile;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/** "Who's playing?" — the kid picker. Adding and editing kids lives in the parent area. */
class KidController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Kids', [
            'kids' => KidProfile::query()->orderBy('id')->get()->map(fn (KidProfile $k) => [
                'id' => $k->id,
                'name' => $k->name,
                'avatar' => $k->avatar,
                'grade' => $k->grade,
                'gradeLabel' => Curriculum::GRADES[Curriculum::normalizeGrade($k->grade)],
                'stars' => $k->stars,
            ]),
        ]);
    }

    public function select(KidProfile $kid): RedirectResponse
    {
        CurrentKid::set($kid);

        return redirect()->route('home');
    }
}
