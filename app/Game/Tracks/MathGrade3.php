<?php

namespace App\Game\Tracks;

use App\Game\Track;

/** Grade 3 math: numbers to 1000, add and subtract to 1000, times tables, division, first fractions. */
class MathGrade3
{
    public static function make(): Track
    {
        return new Track('math', 3, [
            ['id' => 'sea', 'name' => 'מספרים עד 1000'],
            ['id' => 'savanna', 'name' => 'חיבור וחיסור'],
            ['id' => 'jungle', 'name' => 'לוח הכפל'],
            ['id' => 'mountains', 'name' => 'חילוק'],
            ['id' => 'sky', 'name' => 'שברים ובעיות'],
        ], self::stations());
    }

    /** @return list<array{0: string, 1: bool, 2: list<array<string, mixed>>}> */
    private static function stations(): array
    {
        return [
            // 1. Numbers to 1000
            ['ספרת היחידות, העשרות והמאות', false, [['kind' => 'place', 'mode' => 'digit', 'digits' => 3]]],
            ['מאות, עשרות ויחידות', false, [['kind' => 'place', 'mode' => 'compose', 'digits' => 3]]],
            ['ערך הספרה', false, [['kind' => 'place', 'mode' => 'value', 'digits' => 3]]],
            ['מי גדול יותר?', false, [['kind' => 'compare', 'mode' => 'numbers', 'max' => 1000]]],
            ['סדרות של 10 ו-100', false, [['kind' => 'sequence', 'steps' => [10, 100, -10], 'max' => 1000]]],
            ['עשרות ומאות שלמות', false, [['kind' => 'add', 'mode' => 'tens'], ['kind' => 'sub', 'mode' => 'tens']]],
            ['עיגול לעשרות', false, [['kind' => 'round', 'to' => 10, 'max' => 1000]]],
            ['אתגר המספרים', false, [
                ['kind' => 'place', 'mode' => 'digit', 'digits' => 3],
                ['kind' => 'place', 'mode' => 'value', 'digits' => 3],
                ['kind' => 'compare', 'mode' => 'numbers', 'max' => 1000],
                ['kind' => 'sequence', 'steps' => [10, 100, -10], 'max' => 1000],
                ['kind' => 'add', 'mode' => 'tens'],
            ]],

            // 2. Add and subtract to 1000
            ['חיבור דו-ספרתי', false, [['kind' => 'add', 'mode' => 'two_digit']]],
            ['חיבור עם המרה', false, [['kind' => 'add', 'mode' => 'two_digit_carry']]],
            ['חיסור דו-ספרתי', false, [['kind' => 'sub', 'mode' => 'two_digit']]],
            ['חיסור עם פריטה', false, [['kind' => 'sub', 'mode' => 'two_digit_borrow']]],
            ['חיבור תלת-ספרתי', false, [['kind' => 'add', 'mode' => 'three_digit'], ['kind' => 'add', 'mode' => 'three_digit_carry']]],
            ['חיסור תלת-ספרתי', false, [['kind' => 'sub', 'mode' => 'three_digit'], ['kind' => 'sub', 'mode' => 'three_digit_borrow']]],
            ['מה חסר בתרגיל?', false, [['kind' => 'missing', 'mode' => 'big', 'max' => 1000]]],
            ['אתגר החיבור והחיסור', false, [
                ['kind' => 'add', 'mode' => 'two_digit_carry'],
                ['kind' => 'sub', 'mode' => 'two_digit_borrow'],
                ['kind' => 'add', 'mode' => 'three_digit_carry'],
                ['kind' => 'sub', 'mode' => 'three_digit_borrow'],
                ['kind' => 'missing', 'mode' => 'big', 'max' => 1000],
            ]],

            // 3. Times tables
            ['כפל ב-2, 5 ו-10', true, [['kind' => 'mul', 'mode' => 'table', 'tables' => [2, 5, 10]]]],
            ['כפל ב-3 ו-4', true, [['kind' => 'mul', 'mode' => 'table', 'tables' => [3, 4]]]],
            ['כפל ב-6', false, [['kind' => 'mul', 'mode' => 'table', 'tables' => [6]]]],
            ['כפל ב-7', false, [['kind' => 'mul', 'mode' => 'table', 'tables' => [7]]]],
            ['כפל ב-8 ו-9', false, [['kind' => 'mul', 'mode' => 'table', 'tables' => [8, 9]]]],
            ['כל לוח הכפל', false, [['kind' => 'mul', 'mode' => 'table']]],
            ['כמה פעמים?', false, [['kind' => 'missing', 'mode' => 'factor']]],
            ['אתגר לוח הכפל', false, [
                ['kind' => 'mul', 'mode' => 'table', 'tables' => [6, 7, 8, 9]],
                ['kind' => 'mul', 'mode' => 'table'],
                ['kind' => 'missing', 'mode' => 'factor'],
                ['kind' => 'compare', 'mode' => 'mul_expression'],
            ]],

            // 4. Division
            ['חילוק ב-2, 5 ו-10', true, [['kind' => 'div', 'mode' => 'table', 'tables' => [2, 5, 10]]]],
            ['חילוק ב-3 ו-4', false, [['kind' => 'div', 'mode' => 'table', 'tables' => [3, 4]]]],
            ['חילוק ב-6 עד 9', false, [['kind' => 'div', 'mode' => 'table', 'tables' => [6, 7, 8, 9]]]],
            ['כפל וחילוק', false, [['kind' => 'mul', 'mode' => 'table'], ['kind' => 'div', 'mode' => 'table']]],
            ['כפל בעשרות', false, [['kind' => 'mul', 'mode' => 'tens']]],
            ['סדר פעולות', false, [['kind' => 'order', 'mode' => 'basic']]],
            ['תרגיל מול מספר', false, [['kind' => 'compare', 'mode' => 'mul_expression']]],
            ['אתגר החילוק', false, [
                ['kind' => 'div', 'mode' => 'table'],
                ['kind' => 'mul', 'mode' => 'tens'],
                ['kind' => 'order', 'mode' => 'basic'],
                ['kind' => 'missing', 'mode' => 'factor'],
            ]],

            // 5. Fractions and word problems
            ['חצי ורבע', false, [['kind' => 'fraction', 'mode' => 'of_unit', 'dens' => [2, 4]]]],
            ['שליש, חמישית ועשירית', false, [['kind' => 'fraction', 'mode' => 'of_unit', 'dens' => [3, 5, 10]]]],
            ['איזה שבר גדול יותר?', false, [['kind' => 'compare', 'mode' => 'fraction_unit']]],
            ['חילוק עם שארית', false, [['kind' => 'remainder', 'ask' => 'remainder']]],
            ['בעיות מילוליות', false, [['kind' => 'word', 'ops' => ['+', '-', '×', ':']]]],
            ['ערבוב גדול', false, [
                ['kind' => 'add', 'mode' => 'three_digit_carry'],
                ['kind' => 'sub', 'mode' => 'three_digit_borrow'],
                ['kind' => 'mul', 'mode' => 'table'],
                ['kind' => 'div', 'mode' => 'table'],
            ]],
            ['כמעט בפסגה', false, [
                ['kind' => 'fraction', 'mode' => 'of_unit'],
                ['kind' => 'remainder'],
                ['kind' => 'word'],
                ['kind' => 'order', 'mode' => 'basic'],
            ]],
            ['האתגר הגדול', false, [
                ['kind' => 'place', 'mode' => 'value', 'digits' => 3],
                ['kind' => 'add', 'mode' => 'three_digit_carry'],
                ['kind' => 'sub', 'mode' => 'three_digit_borrow'],
                ['kind' => 'mul', 'mode' => 'table'],
                ['kind' => 'div', 'mode' => 'table'],
                ['kind' => 'fraction', 'mode' => 'of_unit'],
                ['kind' => 'word'],
            ]],
        ];
    }
}
