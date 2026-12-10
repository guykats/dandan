<?php

namespace Tests\Feature;

use App\Models\KidProfile;
use App\Models\Round;
use App\Models\StationProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class GameFlowTest extends TestCase
{
    use RefreshDatabase;

    private KidProfile $kid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->kid = KidProfile::create(['name' => 'דנדן', 'grade' => 1]);
        $this->withSession(['kid_id' => $this->kid->id]);
    }

    private function pass(int $upTo, string $track = 'math-1'): void
    {
        for ($s = 1; $s <= $upTo; $s++) {
            StationProgress::create(['kid_profile_id' => $this->kid->id, 'track' => $track, 'station' => $s, 'best_stars' => 1, 'completed_at' => now()]);
        }
    }

    private function progress(int $station): StationProgress
    {
        return StationProgress::query()->where(['kid_profile_id' => $this->kid->id, 'track' => 'math-1', 'station' => $station])->firstOrFail();
    }

    private function startRound(int $station = 1, string $subject = 'math'): Round
    {
        $this->get("/play/{$subject}/{$station}")->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Play')
            ->where('station.id', $station)
            ->has('questions', 10)
        );

        return Round::query()->latest('id')->firstOrFail();
    }

    /** Answer the first $correct exercises right on the first try, the rest wrong. */
    private function finish(Round $round, int $correct): TestResponse
    {
        $results = $round->attempts->map(fn ($a) => [
            'first_choice' => $a->position < $correct ? $a->answer : $a->answer + 1,
            'mistakes' => $a->position < $correct ? 0 : 1,
        ])->all();

        return $this->postJson("/rounds/{$round->id}/finish", ['results' => $results]);
    }

    public function test_home_and_journey_start_at_station_one(): void
    {
        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->where('subjects.0.id', 'math')
            ->where('subjects.0.current.id', 1)
            ->where('subjects.1.id', 'english')
            ->where('kid.stars', 0)
            ->where('kid.name', 'דנדן')
        );

        $this->get('/journey/math')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Journey')
            ->has('stations', 40)
            ->has('worlds', 5)
            ->where('current', 1)
            ->where('stations.0.unlocked', true)
            ->where('stations.1.unlocked', false)
        );
    }

    public function test_locked_station_redirects_to_journey(): void
    {
        $this->get('/play/math/2')->assertRedirect('/journey/math');
        $this->get('/play/math/99')->assertRedirect('/journey/math');
        $this->assertSame(0, Round::count());
    }

    public function test_play_without_station_continues_the_journey(): void
    {
        $this->get('/play/math')->assertRedirect('/play/math/1');
    }

    public function test_passing_a_station_rates_it_and_unlocks_the_next(): void
    {
        $this->finish($this->startRound(1), 8)->assertOk()->assertJson([
            'correct' => 8,
            'stars' => 8,
            'rating' => 2,
            'passed' => true,
            'first_pass' => true,
            'next_station' => 2,
            'world_completed' => null,
        ]);

        $this->assertSame(8, $this->kid->fresh()->stars);
        $this->get('/play/math/2')->assertOk();
        $this->get('/journey/math')->assertInertia(fn (Assert $page) => $page->where('current', 2)->where('stations.0.bestStars', 2));
    }

    public function test_failing_a_station_keeps_the_next_one_locked(): void
    {
        $this->finish($this->startRound(1), 5)->assertJson(['rating' => 0, 'passed' => false, 'next_station' => null]);

        $this->get('/play/math/2')->assertRedirect('/journey/math');
    }

    public function test_replaying_keeps_the_best_rating(): void
    {
        $this->finish($this->startRound(1), 10)->assertJson(['rating' => 3, 'best_rating' => 3]);
        $this->finish($this->startRound(1), 6)->assertJson(['rating' => 1, 'best_rating' => 3, 'first_pass' => false]);

        $this->assertSame(3, $this->progress(1)->best_stars);
        $this->assertSame(2, $this->progress(1)->plays);
    }

    public function test_passing_a_world_challenge_completes_the_world(): void
    {
        $this->pass(7);

        $this->finish($this->startRound(8), 9)->assertJson(['world_completed' => 0, 'next_station' => 9]);
    }

    public function test_finishing_the_last_station_completes_the_journey(): void
    {
        $this->pass(39);

        $this->finish($this->startRound(40), 10)->assertJson(['journey_completed' => true, 'world_completed' => 4, 'next_station' => null]);
    }

    public function test_a_round_cannot_be_finished_twice(): void
    {
        $round = $this->startRound();
        $this->finish($round, 10)->assertOk();
        $this->finish($round, 10)->assertStatus(409);

        $this->assertSame(10, $this->kid->fresh()->stars);
    }

    public function test_results_must_match_round_size(): void
    {
        $round = $this->startRound();

        $this->postJson("/rounds/{$round->id}/finish", ['results' => [['first_choice' => 1, 'mistakes' => 0]]])
            ->assertStatus(422);
    }

    public function test_stickers_unlock_every_twenty_stars(): void
    {
        $this->finish($this->startRound(), 10);
        $this->finish($this->startRound(), 9)->assertJson(['stickers_before' => 0, 'stickers_after' => 0]);
        $this->finish($this->startRound(), 1)->assertJson(['stickers_before' => 0, 'stickers_after' => 1]);
    }

    public function test_without_a_kid_the_picker_is_shown(): void
    {
        $this->flushSession();

        $this->get('/')->assertRedirect('/kids');
        $this->get('/play/math/1')->assertRedirect('/kids');
        $this->get('/kids')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Kids')
            ->has('kids', 1)
            ->where('kids.0.name', 'דנדן')
        );

        $this->post("/kids/{$this->kid->id}/select")->assertRedirect('/');
        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page->where('kid.id', $this->kid->id));
    }

    public function test_each_kid_has_separate_progress_and_stars(): void
    {
        $this->finish($this->startRound(1), 10)->assertOk();

        $brother = KidProfile::create(['name' => 'אחי', 'grade' => 3]);
        $this->withSession(['kid_id' => $brother->id]);

        $this->get('/journey/math')->assertInertia(fn (Assert $page) => $page
            ->where('current', 1)
            ->where('stations.0.bestStars', 0)
            ->where('worlds.0.name', 'מספרים עד 1000')
        );
        $this->get('/')->assertInertia(fn (Assert $page) => $page->where('kid.stars', 0));
        $this->get('/play/math/2')->assertRedirect('/journey/math');
    }

    public function test_a_kid_cannot_finish_another_kids_round(): void
    {
        $round = $this->startRound(1);

        $other = KidProfile::create(['name' => 'אחר', 'grade' => 1]);
        $this->withSession(['kid_id' => $other->id]);

        $this->finish($round, 10)->assertForbidden();
    }

    public function test_a_kid_can_switch_to_any_grade_with_separate_journeys(): void
    {
        $this->finish($this->startRound(1), 10)->assertOk();

        $this->post('/grade', ['grade' => 5])->assertRedirect('/');
        $this->assertSame(5, $this->kid->fresh()->grade);
        $this->get('/journey/math')->assertInertia(fn (Assert $page) => $page
            ->where('current', 1)
            ->where('worlds.0.name', 'מספרים גדולים')
        );
        $this->assertSame('math-5', $this->startRound(1)->track);

        // Back in grade 1, the old progress is still there.
        $this->post('/grade', ['grade' => 1]);
        $this->get('/journey/math')->assertInertia(fn (Assert $page) => $page->where('current', 2));

        $this->post('/grade', ['grade' => 7])->assertSessionHasErrors('grade');
        $this->assertSame(1, $this->kid->fresh()->grade);
    }

    public function test_english_rounds_for_every_grade(): void
    {
        foreach ([1, 2, 3, 4, 5, 6] as $grade) {
            $this->kid->update(['grade' => $grade]);
            $round = $this->startRound(1, 'english');
            $this->assertSame("english-{$grade}", $round->track);
            $this->finish($round, 6)->assertOk()->assertJson(['passed' => true, 'next_station' => 2]);
            $this->get('/play/english/2')->assertOk();
        }
    }

    public function test_grade_three_math_round_with_big_numbers(): void
    {
        $this->kid->update(['grade' => 3]);
        $this->pass(12, 'math-3');

        $round = $this->startRound(13);
        $this->assertSame('math-3', $round->track);
        $this->assertGreaterThan(100, $round->attempts->max('answer'));
        $this->finish($round, 10)->assertOk()->assertJson(['rating' => 3]);
    }
}
