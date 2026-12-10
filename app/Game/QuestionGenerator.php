<?php

namespace App\Game;

use App\Game\English\EnglishQuestionFactory;
use InvalidArgumentException;
use Random\Randomizer;

/** Generates a full round of exercises for a station of a track. */
class QuestionGenerator
{
    private Randomizer $random;

    private QuestionFactory $math;

    private EnglishQuestionFactory $english;

    public function __construct(?Randomizer $random = null)
    {
        $this->random = $random ?? new Randomizer;
        $this->math = new QuestionFactory($this->random);
        $this->english = new EnglishQuestionFactory($this->random);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function forStation(Track $track, int $stationId, int $size, int $choiceCount = 4): array
    {
        $station = $track->find($stationId) ?? throw new InvalidArgumentException("Unknown station: {$stationId}");
        $specs = $station['specs'];

        $questions = [];
        $seen = [];
        $guard = 0;

        while (count($questions) < $size) {
            // Rotate through the specs so mixed stations cover every skill.
            $spec = $specs[(count($questions) + $guard) % count($specs)];
            $question = $track->subject === 'english'
                ? $this->english->make($spec, $choiceCount)
                : $this->math->make($spec, $choiceCount);

            // Avoid repeating the same exercise within a round (give up after many tries).
            if (isset($seen[$question['label']]) && $guard++ < 300) {
                continue;
            }

            $seen[$question['label']] = true;
            $questions[] = $question;
        }

        return $this->random->shuffleArray($questions);
    }
}
