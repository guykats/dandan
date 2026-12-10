<?php

namespace App\Game\Tracks;

use App\Game\Track;

/** Grade 4 math: numbers to 10,000, column arithmetic, multi-digit multiplication and division, fractions. */
class MathGrade4
{
    public static function make(): Track
    {
        return new Track('math', 4, [
            ['id' => 'sea', 'name' => 'מספרים גדולים'],
            ['id' => 'savanna', 'name' => 'חיבור וחיסור'],
            ['id' => 'jungle', 'name' => 'כפל'],
            ['id' => 'mountains', 'name' => 'חילוק'],
            ['id' => 'sky', 'name' => 'שברים'],
        ], self::stations());
    }

    /** @return list<array{0: string, 1: bool, 2: list<array<string, mixed>>}> */
    private static function stations(): array
    {
        return [
            // 1. Numbers to 10,000
            ['ספרת האלפים', false, [['kind' => 'place', 'mode' => 'digit', 'digits' => 4]]],
            ['ערך הספרה', false, [['kind' => 'place', 'mode' => 'value', 'digits' => 4]]],
            ['מרכיבים מספר', false, [['kind' => 'place', 'mode' => 'compose', 'digits' => 4]]],
            ['השוואת מספרים גדולים', false, [['kind' => 'compare', 'mode' => 'numbers', 'max' => 10000]]],
            ['סדרות של 100 ו-1000', false, [['kind' => 'sequence', 'steps' => [100, 1000, -100], 'max' => 10000]]],
            ['עיגול לעשרות ולמאות', false, [['kind' => 'round', 'to' => 10, 'max' => 10000], ['kind' => 'round', 'to' => 100, 'max' => 10000]]],
            ['אלפים ומאות שלמים', false, [['kind' => 'add', 'mode' => 'thousands'], ['kind' => 'sub', 'mode' => 'thousands']]],
            ['אתגר המספרים הגדולים', false, [
                ['kind' => 'place', 'mode' => 'value', 'digits' => 4],
                ['kind' => 'compare', 'mode' => 'numbers', 'max' => 10000],
                ['kind' => 'round', 'to' => 100, 'max' => 10000],
                ['kind' => 'sequence', 'steps' => [100, 1000, -100], 'max' => 10000],
            ]],

            // 2. Add and subtract
            ['חזרה: חיבור תלת-ספרתי', false, [['kind' => 'add', 'mode' => 'three_digit_carry']]],
            ['חזרה: חיסור תלת-ספרתי', false, [['kind' => 'sub', 'mode' => 'three_digit_borrow']]],
            ['חיבור ארבע-ספרתי', false, [['kind' => 'add', 'mode' => 'four_digit']]],
            ['חיסור ארבע-ספרתי', false, [['kind' => 'sub', 'mode' => 'four_digit']]],
            ['מה חסר בתרגיל?', false, [['kind' => 'missing', 'mode' => 'big', 'max' => 10000]]],
            ['בעיות חיבור וחיסור', false, [['kind' => 'word', 'ops' => ['+', '-'], 'size' => 'big']]],
            ['ערבוב חיבור וחיסור', false, [['kind' => 'add', 'mode' => 'four_digit'], ['kind' => 'sub', 'mode' => 'four_digit']]],
            ['אתגר החיבור והחיסור', false, [
                ['kind' => 'add', 'mode' => 'four_digit'],
                ['kind' => 'sub', 'mode' => 'four_digit'],
                ['kind' => 'missing', 'mode' => 'big', 'max' => 10000],
                ['kind' => 'word', 'ops' => ['+', '-'], 'size' => 'big'],
            ]],

            // 3. Multiplication
            ['חזרה על לוח הכפל', false, [['kind' => 'mul', 'mode' => 'table', 'tables' => [6, 7, 8, 9]]]],
            ['כפל בעשרות ובמאות', false, [['kind' => 'mul', 'mode' => 'tens'], ['kind' => 'mul', 'mode' => 'hundreds']]],
            ['דו-ספרתי כפול חד-ספרתי', false, [['kind' => 'mul', 'mode' => 'two_by_one']]],
            ['תלת-ספרתי כפול חד-ספרתי', false, [['kind' => 'mul', 'mode' => 'three_by_one']]],
            ['גורם חסר', false, [['kind' => 'missing', 'mode' => 'factor']]],
            ['סדר פעולות', false, [['kind' => 'order', 'mode' => 'basic']]],
            ['בעיות כפל', false, [['kind' => 'word', 'ops' => ['×'], 'size' => 'big']]],
            ['אתגר הכפל', false, [
                ['kind' => 'mul', 'mode' => 'two_by_one'],
                ['kind' => 'mul', 'mode' => 'three_by_one'],
                ['kind' => 'mul', 'mode' => 'hundreds'],
                ['kind' => 'order', 'mode' => 'basic'],
            ]],

            // 4. Division
            ['חזרה על חילוק', false, [['kind' => 'div', 'mode' => 'table']]],
            ['חילוק עשרות', false, [['kind' => 'div', 'mode' => 'tens']]],
            ['דו-ספרתי חלקי חד-ספרתי', false, [['kind' => 'div', 'mode' => 'two_by_one']]],
            ['חילוק עם שארית', false, [['kind' => 'remainder', 'max_quotient' => 12]]],
            ['סימני התחלקות', false, [['kind' => 'divisible', 'by' => [2, 3, 5, 9, 10]]]],
            ['סוגריים', false, [['kind' => 'order', 'mode' => 'parens']]],
            ['תלת-ספרתי חלקי חד-ספרתי', false, [['kind' => 'div', 'mode' => 'three_by_one']]],
            ['אתגר החילוק', false, [
                ['kind' => 'div', 'mode' => 'two_by_one'],
                ['kind' => 'remainder', 'max_quotient' => 12],
                ['kind' => 'divisible'],
                ['kind' => 'order', 'mode' => 'parens'],
            ]],

            // 5. Fractions
            ['שבר של כמות', false, [['kind' => 'fraction', 'mode' => 'of', 'dens' => [3, 4, 5, 10]]]],
            ['שברים שווים', false, [['kind' => 'fraction', 'mode' => 'equivalent']]],
            ['השוואה: אותו מכנה', false, [['kind' => 'compare', 'mode' => 'fraction_same_den']]],
            ['השוואה: אותו מונה', false, [['kind' => 'compare', 'mode' => 'fraction_same_num']]],
            ['חיבור וחיסור שברים', false, [['kind' => 'fraction', 'mode' => 'add_same'], ['kind' => 'fraction', 'mode' => 'sub_same']]],
            ['בעיות מילוליות', false, [['kind' => 'word', 'size' => 'big']]],
            ['כמעט בפסגה', false, [
                ['kind' => 'fraction', 'mode' => 'of', 'dens' => [3, 4, 5, 10]],
                ['kind' => 'fraction', 'mode' => 'equivalent'],
                ['kind' => 'compare', 'mode' => 'fraction_same_num'],
                ['kind' => 'fraction', 'mode' => 'add_same'],
            ]],
            ['האתגר הגדול', false, [
                ['kind' => 'add', 'mode' => 'four_digit'],
                ['kind' => 'sub', 'mode' => 'four_digit'],
                ['kind' => 'mul', 'mode' => 'two_by_one'],
                ['kind' => 'div', 'mode' => 'two_by_one'],
                ['kind' => 'order', 'mode' => 'parens'],
                ['kind' => 'fraction', 'mode' => 'of', 'dens' => [3, 4, 5, 10]],
                ['kind' => 'word', 'size' => 'big'],
            ]],
        ];
    }
}
