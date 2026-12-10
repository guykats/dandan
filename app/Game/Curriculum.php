<?php

namespace App\Game;

use App\Game\Tracks\EnglishGrade1;
use App\Game\Tracks\EnglishGrade2;
use App\Game\Tracks\EnglishGrade3;
use App\Game\Tracks\EnglishGrade4;
use App\Game\Tracks\EnglishGrade5;
use App\Game\Tracks\EnglishGrade6;
use App\Game\Tracks\MathGrade1;
use App\Game\Tracks\MathGrade2;
use App\Game\Tracks\MathGrade3;
use App\Game\Tracks\MathGrade4;
use App\Game\Tracks\MathGrade5;
use App\Game\Tracks\MathGrade6;
use InvalidArgumentException;

/** All tracks, by subject and grade. */
class Curriculum
{
    public const SUBJECTS = [
        'math' => 'חשבון',
        'english' => 'אנגלית',
    ];

    public const GRADES = [
        1 => 'כיתה א׳',
        2 => 'כיתה ב׳',
        3 => 'כיתה ג׳',
        4 => 'כיתה ד׳',
        5 => 'כיתה ה׳',
        6 => 'כיתה ו׳',
    ];

    /** Skill names for the parent screen, per subject. */
    public const SKILLS = [
        'math' => [
            'count' => 'ספירה',
            'add' => 'חיבור',
            'sub' => 'חיסור',
            'mul' => 'כפל',
            'div' => 'חילוק',
            'missing' => 'מספר חסר',
            'compare' => 'השוואה',
            'sequence' => 'סדרות',
            'place' => 'ערך הספרה',
            'round' => 'עיגול',
            'order' => 'סדר פעולות',
            'fraction' => 'שברים',
            'divisible' => 'התחלקות',
            'word' => 'בעיות מילוליות',
            'decimal' => 'עשרוניים',
            'percent' => 'אחוזים',
            'ratio' => 'יחס',
            'average' => 'ממוצע',
            'theory' => 'ראשוניים ומחלקים',
            'power' => 'חזקות',
        ],
        'english' => [
            'listen' => 'הבנת הנשמע',
            'letters' => 'אותיות',
            'phonics' => 'צלילים',
            'reading' => 'קריאה',
            'vocab' => 'אוצר מילים',
            'spelling' => 'כתיב',
            'grammar' => 'דקדוק',
        ],
    ];

    /** @var array<string, Track> */
    private static array $cache = [];

    public static function track(string $subject, int $grade): Track
    {
        $grade = self::normalizeGrade($grade);
        $key = "{$subject}-{$grade}";

        return self::$cache[$key] ??= match ($key) {
            'math-1' => MathGrade1::make(),
            'math-2' => MathGrade2::make(),
            'math-3' => MathGrade3::make(),
            'math-4' => MathGrade4::make(),
            'math-5' => MathGrade5::make(),
            'math-6' => MathGrade6::make(),
            'english-1' => EnglishGrade1::make(),
            'english-2' => EnglishGrade2::make(),
            'english-3' => EnglishGrade3::make(),
            'english-4' => EnglishGrade4::make(),
            'english-5' => EnglishGrade5::make(),
            'english-6' => EnglishGrade6::make(),
            default => throw new InvalidArgumentException("Unknown track: {$key}"),
        };
    }

    /** Find a track from its key, e.g. "math-3". */
    public static function fromKey(string $key): ?Track
    {
        [$subject, $grade] = array_pad(explode('-', $key, 2), 2, '');
        if (! isset(self::SUBJECTS[$subject]) || ! isset(self::GRADES[(int) $grade])) {
            return null;
        }

        return self::track($subject, (int) $grade);
    }

    /** A supported grade: below 1 is 1, above the highest is the highest. */
    public static function normalizeGrade(int $grade): int
    {
        $best = 1;
        foreach (array_keys(self::GRADES) as $g) {
            if ($g <= $grade) {
                $best = $g;
            }
        }

        return $best;
    }

    /** Stars for a round: 6 correct = 1, 8 = 2, 10 = 3 (scaled to round size). */
    public static function rating(int $correct, int $size): int
    {
        $ratio = $size > 0 ? $correct / $size : 0;

        return match (true) {
            $ratio >= 1.0 => 3,
            $ratio >= 0.8 => 2,
            $ratio >= 0.6 => 1,
            default => 0,
        };
    }
}
