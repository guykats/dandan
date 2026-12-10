<?php

namespace App\Game\Tracks;

use App\Game\Track;

/** Grade 6 math: decimals, percents, fractions, number theory, ratio and powers. */
class MathGrade6
{
    public static function make(): Track
    {
        return new Track('math', 6, [
            ['id' => 'sea', 'name' => 'עשרוניים'],
            ['id' => 'savanna', 'name' => 'אחוזים'],
            ['id' => 'jungle', 'name' => 'שברים'],
            ['id' => 'mountains', 'name' => 'תורת המספרים'],
            ['id' => 'sky', 'name' => 'אלופי כיתה ו׳'],
        ], self::stations());
    }

    /** @return list<array{0: string, 1: bool, 2: list<array<string, mixed>>}> */
    private static function stations(): array
    {
        return [
            // 1. Decimals
            ['חזרה: השוואת עשרוניים', false, [['kind' => 'compare', 'mode' => 'decimal']]],
            ['חיבור וחיסור עשרוניים', false, [['kind' => 'decimal', 'mode' => 'add'], ['kind' => 'decimal', 'mode' => 'sub']]],
            ['כפל ב-10, 100, 1000', false, [['kind' => 'decimal', 'mode' => 'shift']]],
            ['כפל עשרוני במספר שלם', false, [['kind' => 'decimal', 'mode' => 'mul']]],
            ['ספרות אחרי הנקודה', false, [['kind' => 'decimal', 'mode' => 'place']]],
            ['ממוצע', false, [['kind' => 'average']]],
            ['עשרוניים — ערבוב', false, [['kind' => 'decimal', 'mode' => 'mul'], ['kind' => 'decimal', 'mode' => 'shift'], ['kind' => 'decimal', 'mode' => 'add']]],
            ['אתגר העשרוניים', false, [
                ['kind' => 'decimal', 'mode' => 'add'],
                ['kind' => 'decimal', 'mode' => 'sub'],
                ['kind' => 'decimal', 'mode' => 'mul'],
                ['kind' => 'decimal', 'mode' => 'shift'],
                ['kind' => 'compare', 'mode' => 'decimal'],
            ]],

            // 2. Percents
            ['50% ו-25%', false, [['kind' => 'percent', 'percents' => [50, 25]]]],
            ['10% ו-20%', false, [['kind' => 'percent', 'percents' => [10, 20]]]],
            ['75% ו-5%', false, [['kind' => 'percent', 'percents' => [75, 5]]]],
            ['כל האחוזים', false, [['kind' => 'percent', 'percents' => [5, 10, 20, 25, 30, 40, 50, 60, 75]]]],
            ['אחוז ושבר', false, [['kind' => 'percent', 'percents' => [20, 25, 50, 75]], ['kind' => 'fraction', 'mode' => 'of', 'dens' => [4, 5, 10]]]],
            ['יחס', false, [['kind' => 'ratio']]],
            ['יחס ואחוזים', false, [['kind' => 'ratio'], ['kind' => 'percent']]],
            ['אתגר האחוזים', false, [
                ['kind' => 'percent', 'percents' => [5, 10, 20, 25, 30, 40, 50, 60, 75]],
                ['kind' => 'ratio'],
                ['kind' => 'average'],
            ]],

            // 3. Fractions
            ['צמצום והרחבה', false, [['kind' => 'fraction', 'mode' => 'simplify'], ['kind' => 'fraction', 'mode' => 'equivalent']]],
            ['שבר מעורב', false, [['kind' => 'fraction', 'mode' => 'mixed']]],
            ['חיבור שברים', false, [['kind' => 'fraction', 'mode' => 'add_diff']]],
            ['כפל שברים', false, [['kind' => 'fraction', 'mode' => 'multiply']]],
            ['השוואת שברים', false, [['kind' => 'compare', 'mode' => 'fraction_same_num'], ['kind' => 'compare', 'mode' => 'fraction_unit']]],
            ['שבר של כמות', false, [['kind' => 'fraction', 'mode' => 'of', 'dens' => [3, 4, 5, 6, 8, 10]]]],
            ['שברים — ערבוב', false, [['kind' => 'fraction', 'mode' => 'multiply'], ['kind' => 'fraction', 'mode' => 'add_diff'], ['kind' => 'fraction', 'mode' => 'mixed']]],
            ['אתגר השברים', false, [
                ['kind' => 'fraction', 'mode' => 'simplify'],
                ['kind' => 'fraction', 'mode' => 'add_diff'],
                ['kind' => 'fraction', 'mode' => 'multiply'],
                ['kind' => 'fraction', 'mode' => 'mixed'],
            ]],

            // 4. Number theory
            ['מספרים ראשוניים', false, [['kind' => 'theory', 'mode' => 'prime']]],
            ['סימני התחלקות', false, [['kind' => 'divisible', 'by' => [3, 4, 6, 9]]]],
            ['מחלק משותף גדול ביותר', false, [['kind' => 'theory', 'mode' => 'gcd']]],
            ['כפולה משותפת קטנה ביותר', false, [['kind' => 'theory', 'mode' => 'lcm']]],
            ['חזקות', false, [['kind' => 'power']]],
            ['סדר פעולות', false, [['kind' => 'order', 'mode' => 'parens'], ['kind' => 'order', 'mode' => 'basic']]],
            ['תורת המספרים — ערבוב', false, [['kind' => 'theory'], ['kind' => 'power']]],
            ['אתגר המספרים', false, [
                ['kind' => 'theory', 'mode' => 'prime'],
                ['kind' => 'theory', 'mode' => 'gcd'],
                ['kind' => 'theory', 'mode' => 'lcm'],
                ['kind' => 'power'],
                ['kind' => 'divisible', 'by' => [3, 4, 6, 9]],
            ]],

            // 5. Champions
            ['כפל ארוך', false, [['kind' => 'mul', 'mode' => 'two_by_two']]],
            ['חילוק ארוך', false, [['kind' => 'div', 'mode' => 'long'], ['kind' => 'div', 'mode' => 'by_two_digit']]],
            ['בעיות מילוליות', false, [['kind' => 'word', 'size' => 'big'], ['kind' => 'ratio']]],
            ['ערבוב עשרוניים ואחוזים', false, [['kind' => 'decimal', 'mode' => 'mul'], ['kind' => 'percent']]],
            ['ערבוב שברים', false, [['kind' => 'fraction', 'mode' => 'multiply'], ['kind' => 'fraction', 'mode' => 'add_diff']]],
            ['ערבוב מספרים', false, [['kind' => 'theory'], ['kind' => 'power'], ['kind' => 'average']]],
            ['כמעט בפסגה', false, [
                ['kind' => 'percent'],
                ['kind' => 'decimal', 'mode' => 'shift'],
                ['kind' => 'fraction', 'mode' => 'multiply'],
                ['kind' => 'theory'],
            ]],
            ['האתגר הגדול', false, [
                ['kind' => 'decimal', 'mode' => 'add'],
                ['kind' => 'decimal', 'mode' => 'mul'],
                ['kind' => 'percent'],
                ['kind' => 'ratio'],
                ['kind' => 'fraction', 'mode' => 'add_diff'],
                ['kind' => 'fraction', 'mode' => 'multiply'],
                ['kind' => 'theory'],
                ['kind' => 'power'],
            ]],
        ];
    }
}
