<?php

namespace Tests\Feature;

use App\Models\KidProfile;
use App\Models\Round;
use App\Models\StationProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ParentAreaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['dandan.parent_pin' => '4321']);
    }

    public function test_parent_screen_requires_pin(): void
    {
        $this->get('/parent')->assertOk()->assertInertia(fn (Assert $page) => $page->component('ParentGate'));
    }

    public function test_wrong_pin_is_rejected(): void
    {
        $this->post('/parent/unlock', ['pin' => '0000'])->assertSessionHasErrors('pin');
        $this->get('/parent')->assertInertia(fn (Assert $page) => $page->component('ParentGate'));
    }

    public function test_missing_server_pin_never_unlocks(): void
    {
        config(['dandan.parent_pin' => null]);

        $this->post('/parent/unlock', ['pin' => ''])->assertSessionHasErrors('pin');
        $this->get('/parent')->assertInertia(fn (Assert $page) => $page->component('ParentGate'));
    }

    public function test_pin_attempts_are_throttled(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/parent/unlock', ['pin' => '0000']);
        }

        // Even the right PIN is refused while throttled.
        $this->post('/parent/unlock', ['pin' => '4321'])->assertSessionHasErrors('pin');
        $this->get('/parent')->assertInertia(fn (Assert $page) => $page->component('ParentGate'));
    }

    public function test_correct_pin_shows_dashboard(): void
    {
        $this->post('/parent/unlock', ['pin' => '4321'])->assertRedirect('/parent');

        KidProfile::create(['name' => 'דנדן', 'grade' => 1]);

        $this->get('/parent')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Parent')
            ->has('kids', 1)
            ->where('selected.kid.name', 'דנדן')
            ->where('selected.stats.rounds', 0)
        );
    }

    public function test_actions_are_forbidden_while_locked(): void
    {
        $kid = KidProfile::create(['name' => 'דנדן', 'grade' => 1]);

        $this->post("/parent/kids/{$kid->id}/reset")->assertForbidden();
        $this->post("/parent/kids/{$kid->id}/unlock-to", ['subject' => 'math', 'station' => 20])->assertForbidden();
        $this->post('/parent/kids', ['name' => 'x', 'grade' => 1, 'avatar' => '🦁'])->assertForbidden();
        $this->delete("/parent/kids/{$kid->id}")->assertForbidden();
    }

    public function test_parent_can_unlock_stations_and_reset(): void
    {
        $kid = KidProfile::create(['name' => 'דנדן', 'grade' => 1, 'stars' => 30]);
        $this->post('/parent/unlock', ['pin' => '4321']);
        $this->withSession(['kid_id' => $kid->id]);

        $this->post("/parent/kids/{$kid->id}/unlock-to", ['subject' => 'math', 'station' => 17])->assertRedirect();
        $this->get('/play/math/17')->assertOk();
        $this->get('/play/math/18')->assertRedirect('/journey/math');
        $this->get('/play/english/2')->assertRedirect('/journey/english');
        $this->assertSame(16, StationProgress::count());

        $this->post("/parent/kids/{$kid->id}/reset")->assertRedirect();
        $this->assertSame(0, Round::count());
        $this->assertSame(0, StationProgress::count());
        $this->assertSame(0, $kid->fresh()->stars);
    }

    public function test_parent_manages_kids(): void
    {
        $this->post('/parent/unlock', ['pin' => '4321']);

        $this->post('/parent/kids', ['name' => 'נועם', 'grade' => 3, 'avatar' => '🦁'])->assertRedirect();
        $kid = KidProfile::query()->where('name', 'נועם')->firstOrFail();
        $this->assertSame(3, $kid->grade);

        $this->post('/parent/kids', ['name' => '', 'grade' => 3, 'avatar' => '🦁'])->assertSessionHasErrors('name');
        $this->post('/parent/kids', ['name' => 'x', 'grade' => 7, 'avatar' => '🦁'])->assertSessionHasErrors('grade');

        $this->put("/parent/kids/{$kid->id}", ['name' => 'נועם', 'grade' => 4, 'avatar' => '🐼'])->assertRedirect();
        $this->assertSame(4, $kid->fresh()->grade);

        $this->post("/parent/kids/{$kid->id}/unlock-to", ['subject' => 'math', 'grade' => 6, 'station' => 3])->assertRedirect();
        $this->get("/parent?kid={$kid->id}&subject=math&grade=6")->assertInertia(fn (Assert $page) => $page
            ->where('selected.grade', 6)
            ->where('selected.journey.current', 3)
            ->where('selected.playedGrades', [6])
        );

        $this->get("/parent?kid={$kid->id}&subject=english")->assertInertia(fn (Assert $page) => $page
            ->where('selected.kid.id', $kid->id)
            ->where('selected.subject', 'english')
            ->where('selected.grade', 4)
            ->where('selected.journey.total', 40)
            ->has('selected.skills.grammar')
        );

        $this->withSession(['kid_id' => $kid->id]);
        $this->get('/play/math/1')->assertOk();
        $this->delete("/parent/kids/{$kid->id}")->assertRedirect('/parent');
        $this->assertNull($kid->fresh());
        $this->assertSame(0, Round::count());
        $this->get('/')->assertRedirect('/kids');
    }
}
