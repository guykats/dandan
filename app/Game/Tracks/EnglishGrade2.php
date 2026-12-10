<?php

namespace App\Game\Tracks;

use App\Game\Track;

/** Grade 2 English: more listening, all the letters, and the first letter sounds. */
class EnglishGrade2
{
    public static function make(): Track
    {
        return new Track('english', 2, [
            ['id' => 'savanna', 'name' => 'שומעים מילים'],
            ['id' => 'sea', 'name' => 'עולם האותיות'],
            ['id' => 'jungle', 'name' => 'צלילים ראשונים'],
        ], self::stations());
    }

    /** @return list<array{0: string, 1: bool, 2: list<array<string, mixed>>}> */
    private static function stations(): array
    {
        $everyday = ['farm', 'wild', 'fruit', 'food', 'things', 'transport', 'nature', 'body', 'people'];

        return [
            // 1. Listening
            ['כל החיות', false, [['kind' => 'listen', 'cats' => ['farm', 'wild']]]],
            ['צבעים ומספרים', false, [['kind' => 'listen', 'cats' => ['colors']], ['kind' => 'listen', 'cats' => ['numbers']]]],
            ['אוכל ופירות', false, [['kind' => 'listen', 'cats' => ['fruit', 'food']]]],
            ['הגוף והמשפחה', false, [['kind' => 'listen', 'cats' => ['body', 'people']]]],
            ['חפצים ותחבורה', false, [['kind' => 'listen', 'cats' => ['things', 'transport']]]],
            ['בגדים', false, [['kind' => 'listen', 'cats' => ['clothes']]]],
            ['מספרים 11 עד 20', false, [['kind' => 'listen', 'cats' => ['teens']]]],
            ['אתגר השמיעה', false, [['kind' => 'listen', 'cats' => $everyday], ['kind' => 'listen', 'cats' => ['colors', 'numbers', 'clothes']]]],

            // 2. Letters
            ['אותיות A עד M', false, [['kind' => 'letter_listen', 'letters' => 'A-M']]],
            ['אותיות N עד Z', false, [['kind' => 'letter_listen', 'letters' => 'N-Z']]],
            ['גדולה וקטנה: A עד M', false, [['kind' => 'letter_case', 'letters' => 'A-M', 'from' => 'upper', 'choices' => 3]]],
            ['גדולה וקטנה: N עד Z', false, [['kind' => 'letter_case', 'letters' => 'N-Z', 'from' => 'upper', 'choices' => 3]]],
            ['סדר האל״ף-בי״ת', false, [['kind' => 'alphabet']]],
            ['שומעים אות קטנה', false, [['kind' => 'letter_listen', 'letters' => 'A-Z', 'case' => 'lower']]],
            ['מקטנה לגדולה', false, [['kind' => 'letter_case', 'letters' => 'A-Z', 'from' => 'lower']]],
            ['אתגר האותיות', false, [
                ['kind' => 'letter_listen', 'letters' => 'A-Z'],
                ['kind' => 'letter_case', 'letters' => 'A-Z', 'from' => 'any'],
                ['kind' => 'alphabet'],
            ]],

            // 3. First sounds
            ['באיזו אות מתחיל? חיות', false, [['kind' => 'first_letter', 'cats' => ['farm', 'wild'], 'max_len' => 5, 'choices' => 3]]],
            ['באיזו אות מתחיל? חפצים', false, [['kind' => 'first_letter', 'cats' => ['things', 'transport'], 'max_len' => 5, 'choices' => 3]]],
            ['באיזו אות מתחיל? ערבוב', false, [['kind' => 'first_letter', 'cats' => $everyday, 'max_len' => 5]]],
            ['קוראים מילה קצרה', false, [['kind' => 'word_picture', 'cats' => ['farm', 'things'], 'max_len' => 3, 'choices' => 3]]],
            ['שומעים ובוחרים מילה', false, [['kind' => 'hear_word', 'cats' => ['farm', 'things'], 'max_len' => 3]]],
            ['ימות השבוע', false, [['kind' => 'sequence', 'set' => 'days']]],
            ['כמעט בפסגה', false, [['kind' => 'first_letter', 'cats' => $everyday, 'max_len' => 5], ['kind' => 'listen', 'cats' => $everyday]]],
            ['האתגר הגדול', false, [
                ['kind' => 'listen', 'cats' => $everyday],
                ['kind' => 'letter_listen', 'letters' => 'A-Z', 'case' => 'lower'],
                ['kind' => 'letter_case', 'letters' => 'A-Z', 'from' => 'any'],
                ['kind' => 'first_letter', 'cats' => $everyday, 'max_len' => 5],
            ]],
        ];
    }
}
