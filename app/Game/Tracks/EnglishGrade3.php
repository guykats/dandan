<?php

namespace App\Game\Tracks;

use App\Game\Track;

/** Grade 3 English: the start of formal English: letters, letter sounds, first reading and words. */
class EnglishGrade3
{
    public static function make(): Track
    {
        return new Track('english', 3, [
            ['id' => 'sea', 'name' => 'עולם האותיות'],
            ['id' => 'savanna', 'name' => 'צלילים'],
            ['id' => 'jungle', 'name' => 'קוראים מילים'],
            ['id' => 'mountains', 'name' => 'מה זה אומר?'],
            ['id' => 'sky', 'name' => 'אלופי אנגלית'],
        ], self::stations());
    }

    /** @return list<array{0: string, 1: bool, 2: list<array<string, mixed>>}> */
    private static function stations(): array
    {
        $short = ['farm', 'wild', 'things', 'transport', 'nature', 'food', 'fruit', 'body'];

        return [
            // 1. Letters
            ['שומעים אות: A עד M', false, [['kind' => 'letter_listen', 'letters' => 'A-M']]],
            ['שומעים אות: N עד Z', false, [['kind' => 'letter_listen', 'letters' => 'N-Z']]],
            ['גדולה וקטנה: A עד M', false, [['kind' => 'letter_case', 'letters' => 'A-M', 'from' => 'upper']]],
            ['גדולה וקטנה: N עד Z', false, [['kind' => 'letter_case', 'letters' => 'N-Z', 'from' => 'upper']]],
            ['מקטנה לגדולה', false, [['kind' => 'letter_case', 'letters' => 'A-Z', 'from' => 'lower']]],
            ['סדר האל״ף-בי״ת', false, [['kind' => 'alphabet']]],
            ['שומעים אות קטנה', false, [['kind' => 'letter_listen', 'letters' => 'A-Z', 'case' => 'lower']]],
            ['אתגר האותיות', false, [
                ['kind' => 'letter_listen', 'letters' => 'A-Z', 'case' => 'lower'],
                ['kind' => 'letter_case', 'letters' => 'A-Z', 'from' => 'any'],
                ['kind' => 'alphabet'],
            ]],

            // 2. Letter sounds
            ['באיזו אות מתחיל?', false, [['kind' => 'first_letter', 'cats' => ['farm', 'things'], 'max_len' => 4, 'choices' => 3]]],
            ['עוד אות ראשונה', false, [['kind' => 'first_letter', 'cats' => $short, 'max_len' => 5]]],
            ['באיזו אות נגמר?', false, [['kind' => 'last_letter', 'cats' => $short, 'max_len' => 4]]],
            ['התנועה החסרה', false, [['kind' => 'missing_letter', 'cats' => $short, 'vowel' => true]]],
            ['איזו אות חסרה?', false, [['kind' => 'missing_letter', 'cats' => $short, 'max_len' => 5]]],
            ['שומעים ובוחרים מילה', false, [['kind' => 'hear_word', 'cats' => $short, 'max_len' => 4]]],
            ['קוראים ובוחרים תמונה', false, [['kind' => 'word_picture', 'cats' => ['farm', 'things'], 'max_len' => 4]]],
            ['אתגר הצלילים', false, [
                ['kind' => 'first_letter', 'cats' => $short, 'max_len' => 5],
                ['kind' => 'missing_letter', 'cats' => $short, 'vowel' => true],
                ['kind' => 'hear_word', 'cats' => $short, 'max_len' => 4],
                ['kind' => 'word_picture', 'cats' => ['farm', 'things'], 'max_len' => 4],
            ]],

            // 3. Reading words
            ['תמונה ומילה: חיות', false, [['kind' => 'picture_word', 'cats' => ['farm', 'wild'], 'say' => true]]],
            ['תמונה ומילה: חפצים', false, [['kind' => 'picture_word', 'cats' => ['things', 'transport']]]],
            ['מילה ותמונה: אוכל', false, [['kind' => 'word_picture', 'cats' => ['fruit', 'food']]]],
            ['מילה ותמונה: ערבוב', false, [['kind' => 'word_picture', 'cats' => ['farm', 'wild', 'things', 'nature', 'body']]]],
            ['מספרים במילים', false, [['kind' => 'number_word', 'cats' => ['numbers'], 'dir' => 'to_digit']]],
            ['צבעים במילים', false, [['kind' => 'word_picture', 'cats' => ['colors']]]],
            ['מילים ארוכות', false, [['kind' => 'picture_word', 'cats' => ['wild', 'fruit', 'things']]]],
            ['אתגר הקריאה', false, [
                ['kind' => 'picture_word', 'cats' => ['farm', 'wild', 'things']],
                ['kind' => 'word_picture', 'cats' => ['fruit', 'food', 'colors']],
                ['kind' => 'number_word', 'cats' => ['numbers'], 'dir' => 'to_digit'],
            ]],

            // 4. Meaning
            ['חיות באנגלית', false, [['kind' => 'he_en', 'cats' => ['farm', 'wild']]]],
            ['מה פירוש? חיות', false, [['kind' => 'en_he', 'cats' => ['farm', 'wild']]]],
            ['אוכל באנגלית', false, [['kind' => 'he_en', 'cats' => ['fruit', 'food']]]],
            ['מה פירוש? חפצים', false, [['kind' => 'en_he', 'cats' => ['things', 'transport']]]],
            ['צבעים ומספרים', false, [['kind' => 'he_en', 'cats' => ['colors', 'numbers']]]],
            ['הגוף שלי', false, [['kind' => 'en_he', 'cats' => ['body']]]],
            ['המשפחה', false, [['kind' => 'he_en', 'cats' => ['people']]]],
            ['אתגר המילים', false, [
                ['kind' => 'he_en', 'cats' => ['farm', 'wild', 'fruit', 'food']],
                ['kind' => 'en_he', 'cats' => ['things', 'body', 'people']],
                ['kind' => 'he_en', 'cats' => ['colors', 'numbers']],
            ]],

            // 5. Champions
            ['מספרים 11 עד 20', false, [['kind' => 'listen', 'cats' => ['teens']]]],
            ['ימות השבוע', false, [['kind' => 'sequence', 'set' => 'days']]],
            ['אותיות חסרות — עוד', false, [['kind' => 'missing_letter', 'cats' => ['wild', 'fruit', 'things', 'nature']]]],
            ['שומעים מילה — עוד', false, [['kind' => 'hear_word', 'cats' => $short]]],
            ['ערבוב מילים', false, [['kind' => 'he_en', 'cats' => $short], ['kind' => 'en_he', 'cats' => $short]]],
            ['ערבוב קריאה', false, [['kind' => 'picture_word', 'cats' => $short], ['kind' => 'word_picture', 'cats' => $short]]],
            ['כמעט בפסגה', false, [
                ['kind' => 'missing_letter', 'cats' => $short],
                ['kind' => 'hear_word', 'cats' => $short],
                ['kind' => 'en_he', 'cats' => $short],
                ['kind' => 'sequence', 'set' => 'days'],
            ]],
            ['האתגר הגדול', false, [
                ['kind' => 'letter_case', 'letters' => 'A-Z', 'from' => 'any'],
                ['kind' => 'first_letter', 'cats' => $short, 'max_len' => 5],
                ['kind' => 'missing_letter', 'cats' => $short],
                ['kind' => 'picture_word', 'cats' => $short],
                ['kind' => 'he_en', 'cats' => $short],
                ['kind' => 'en_he', 'cats' => $short],
            ]],
        ];
    }
}
