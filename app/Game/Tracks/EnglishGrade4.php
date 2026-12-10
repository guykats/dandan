<?php

namespace App\Game\Tracks;

use App\Game\Track;

/** Grade 4 English: more vocabulary, spelling, basic grammar and short sentences. */
class EnglishGrade4
{
    public static function make(): Track
    {
        return new Track('english', 4, [
            ['id' => 'sea', 'name' => 'אוצר מילים'],
            ['id' => 'savanna', 'name' => 'כתיב'],
            ['id' => 'jungle', 'name' => 'דקדוק'],
            ['id' => 'mountains', 'name' => 'משפטים'],
            ['id' => 'sky', 'name' => 'אלופי אנגלית'],
        ], self::stations());
    }

    /** @return list<array{0: string, 1: bool, 2: list<array<string, mixed>>}> */
    private static function stations(): array
    {
        $pictured = ['farm', 'wild', 'fruit', 'food', 'things', 'transport', 'nature', 'body', 'people', 'school'];
        $all = [...$pictured, 'colors', 'verbs', 'adjectives'];

        return [
            // 1. Vocabulary
            ['בית הספר', false, [['kind' => 'he_en', 'cats' => ['school']]]],
            ['פעלים', false, [['kind' => 'en_he', 'cats' => ['verbs']]]],
            ['טבע ומזג אוויר', false, [['kind' => 'he_en', 'cats' => ['nature']]]],
            ['תארים', false, [['kind' => 'en_he', 'cats' => ['adjectives']]]],
            ['בבית', false, [['kind' => 'he_en', 'cats' => ['things', 'people']]]],
            ['אוכל', false, [['kind' => 'en_he', 'cats' => ['fruit', 'food']]]],
            ['פעלים באנגלית', false, [['kind' => 'he_en', 'cats' => ['verbs']]]],
            ['אתגר המילים', false, [
                ['kind' => 'he_en', 'cats' => ['school', 'nature', 'verbs']],
                ['kind' => 'en_he', 'cats' => ['adjectives', 'verbs', 'things']],
            ]],

            // 2. Spelling
            ['איך כותבים? קל', false, [['kind' => 'spelling', 'cats' => ['farm', 'things', 'transport'], 'min' => 3]]],
            ['איך כותבים? חיות', false, [['kind' => 'spelling', 'cats' => ['wild']]]],
            ['איך כותבים? אוכל', false, [['kind' => 'spelling', 'cats' => ['fruit', 'food']]]],
            ['מספרים 11 עד 20', false, [['kind' => 'number_word', 'cats' => ['teens'], 'dir' => 'to_word']]],
            ['עשרות במילים', false, [['kind' => 'number_word', 'cats' => ['tens'], 'dir' => 'to_word']]],
            ['האות החסרה', false, [['kind' => 'missing_letter', 'cats' => $pictured, 'say' => false]]],
            ['איך כותבים? ערבוב', false, [['kind' => 'spelling', 'cats' => $pictured, 'min' => 5]]],
            ['אתגר הכתיב', false, [
                ['kind' => 'spelling', 'cats' => $pictured],
                ['kind' => 'number_word', 'cats' => ['teens', 'tens'], 'dir' => 'to_word'],
                ['kind' => 'missing_letter', 'cats' => $pictured, 'say' => false],
            ]],

            // 3. Grammar
            ['am, is, are', false, [['kind' => 'grammar', 'topics' => ['be']]]],
            ['a או an', false, [['kind' => 'grammar', 'topics' => ['a_an']]]],
            ['he, she, it, they', false, [['kind' => 'grammar', 'topics' => ['pronoun']]]],
            ['has או have', false, [['kind' => 'grammar', 'topics' => ['has_have']]]],
            ['יחיד ורבים', false, [['kind' => 'grammar', 'topics' => ['plural']]]],
            ['there is, there are', false, [['kind' => 'grammar', 'topics' => ['there']]]],
            ['ערבוב דקדוק', false, [['kind' => 'grammar', 'topics' => ['be', 'a_an', 'pronoun', 'has_have', 'plural', 'there']]]],
            ['אתגר הדקדוק', false, [['kind' => 'grammar']]],

            // 4. Sentences
            ['הפכים', false, [['kind' => 'opposite']]],
            ['ימות השבוע', false, [['kind' => 'sequence', 'set' => 'days']]],
            ['חודשי השנה', false, [['kind' => 'sequence', 'set' => 'months']]],
            ['מה פירוש המשפט?', false, [['kind' => 'sentence', 'templates' => ['have', 'see']]]],
            ['עוד משפטים', false, [['kind' => 'sentence', 'templates' => ['like', 'where'], 'cats' => ['farm', 'wild', 'things', 'transport']]]],
            ['הוא משחק — plays', false, [['kind' => 'grammar', 'topics' => ['present_s']]]],
            ['שומעים מילה ארוכה', false, [['kind' => 'hear_word', 'cats' => $pictured]]],
            ['אתגר המשפטים', false, [
                ['kind' => 'opposite'],
                ['kind' => 'sequence', 'set' => 'months'],
                ['kind' => 'sentence'],
                ['kind' => 'grammar', 'topics' => ['present_s', 'be']],
            ]],

            // 5. Champions
            ['ערבוב מילים', false, [['kind' => 'he_en', 'cats' => $all], ['kind' => 'en_he', 'cats' => $all]]],
            ['ערבוב כתיב', false, [['kind' => 'spelling', 'cats' => $pictured, 'min' => 5]]],
            ['ערבוב דקדוק', false, [['kind' => 'grammar']]],
            ['ערבוב משפטים', false, [['kind' => 'sentence'], ['kind' => 'opposite']]],
            ['שבוע וחודשים', false, [['kind' => 'sequence', 'set' => 'days'], ['kind' => 'sequence', 'set' => 'months']]],
            ['מספרים גדולים במילים', false, [['kind' => 'number_word', 'cats' => ['teens', 'tens'], 'dir' => 'to_word']]],
            ['כמעט בפסגה', false, [
                ['kind' => 'spelling', 'cats' => $pictured],
                ['kind' => 'grammar'],
                ['kind' => 'sentence'],
                ['kind' => 'en_he', 'cats' => ['verbs', 'adjectives']],
            ]],
            ['האתגר הגדול', false, [
                ['kind' => 'he_en', 'cats' => $all],
                ['kind' => 'en_he', 'cats' => $all],
                ['kind' => 'spelling', 'cats' => $pictured],
                ['kind' => 'grammar'],
                ['kind' => 'sentence'],
                ['kind' => 'opposite'],
            ]],
        ];
    }
}
