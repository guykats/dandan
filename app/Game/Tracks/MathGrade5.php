<?php

namespace App\Game\Tracks;

use App\Game\Track;

/** Grade 5 math: big numbers, long multiplication and division, fractions, first decimals. */
class MathGrade5
{
    public static function make(): Track
    {
        return new Track('math', 5, [
            ['id' => 'sea', 'name' => 'מספרים גדולים'],
            ['id' => 'savanna', 'name' => 'כפל וחילוק'],
            ['id' => 'jungle', 'name' => 'שברים'],
            ['id' => 'mountains', 'name' => 'מספרים עשרוניים'],
            ['id' => 'sky', 'name' => 'אלופי כיתה ה׳'],
        ], self::stations());
    }

    /** @return list<array{0: string, 1: bool, 2: list<array<string, mixed>>}> */
    private static function stations(): array
    {
        return [
            // 1. Big numbers
            ['ערך הספרה עד מיליון', false, [['kind' => 'place', 'mode' => 'value', 'digits' => 6]]],
            ['איזו ספרה במקום?', false, [['kind' => 'place', 'mode' => 'digit', 'digits' => 6]]],
            ['השוואת מספרים גדולים', false, [['kind' => 'compare', 'mode' => 'numbers', 'max' => 999999]]],
            ['עיגול לאלפים', false, [['kind' => 'round', 'to' => 1000, 'max' => 99999]]],
            ['סדרות של 1000', false, [['kind' => 'sequence', 'steps' => [1000, -1000, 500], 'max' => 99999]]],
            ['חיבור ארבע-ספרתי', false, [['kind' => 'add', 'mode' => 'four_digit']]],
            ['חיסור ארבע-ספרתי', false, [['kind' => 'sub', 'mode' => 'four_digit']]],
            ['אתגר המספרים', false, [
                ['kind' => 'place', 'mode' => 'value', 'digits' => 6],
                ['kind' => 'compare', 'mode' => 'numbers', 'max' => 999999],
                ['kind' => 'round', 'to' => 1000, 'max' => 99999],
                ['kind' => 'add', 'mode' => 'four_digit'],
            ]],

            // 2. Multiplication and division
            ['כפל בעשרות ומאות', false, [['kind' => 'mul', 'mode' => 'round_big']]],
            ['תלת-ספרתי כפול חד-ספרתי', false, [['kind' => 'mul', 'mode' => 'three_by_one']]],
            ['דו-ספרתי כפול דו-ספרתי', false, [['kind' => 'mul', 'mode' => 'two_by_two']]],
            ['חילוק ארוך', false, [['kind' => 'div', 'mode' => 'long']]],
            ['חילוק במספר דו-ספרתי', false, [['kind' => 'div', 'mode' => 'by_two_digit']]],
            ['סדר פעולות וסוגריים', false, [['kind' => 'order', 'mode' => 'parens'], ['kind' => 'order', 'mode' => 'basic']]],
            ['בעיות כפל וחילוק', false, [['kind' => 'word', 'ops' => ['×', ':'], 'size' => 'big']]],
            ['אתגר הכפל והחילוק', false, [
                ['kind' => 'mul', 'mode' => 'two_by_two'],
                ['kind' => 'div', 'mode' => 'long'],
                ['kind' => 'order', 'mode' => 'parens'],
                ['kind' => 'word', 'size' => 'big'],
            ]],

            // 3. Fractions
            ['שבר של כמות', false, [['kind' => 'fraction', 'mode' => 'of', 'dens' => [3, 4, 5, 6, 8, 10]]]],
            ['צמצום שברים', false, [['kind' => 'fraction', 'mode' => 'simplify']]],
            ['הרחבת שברים', false, [['kind' => 'fraction', 'mode' => 'equivalent']]],
            ['שבר מעורב', false, [['kind' => 'fraction', 'mode' => 'mixed']]],
            ['חיבור וחיסור, מכנה משותף', false, [['kind' => 'fraction', 'mode' => 'add_same'], ['kind' => 'fraction', 'mode' => 'sub_same']]],
            ['חיבור שברים, מכנים שונים', false, [['kind' => 'fraction', 'mode' => 'add_diff']]],
            ['השוואת שברים', false, [['kind' => 'compare', 'mode' => 'fraction_same_num'], ['kind' => 'compare', 'mode' => 'fraction_same_den']]],
            ['אתגר השברים', false, [
                ['kind' => 'fraction', 'mode' => 'simplify'],
                ['kind' => 'fraction', 'mode' => 'mixed'],
                ['kind' => 'fraction', 'mode' => 'add_diff'],
                ['kind' => 'fraction', 'mode' => 'of', 'dens' => [3, 4, 5, 6, 8, 10]],
            ]],

            // 4. Decimals
            ['עשיריות ומאיות', false, [['kind' => 'decimal', 'mode' => 'place']]],
            ['השוואת עשרוניים', false, [['kind' => 'compare', 'mode' => 'decimal']]],
            ['חיבור עשיריות', false, [['kind' => 'decimal', 'mode' => 'add_tenths']]],
            ['חיבור עשרוניים', false, [['kind' => 'decimal', 'mode' => 'add']]],
            ['חיסור עשרוניים', false, [['kind' => 'decimal', 'mode' => 'sub']]],
            ['כפל וחילוק ב-10 וב-100', false, [['kind' => 'decimal', 'mode' => 'shift']]],
            ['ממוצע', false, [['kind' => 'average']]],
            ['אתגר העשרוניים', false, [
                ['kind' => 'decimal', 'mode' => 'place'],
                ['kind' => 'compare', 'mode' => 'decimal'],
                ['kind' => 'decimal', 'mode' => 'add'],
                ['kind' => 'decimal', 'mode' => 'shift'],
            ]],

            // 5. Champions
            ['סימני התחלקות', false, [['kind' => 'divisible', 'by' => [3, 4, 6, 9]]]],
            ['ערבוב כפל וחילוק', false, [['kind' => 'mul', 'mode' => 'two_by_two'], ['kind' => 'div', 'mode' => 'long']]],
            ['ערבוב שברים', false, [['kind' => 'fraction', 'mode' => 'add_diff'], ['kind' => 'fraction', 'mode' => 'simplify'], ['kind' => 'compare', 'mode' => 'fraction_same_num']]],
            ['ערבוב עשרוניים', false, [['kind' => 'decimal', 'mode' => 'add'], ['kind' => 'decimal', 'mode' => 'sub'], ['kind' => 'compare', 'mode' => 'decimal']]],
            ['בעיות מילוליות', false, [['kind' => 'word', 'size' => 'big']]],
            ['ממוצע ובעיות', false, [['kind' => 'average'], ['kind' => 'word', 'size' => 'big']]],
            ['כמעט בפסגה', false, [
                ['kind' => 'mul', 'mode' => 'two_by_two'],
                ['kind' => 'fraction', 'mode' => 'add_diff'],
                ['kind' => 'decimal', 'mode' => 'add'],
                ['kind' => 'average'],
            ]],
            ['האתגר הגדול', false, [
                ['kind' => 'place', 'mode' => 'value', 'digits' => 6],
                ['kind' => 'mul', 'mode' => 'two_by_two'],
                ['kind' => 'div', 'mode' => 'long'],
                ['kind' => 'fraction', 'mode' => 'simplify'],
                ['kind' => 'fraction', 'mode' => 'add_diff'],
                ['kind' => 'decimal', 'mode' => 'shift'],
                ['kind' => 'compare', 'mode' => 'decimal'],
            ]],
        ];
    }
}
