<?php

namespace App\Game\Tracks;

use App\Game\Track;

/** Grade 5 English: wider vocabulary, the past tense, comparisons and questions. */
class EnglishGrade5
{
    public static function make(): Track
    {
        return new Track('english', 5, [
            ['id' => 'sea', 'name' => 'אוצר מילים'],
            ['id' => 'savanna', 'name' => 'זמן עבר'],
            ['id' => 'jungle', 'name' => 'השוואות ושאלות'],
            ['id' => 'mountains', 'name' => 'כתיב ומשפטים'],
            ['id' => 'sky', 'name' => 'אלופי כיתה ה׳'],
        ], self::stations());
    }

    /** @return list<array{0: string, 1: bool, 2: list<array<string, mixed>>}> */
    private static function stations(): array
    {
        $vocab = ['places', 'jobs', 'clothes', 'sports', 'time', 'verbs', 'verbs2', 'adjectives', 'school'];
        $pictured = ['farm', 'wild', 'fruit', 'food', 'things', 'transport', 'nature', 'clothes', 'places', 'jobs', 'sports'];

        return [
            // 1. Vocabulary
            ['מקומות', false, [['kind' => 'he_en', 'cats' => ['places']]]],
            ['מקצועות', false, [['kind' => 'en_he', 'cats' => ['jobs']]]],
            ['בגדים', false, [['kind' => 'he_en', 'cats' => ['clothes']]]],
            ['ספורט', false, [['kind' => 'en_he', 'cats' => ['sports']]]],
            ['זמנים', false, [['kind' => 'he_en', 'cats' => ['time']]]],
            ['עוד פעלים', false, [['kind' => 'en_he', 'cats' => ['verbs2']]]],
            ['פעלים באנגלית', false, [['kind' => 'he_en', 'cats' => ['verbs', 'verbs2']]]],
            ['אתגר המילים', false, [['kind' => 'he_en', 'cats' => $vocab], ['kind' => 'en_he', 'cats' => $vocab]]],

            // 2. Past tense
            ['was או were', false, [['kind' => 'grammar', 'topics' => ['past_be']]]],
            ['פעלים עם ed', false, [['kind' => 'grammar', 'topics' => ['past_regular']]]],
            ['פעלים מיוחדים בעבר', false, [['kind' => 'grammar', 'topics' => ['past_irregular']]]],
            ['עבר — ערבוב', false, [['kind' => 'grammar', 'topics' => ['past_be', 'past_regular', 'past_irregular']]]],
            ['אתמול ראיתי…', false, [['kind' => 'sentence', 'templates' => ['past'], 'cats' => ['farm', 'wild', 'things']]]],
            ['חזרה: הווה', false, [['kind' => 'grammar', 'topics' => ['be', 'present_s', 'has_have']]]],
            ['הווה או עבר?', false, [['kind' => 'grammar', 'topics' => ['present_s', 'past_regular', 'past_irregular']]]],
            ['אתגר זמן עבר', false, [['kind' => 'grammar', 'topics' => ['past_be', 'past_regular', 'past_irregular']], ['kind' => 'sentence', 'templates' => ['past']]]],

            // 3. Comparisons and questions
            ['גדול יותר — er', false, [['kind' => 'grammar', 'topics' => ['comparative']]]],
            ['הכי — est', false, [['kind' => 'grammar', 'topics' => ['superlative']]]],
            ['מילות שאלה', false, [['kind' => 'grammar', 'topics' => ['questions']]]],
            ['Do או Does', false, [['kind' => 'grammar', 'topics' => ['do_does']]]],
            ['הפכים', false, [['kind' => 'opposite']]],
            ['חודשי השנה', false, [['kind' => 'sequence', 'set' => 'months']]],
            ['השוואות — ערבוב', false, [['kind' => 'grammar', 'topics' => ['comparative', 'superlative']]]],
            ['אתגר ההשוואות', false, [['kind' => 'grammar', 'topics' => ['comparative', 'superlative', 'questions', 'do_does']], ['kind' => 'opposite']]],

            // 4. Spelling and sentences
            ['איך כותבים? מקומות ומקצועות', false, [['kind' => 'spelling', 'cats' => ['places', 'jobs'], 'min' => 4]]],
            ['איך כותבים? ערבוב', false, [['kind' => 'spelling', 'cats' => $pictured, 'min' => 5]]],
            ['שומעים מילה', false, [['kind' => 'hear_word', 'cats' => $pictured]]],
            ['מה פירוש המשפט?', false, [['kind' => 'sentence', 'templates' => ['have', 'see', 'want'], 'cats' => ['farm', 'wild', 'things', 'transport']]]],
            ['עוד משפטים', false, [['kind' => 'sentence', 'templates' => ['like', 'where', 'there'], 'cats' => ['farm', 'wild', 'things', 'fruit']]]],
            ['מספרים במילים', false, [['kind' => 'number_word', 'cats' => ['teens', 'tens'], 'dir' => 'to_word']]],
            ['האות החסרה', false, [['kind' => 'missing_letter', 'cats' => $pictured, 'say' => false]]],
            ['אתגר הכתיב', false, [['kind' => 'spelling', 'cats' => $pictured], ['kind' => 'sentence'], ['kind' => 'missing_letter', 'cats' => $pictured, 'say' => false]]],

            // 5. Champions
            ['ערבוב מילים', false, [['kind' => 'he_en', 'cats' => $vocab], ['kind' => 'en_he', 'cats' => $vocab]]],
            ['ערבוב דקדוק', false, [['kind' => 'grammar', 'topics' => ['past_be', 'past_irregular', 'comparative', 'questions', 'do_does']]]],
            ['ערבוב משפטים', false, [['kind' => 'sentence']]],
            ['ערבוב כתיב', false, [['kind' => 'spelling', 'cats' => $pictured, 'min' => 5]]],
            ['ימים וחודשים', false, [['kind' => 'sequence', 'set' => 'days'], ['kind' => 'sequence', 'set' => 'months']]],
            ['הפכים ופעלים', false, [['kind' => 'opposite'], ['kind' => 'en_he', 'cats' => ['verbs', 'verbs2']]]],
            ['כמעט בפסגה', false, [['kind' => 'grammar', 'topics' => ['past_irregular', 'superlative']], ['kind' => 'he_en', 'cats' => $vocab], ['kind' => 'spelling', 'cats' => $pictured]]],
            ['האתגר הגדול', false, [
                ['kind' => 'he_en', 'cats' => $vocab],
                ['kind' => 'en_he', 'cats' => $vocab],
                ['kind' => 'grammar', 'topics' => ['past_be', 'past_regular', 'past_irregular']],
                ['kind' => 'grammar', 'topics' => ['comparative', 'superlative', 'questions', 'do_does']],
                ['kind' => 'spelling', 'cats' => $pictured],
                ['kind' => 'sentence'],
            ]],
        ];
    }
}
