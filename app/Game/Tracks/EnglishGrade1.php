<?php

namespace App\Game\Tracks;

use App\Game\Track;

/** Grade 1 English: mostly listening (hear a word, tap the picture) and the letters, no reading yet. */
class EnglishGrade1
{
    public static function make(): Track
    {
        return new Track('english', 1, [
            ['id' => 'savanna', 'name' => 'עולם החיות'],
            ['id' => 'jungle', 'name' => 'מה יש סביבי'],
            ['id' => 'sea', 'name' => 'עולם האותיות'],
        ], self::stations());
    }

    /** @return list<array{0: string, 1: bool, 2: list<array<string, mixed>>}> */
    private static function stations(): array
    {
        $animals = ['farm', 'wild'];

        return [
            // 1. Animals, colors, numbers
            ['חיות בחווה', false, [['kind' => 'listen', 'cats' => ['farm'], 'choices' => 3]]],
            ['חיות בטבע', false, [['kind' => 'listen', 'cats' => ['wild'], 'choices' => 3]]],
            ['כל החיות', false, [['kind' => 'listen', 'cats' => $animals]]],
            ['צבעים', false, [['kind' => 'listen', 'cats' => ['colors'], 'choices' => 3]]],
            ['עוד צבעים', false, [['kind' => 'listen', 'cats' => ['colors']]]],
            ['מספרים 1 עד 5', false, [['kind' => 'listen', 'cats' => ['numbers'], 'limit' => 5, 'choices' => 3]]],
            ['מספרים 1 עד 10', false, [['kind' => 'listen', 'cats' => ['numbers']]]],
            ['אתגר החיות', false, [
                ['kind' => 'listen', 'cats' => $animals],
                ['kind' => 'listen', 'cats' => ['colors']],
                ['kind' => 'listen', 'cats' => ['numbers']],
            ]],

            // 2. Around me
            ['פירות וירקות', false, [['kind' => 'listen', 'cats' => ['fruit']]]],
            ['אוכל', false, [['kind' => 'listen', 'cats' => ['food']]]],
            ['הגוף שלי', false, [['kind' => 'listen', 'cats' => ['body']]]],
            ['צעצועים וחפצים', false, [['kind' => 'listen', 'cats' => ['things']]]],
            ['בחוץ', false, [['kind' => 'listen', 'cats' => ['nature']]]],
            ['כלי תחבורה', false, [['kind' => 'listen', 'cats' => ['transport']]]],
            ['המשפחה', false, [['kind' => 'listen', 'cats' => ['people']]]],
            ['אתגר הסביבה', false, [
                ['kind' => 'listen', 'cats' => ['fruit', 'food']],
                ['kind' => 'listen', 'cats' => ['body', 'people']],
                ['kind' => 'listen', 'cats' => ['things', 'transport', 'nature']],
            ]],

            // 3. Letters
            ['אותיות A עד F', false, [['kind' => 'letter_listen', 'letters' => 'A-F', 'choices' => 3]]],
            ['אותיות G עד M', false, [['kind' => 'letter_listen', 'letters' => 'G-M', 'choices' => 3]]],
            ['אותיות N עד S', false, [['kind' => 'letter_listen', 'letters' => 'N-S', 'choices' => 3]]],
            ['אותיות T עד Z', false, [['kind' => 'letter_listen', 'letters' => 'T-Z', 'choices' => 3]]],
            ['כל האותיות', false, [['kind' => 'letter_listen', 'letters' => 'A-Z']]],
            ['באיזו אות מתחיל?', false, [['kind' => 'first_letter', 'cats' => ['farm', 'things'], 'max_len' => 4, 'choices' => 3]]],
            ['שומעים ובוחרים', false, [['kind' => 'listen', 'cats' => ['farm', 'wild', 'fruit', 'food', 'things', 'nature', 'transport']]]],
            ['האתגר הגדול', false, [
                ['kind' => 'letter_listen', 'letters' => 'A-Z'],
                ['kind' => 'listen', 'cats' => $animals],
                ['kind' => 'listen', 'cats' => ['colors', 'numbers']],
                ['kind' => 'listen', 'cats' => ['fruit', 'food', 'things', 'body']],
            ]],
        ];
    }
}
