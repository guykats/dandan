<?php

namespace Tests\Unit;

use App\Game\Curriculum;
use App\Game\QuestionFactory;
use App\Game\QuestionGenerator;
use App\Game\Track;
use PHPUnit\Framework\TestCase;
use Random\Engine\Mt19937;
use Random\Randomizer;

class QuestionGeneratorTest extends TestCase
{
    /** @return list<Track> */
    private static function tracks(): array
    {
        $tracks = [];
        foreach (array_keys(Curriculum::SUBJECTS) as $subject) {
            foreach (array_keys(Curriculum::GRADES) as $grade) {
                $tracks[] = Curriculum::track($subject, $grade);
            }
        }

        return $tracks;
    }

    public function test_every_track_has_worlds_of_eight_stations_with_a_challenge_at_the_end(): void
    {
        $this->assertCount(40, Curriculum::track('math', 1)->stations());

        foreach (self::tracks() as $track) {
            $stations = $track->stations();
            $this->assertSame(0, count($stations) % 8, $track->key());
            $this->assertCount(count($stations) / 8, $track->worlds, $track->key());
            foreach ($stations as $i => $s) {
                $this->assertSame($i + 1, $s['id']);
                $this->assertSame(intdiv($i, 8), $s['world']);
                $this->assertSame(($i + 1) % 8 === 0, $s['boss']);
            }
        }
    }

    public function test_grades_map_to_the_closest_track(): void
    {
        $this->assertSame('math-2', Curriculum::track('math', 2)->key());
        $this->assertSame('english-6', Curriculum::track('english', 9)->key());
        $this->assertSame('math-1', Curriculum::track('math', 0)->key());
        $this->assertCount(12, self::tracks());
        $this->assertSame('math-3', Curriculum::fromKey('math-3')?->key());
        $this->assertNull(Curriculum::fromKey('art-1'));
    }

    public function test_grade_one_math_rounds_are_valid_and_unique(): void
    {
        $track = Curriculum::track('math', 1);
        foreach ($track->stations() as $station) {
            for ($seed = 1; $seed <= 40; $seed++) {
                $generator = new QuestionGenerator(new Randomizer(new Mt19937($seed * 1000 + $station['id'])));
                $round = $generator->forStation($track, $station['id'], 10);

                $this->assertCount(10, $round, "station {$station['id']}");
                $this->assertCount(10, array_unique(array_column($round, 'label')), "station {$station['id']} repeats an exercise");

                foreach ($round as $q) {
                    $this->assertQuestionIsValid($q, "station {$station['id']}: {$q['label']}");
                }
            }
        }
    }

    private function assertQuestionIsValid(array $q, string $context): void
    {
        $this->assertContains($q['answer'], $q['choices'], $context);
        $this->assertSame(count($q['choices']), count(array_unique($q['choices'])), $context);
        $this->assertNotEmpty($q['speech'], $context);

        switch ($q['type']) {
            case 'equation':
                $d = $q['data'];
                $this->assertSame($d['op'] === '+' ? $d['a'] + $d['b'] : $d['a'] - $d['b'], $d['result'], $context);
                $this->assertSame($d[$d['blank']], $q['answer'], $context);
                $this->assertGreaterThanOrEqual(0, $d['result'], $context);
                $this->assertLessThanOrEqual(20, max($d['a'], $d['b'], $d['result']), $context);
                $this->assertCount(4, $q['choices'], $context);
                foreach ($q['choices'] as $c) {
                    $this->assertGreaterThanOrEqual(0, $c, $context);
                    $this->assertLessThanOrEqual(20, $c, $context);
                }
                break;
            case 'count':
                $this->assertSame($q['data']['n'], $q['answer'], $context);
                break;
            case 'compare':
                $left = $q['data']['left']['value'];
                $right = $q['data']['right']['value'];
                $expected = [-1 => QuestionFactory::COMPARE_LESS, 0 => QuestionFactory::COMPARE_EQUAL, 1 => QuestionFactory::COMPARE_GREATER][$left <=> $right];
                $this->assertSame($expected, $q['answer'], $context);
                if ($q['data']['left']['expr'] !== null) {
                    // The expression must actually evaluate to the left value.
                    preg_match('/^(\d+) ([+-]) (\d+)$/', $q['data']['left']['expr'], $m);
                    $this->assertSame($left, $m[2] === '+' ? (int) $m[1] + (int) $m[3] : (int) $m[1] - (int) $m[3], $context);
                }
                break;
            case 'sequence':
                $items = $q['data']['items'];
                $blank = array_search(null, $items, true);
                $this->assertNotFalse($blank, $context);
                $items[$blank] = $q['answer'];
                $step = $items[1] - $items[0];
                $this->assertNotSame(0, $step, $context);
                for ($i = 1; $i < count($items); $i++) {
                    $this->assertSame($step, $items[$i] - $items[$i - 1], $context);
                }
                $this->assertGreaterThanOrEqual(0, min($items), $context);
                break;
            default:
                $this->fail("Unknown type {$q['type']}");
        }
    }

