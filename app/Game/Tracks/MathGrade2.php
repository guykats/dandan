<?php

namespace App\Game\Tracks;

use App\Game\Track;

/** Grade 2 math: numbers to 100, adding and subtracting to 100, first times tables. */
class MathGrade2
{
    public static function make(): Track
    {
        return new Track('math', 2, [
            ['id' => 'sea', 'name' => 'מספרים עד 100'],
            ['id' => 'savanna', 'name' => 'חיבור עד 100'],
            ['id' => 'jungle', 'name' => 'חיסור עד 100'],
            ['id' => 'mountains', 'name' => 'כפל ראשון'],
            ['id' => 'sky', 'name' => 'אלופי כיתה ב׳'],
        ], self::stations());
    }

    /** @return list<array{0: string, 1: bool, 2: list<array<string, mixed>>}> */
    private static function stations(): array
    {
        return [
            // 1. Numbers to 100
            ['חזרה: חיבור עד 20', false, [['kind' => 'add', 'mode' => 'to20']]],
            ['חזרה: חיסור עד 20', false, [['kind' => 'sub', 'mode' => 'to20']]],
            ['עשרות ויחידות', false, [['kind' => 'place', 'mode' => 'digit', 'digits' => 2]]],
            ['מי גדול יותר?', false, [['kind' => 'compare', 'mode' => 'numbers', 'max' => 100]]],
            ['סדרות בקפיצות של 2 ו-5', false, [['kind' => 'sequence', 'steps' => [2, 5, -2], 'max' => 100]]],
            ['סדרות בקפיצות של 10', false, [['kind' => 'sequence', 'steps' => [10, -10], 'max' => 100]]],
            ['עשרות שלמות', false, [['kind' => 'add', 'mode' => 'round_tens'], ['kind' => 'sub', 'mode' => 'round_tens']]],
            ['אתגר המספרים', false, [
                ['kind' => 'place', 'mode' => 'digit', 'digits' => 2],
                ['kind' => 'compare', 'mode' => 'numbers', 'max' => 100],
                ['kind' => 'sequence', 'steps' => [2, 5, 10, -10], 'max' => 100],
                ['kind' => 'add', 'mode' => 'round_tens'],
            ]],

            // 2. Adding to 100
            ['דו-ספרתי ועוד חד-ספרתי', false, [['kind' => 'add', 'mode' => 'two_one']]],
            ['חיבור בלי המרה', false, [['kind' => 'add', 'mode' => 'two_digit']]],
            ['חיבור עם המרה', false, [['kind' => 'add', 'mode' => 'two_digit_carry']]],
            ['מה חסר?', false, [['kind' => 'missing', 'mode' => 'big', 'max' => 100]]],
            ['חיבור — ערבוב', false, [['kind' => 'add', 'mode' => 'two_digit'], ['kind' => 'add', 'mode' => 'two_digit_carry']]],
            ['בעיות חיבור', false, [['kind' => 'word', 'ops' => ['+']]]],
            ['תרגיל מול מספר', false, [['kind' => 'compare', 'mode' => 'numbers', 'max' => 100]]],
            ['אתגר החיבור', false, [
                ['kind' => 'add', 'mode' => 'two_one'],
                ['kind' => 'add', 'mode' => 'two_digit_carry'],
                ['kind' => 'missing', 'mode' => 'big', 'max' => 100],
                ['kind' => 'word', 'ops' => ['+']],
            ]],

            // 3. Subtracting to 100
            ['דו-ספרתי פחות חד-ספרתי', false, [['kind' => 'sub', 'mode' => 'two_one']]],
            ['חיסור בלי פריטה', false, [['kind' => 'sub', 'mode' => 'two_digit']]],
            ['חיסור עם פריטה', false, [['kind' => 'sub', 'mode' => 'two_digit_borrow']]],
            ['חיבור וחיסור', false, [['kind' => 'add', 'mode' => 'two_digit_carry'], ['kind' => 'sub', 'mode' => 'two_digit_borrow']]],
            ['מה חסר בחיסור?', false, [['kind' => 'missing', 'mode' => 'big', 'max' => 100]]],
            ['בעיות חיסור', false, [['kind' => 'word', 'ops' => ['-']]]],
            ['בעיות חיבור וחיסור', false, [['kind' => 'word', 'ops' => ['+', '-']]]],
            ['אתגר החיסור', false, [
                ['kind' => 'sub', 'mode' => 'two_one'],
                ['kind' => 'sub', 'mode' => 'two_digit_borrow'],
                ['kind' => 'add', 'mode' => 'two_digit_carry'],
                ['kind' => 'word', 'ops' => ['+', '-']],
            ]],

            // 4. First multiplication
            ['כפל ב-2', true, [['kind' => 'mul', 'mode' => 'table', 'tables' => [2]]]],
            ['כפל ב-10', true, [['kind' => 'mul', 'mode' => 'table', 'tables' => [10]]]],
            ['כפל ב-5', true, [['kind' => 'mul', 'mode' => 'table', 'tables' => [5]]]],
            ['כפל ב-2, 5 ו-10', false, [['kind' => 'mul', 'mode' => 'table', 'tables' => [2, 5, 10]]]],
            ['כפל ב-3 ו-4', true, [['kind' => 'mul', 'mode' => 'table', 'tables' => [3, 4]]]],
            ['חילוק ראשון', true, [['kind' => 'div', 'mode' => 'table', 'tables' => [2, 5, 10]]]],
            ['חצי ורבע', false, [['kind' => 'fraction', 'mode' => 'of_unit', 'dens' => [2, 4]]]],
            ['אתגר הכפל', false, [
                ['kind' => 'mul', 'mode' => 'table', 'tables' => [2, 3, 4, 5, 10]],
                ['kind' => 'div', 'mode' => 'table', 'tables' => [2, 5, 10]],
                ['kind' => 'fraction', 'mode' => 'of_unit', 'dens' => [2, 4]],
            ]],

            // 5. Champions
            ['בעיות כפל', false, [['kind' => 'word', 'ops' => ['×']]]],
            ['ערבוב חיבור וחיסור', false, [['kind' => 'add', 'mode' => 'two_digit_carry'], ['kind' => 'sub', 'mode' => 'two_digit_borrow']]],
            ['ערבוב כפל', false, [['kind' => 'mul', 'mode' => 'table', 'tables' => [2, 3, 4, 5, 10]]]],
            ['ערבוב מספרים', false, [['kind' => 'compare', 'mode' => 'numbers', 'max' => 100], ['kind' => 'sequence', 'steps' => [2, 5, 10, -10], 'max' => 100]]],
            ['מה חסר? — עוד', false, [['kind' => 'missing', 'mode' => 'big', 'max' => 100], ['kind' => 'missing', 'mode' => 'factor', 'tables' => [2, 5, 10]]]],
            ['בעיות מילוליות', false, [['kind' => 'word', 'ops' => ['+', '-', '×']]]],
            ['כמעט בפסגה', false, [
                ['kind' => 'add', 'mode' => 'two_digit_carry'],
                ['kind' => 'sub', 'mode' => 'two_digit_borrow'],
                ['kind' => 'mul', 'mode' => 'table', 'tables' => [2, 3, 4, 5, 10]],
                ['kind' => 'word', 'ops' => ['+', '-']],
            ]],
            ['האתגר הגדול', false, [
                ['kind' => 'place', 'mode' => 'digit', 'digits' => 2],
                ['kind' => 'add', 'mode' => 'two_digit_carry'],
                ['kind' => 'sub', 'mode' => 'two_digit_borrow'],
                ['kind' => 'missing', 'mode' => 'big', 'max' => 100],
                ['kind' => 'mul', 'mode' => 'table', 'tables' => [2, 3, 4, 5, 10]],
                ['kind' => 'word', 'ops' => ['+', '-', '×']],
            ]],
        ];
    }
}
