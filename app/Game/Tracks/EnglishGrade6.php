<?php

namespace App\Game\Tracks;

use App\Game\Track;

/** Grade 6 English: harder words, all tenses together, and reading sentences. */
class EnglishGrade6
{
    public static function make(): Track
    {
        return new Track('english', 6, [
            ['id' => 'sea', 'name' => 'מילים מתקדמות'],
            ['id' => 'savanna', 'name' => 'הווה ועתיד'],
            ['id' => 'jungle', 'name' => 'כל הזמנים'],
            ['id' => 'mountains', 'name' => 'קריאה וכתיב'],
            ['id' => 'sky', 'name' => 'אלופי כיתה ו׳'],
        ], self::stations());
    }

    /** @return list<array{0: string, 1: bool, 2: list<array<string, mixed>>}> */
    private static function stations(): array
    {
        $vocab = ['abstract', 'verbs2', 'places', 'jobs', 'time', 'adjectives', 'sports', 'clothes'];
        $pictured = ['wild', 'fruit', 'things', 'transport', 'nature', 'clothes', 'places', 'jobs', 'sports', 'school'];
        $tenses = ['present_s', 'progressive', 'past_be', 'past_regular', 'past_irregular', 'future'];

        return [
            // 1. Advanced words
            ['מילים חשובות', false, [['kind' => 'en_he', 'cats' => ['abstract']]]],
            ['מילים חשובות באנגלית', false, [['kind' => 'he_en', 'cats' => ['abstract']]]],
            ['פעלים', false, [['kind' => 'he_en', 'cats' => ['verbs2']]]],
            ['תארים', false, [['kind' => 'en_he', 'cats' => ['adjectives', 'abstract']]]],
            ['מקומות ומקצועות', false, [['kind' => 'he_en', 'cats' => ['places', 'jobs']]]],
            ['זמן וספורט', false, [['kind' => 'en_he', 'cats' => ['time', 'sports']]]],
            ['הפכים', false, [['kind' => 'opposite']]],
            ['אתגר המילים', false, [['kind' => 'he_en', 'cats' => $vocab], ['kind' => 'en_he', 'cats' => $vocab], ['kind' => 'opposite']]],

            // 2. Present and future
            ['הווה פשוט', false, [['kind' => 'grammar', 'topics' => ['present_s', 'do_does']]]],
            ['עכשיו — ing', false, [['kind' => 'grammar', 'topics' => ['progressive']]]],
            ['הווה פשוט או ing?', false, [['kind' => 'grammar', 'topics' => ['present_s', 'progressive']]]],
            ['עתיד — will', false, [['kind' => 'grammar', 'topics' => ['future']]]],
            ['מחר אקנה…', false, [['kind' => 'sentence', 'templates' => ['future', 'want']]]],
            ['מילות שאלה', false, [['kind' => 'grammar', 'topics' => ['questions', 'do_does']]]],
            ['there is, there are', false, [['kind' => 'grammar', 'topics' => ['there', 'be']]]],
            ['אתגר ההווה והעתיד', false, [['kind' => 'grammar', 'topics' => ['present_s', 'progressive', 'future', 'questions']]]],

            // 3. All tenses
            ['עבר — חזרה', false, [['kind' => 'grammar', 'topics' => ['past_be', 'past_regular']]]],
            ['פעלים מיוחדים בעבר', false, [['kind' => 'grammar', 'topics' => ['past_irregular']]]],
            ['איזה זמן?', false, [['kind' => 'grammar', 'topics' => $tenses]]],
            ['השוואות', false, [['kind' => 'grammar', 'topics' => ['comparative', 'superlative']]]],
            ['אתמול ומחר', false, [['kind' => 'sentence', 'templates' => ['past', 'future']]]],
            ['a או an, יחיד ורבים', false, [['kind' => 'grammar', 'topics' => ['a_an', 'plural']]]],
            ['כל הדקדוק', false, [['kind' => 'grammar']]],
            ['אתגר הזמנים', false, [['kind' => 'grammar', 'topics' => $tenses], ['kind' => 'grammar', 'topics' => ['comparative', 'superlative', 'questions']]]],

            // 4. Reading and spelling
            ['איך כותבים? מילים ארוכות', false, [['kind' => 'spelling', 'cats' => $pictured, 'min' => 6]]],
            ['איך כותבים? מקומות', false, [['kind' => 'spelling', 'cats' => ['places', 'jobs', 'sports'], 'min' => 5]]],
            ['שומעים מילה ארוכה', false, [['kind' => 'hear_word', 'cats' => $pictured]]],
            ['מה פירוש המשפט?', false, [['kind' => 'sentence']]],
            ['האות החסרה', false, [['kind' => 'missing_letter', 'cats' => $pictured, 'say' => false]]],
            ['מספרים גדולים במילים', false, [['kind' => 'number_word', 'cats' => ['teens', 'tens'], 'dir' => 'to_word']]],
            ['ימים וחודשים', false, [['kind' => 'sequence', 'set' => 'months'], ['kind' => 'sequence', 'set' => 'days']]],
            ['אתגר הקריאה', false, [['kind' => 'spelling', 'cats' => $pictured, 'min' => 6], ['kind' => 'sentence'], ['kind' => 'hear_word', 'cats' => $pictured]]],

            // 5. Champions
            ['ערבוב מילים', false, [['kind' => 'he_en', 'cats' => $vocab], ['kind' => 'en_he', 'cats' => $vocab]]],
            ['ערבוב זמנים', false, [['kind' => 'grammar', 'topics' => $tenses]]],
            ['ערבוב דקדוק', false, [['kind' => 'grammar']]],
            ['ערבוב משפטים', false, [['kind' => 'sentence']]],
            ['ערבוב כתיב', false, [['kind' => 'spelling', 'cats' => $pictured, 'min' => 6]]],
            ['הפכים ומילים', false, [['kind' => 'opposite'], ['kind' => 'en_he', 'cats' => ['abstract']]]],
            ['כמעט בפסגה', false, [['kind' => 'grammar', 'topics' => $tenses], ['kind' => 'he_en', 'cats' => $vocab], ['kind' => 'sentence']]],
            ['האתגר הגדול', false, [
                ['kind' => 'he_en', 'cats' => $vocab],
                ['kind' => 'en_he', 'cats' => $vocab],
                ['kind' => 'grammar', 'topics' => $tenses],
                ['kind' => 'grammar', 'topics' => ['comparative', 'superlative', 'questions', 'do_does']],
                ['kind' => 'spelling', 'cats' => $pictured, 'min' => 6],
                ['kind' => 'sentence'],
                ['kind' => 'opposite'],
            ]],
        ];
    }
}