    public function test_rating_thresholds(): void
    {
        $this->assertSame(0, Curriculum::rating(5, 10));
        $this->assertSame(1, Curriculum::rating(6, 10));
        $this->assertSame(1, Curriculum::rating(7, 10));
        $this->assertSame(2, Curriculum::rating(8, 10));
        $this->assertSame(2, Curriculum::rating(9, 10));
        $this->assertSame(3, Curriculum::rating(10, 10));
    }

    public function test_rejects_unknown_station(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new QuestionGenerator)->forStation(Curriculum::track('math', 1), 99, 10);
    }

    public function test_every_station_of_the_new_tracks_produces_valid_rounds(): void
    {
        $hebrew = '/^[\x{0590}-\x{05FF}\x{2014}0-9\s.,!?:\-+=׳״"\'()]+$/u';

        foreach (self::tracks() as $track) {
            if ($track->key() === 'math-1') {
                continue;
            }
            foreach ($track->stations() as $station) {
                for ($seed = 1; $seed <= 15; $seed++) {
                    $generator = new QuestionGenerator(new Randomizer(new Mt19937($seed * 1000 + $station['id'])));
                    $round = $generator->forStation($track, $station['id'], 10);
                    $this->assertCount(10, $round);

                    foreach ($round as $q) {
                        $context = "{$track->key()} station {$station['id']}: {$q['label']}";
                        $this->assertContains($q['answer'], $q['choices'], $context);
                        $this->assertGreaterThanOrEqual(2, count($q['choices']), $context);
                        $this->assertSame(count($q['choices']), count(array_unique($q['choices'])), $context);
                        // Spoken text must pass the speech endpoint's filters.
                        $this->assertMatchesRegularExpression($hebrew, $q['speech'], $context);
                        if (! empty($q['speechEn'])) {
                            $this->assertMatchesRegularExpression("/^[A-Za-z0-9\\s.,!?'\\-]+$/", $q['speechEn'], $context);
                        }
                        if (isset($q['labels'])) {
                            $this->assertSame(array_keys($q['labels']), $q['choices'], $context);
                            $this->assertSame(count($q['labels']), count(array_unique($q['labels'])), $context);
                        }
                        foreach ($q['choices'] as $c) {
                            $this->assertGreaterThanOrEqual(0, $c, $context);
                        }
                        if ($q['type'] === 'equation') {
                            $d = $q['data'];
                            $value = match ($d['op']) {
                                '+' => $d['a'] + $d['b'],
                                '-' => $d['a'] - $d['b'],
                                '×' => $d['a'] * $d['b'],
                                ':' => $d['a'] / $d['b'],
                            };
                            $this->assertEquals($value, $d['result'], $context);
                            $this->assertSame($d[$d['blank']], $q['answer'], $context);
                        }
                    }
                }
            }
        }
    }

    public function test_math_answers_are_correct(): void
    {
        $track = Curriculum::track('math', 4);
        $generator = new QuestionGenerator(new Randomizer(new Mt19937(7)));

        foreach ([6 => 'round', 21 => 'order', 34 => 'fraction'] as $station => $skill) {
            foreach ($generator->forStation($track, $station, 10) as $q) {
                if ($q['skill'] === 'round') {
                    preg_match('/^(\d+)/', str_replace(',', '', $q['data']['big']), $m);
                    $to = str_contains($q['data']['text'], 'למאות') ? 100 : 10;
                    $this->assertSame((int) (round((int) $m[1] / $to) * $to), $q['answer'], $q['label']);
                }
                if ($q['skill'] === 'order') {
                    // Evaluate with PHP's own operator precedence.
                    $expr = str_replace(['×', ':', ' = ?'], ['*', '/', ''], $q['label']);
                    $this->assertEquals(eval("return {$expr};"), $q['answer'], $q['label']);
                }
            }
        }
    }
}
