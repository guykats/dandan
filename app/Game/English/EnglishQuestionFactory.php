<?php

namespace App\Game\English;

use InvalidArgumentException;
use Random\Randomizer;

/**
 * English exercises for Hebrew-speaking kids. Every question is a 'prompt' card:
 *   choices  are indexes 0..n-1 into labels (words, letters or pictures)
 *   speech   is the Hebrew instruction, speechEn the English words read after it
 *   data     emoji (picture), big (English text, ? or ___ for the blank), text (Hebrew line), listen (ear icon)
 */
class EnglishQuestionFactory
{
    private const VOWELS = ['a', 'e', 'i', 'o', 'u'];

    /** Letters that make the same sound in some words, so they are never offered against each other. */
    private const SOUND_ALIKE = [
        'c' => ['k', 's'], 'k' => ['c'], 's' => ['c', 'z'], 'z' => ['s'], 'g' => ['j'], 'j' => ['g'],
        'f' => ['p'], 'y' => ['i', 'e'], 'i' => ['y', 'e'], 'e' => ['i', 'y'], 'w' => ['u'], 'u' => ['w', 'o'],
        'o' => ['u'], 'q' => ['k', 'c'], 'x' => ['z'],
    ];

    public function __construct(private Randomizer $random) {}

    /**
     * @param  array<string, mixed>  $spec
     * @return array<string, mixed>
     */
    public function make(array $spec, int $choiceCount = 4): array
    {
        $count = (int) ($spec['choices'] ?? $choiceCount);

        return match ($spec['kind']) {
            'listen' => $this->listen($spec, $count),
            'letter_listen' => $this->letterListen($spec, $count),
            'letter_case' => $this->letterCase($spec, $count),
            'alphabet' => $this->alphabet($count),
            'first_letter' => $this->firstLetter($spec, $count),
            'last_letter' => $this->lastLetter($spec, $count),
            'missing_letter' => $this->missingLetter($spec, $count),
            'hear_word' => $this->hearWord($spec, $count),
            'picture_word' => $this->pictureWord($spec, $count),
            'word_picture' => $this->wordPicture($spec, $count),
            'he_en' => $this->hebrewToEnglish($spec, $count),
            'en_he' => $this->englishToHebrew($spec, $count),
            'spelling' => $this->spelling($spec, $count),
            'number_word' => $this->numberWord($spec, $count),
            'opposite' => $this->opposite($count),
            'sequence' => $this->wordSequence($spec, $count),
            'grammar' => $this->grammar($spec),
            'sentence' => $this->sentence($spec, $count),
            default => throw new InvalidArgumentException("Unknown English kind: {$spec['kind']}"),
        };
    }

    // ------------------------------------------------------------ listening

    /** Hear an English word, tap its picture. */
    private function listen(array $spec, int $count): array
    {
        [$word, $others] = $this->entryAndOthers($spec, $count - 1, 'emoji');

        return $this->build('listen', "{$word['en']} → {$word['emoji']}", 'לחץ על התמונה של', $word['en'],
            $word['emoji'], array_column($others, 'emoji'),
            ['text' => 'מה שמעת?', 'listen' => true]);
    }

    /** Hear a letter name, tap the letter. */
    private function letterListen(array $spec, int $count): array
    {
        $letters = $this->letters($spec);
        $letter = $this->pick($letters);
        $lower = ($spec['case'] ?? 'upper') === 'lower';
        $shown = fn (string $l) => $lower ? strtolower($l) : $l;
        $others = array_map($shown, $this->sample(array_diff($letters, [$letter]), $count - 1));

        return $this->build('letters', "Letter {$letter}", 'איזו אות שמעת?', "The letter {$letter}.",
            $shown($letter), $others, ['text' => 'איזו אות שמעת?', 'listen' => true]);
    }

    // -------------------------------------------------------------- letters

    /** Capital G → small g, or the other way around. */
    private function letterCase(array $spec, int $count): array
    {
        $letters = $this->letters($spec);
        $letter = $this->pick($letters);
        $from = $spec['from'] ?? 'upper';
        if ($from === 'any') {
            $from = $this->pick(['upper', 'lower']);
        }

        // Look-alike pairs make the best distractors (b/d/p/q, m/n...).
        $alike = ['B' => ['D', 'P', 'Q'], 'D' => ['B', 'P', 'Q'], 'P' => ['B', 'D', 'Q'], 'Q' => ['P', 'G', 'O'], 'M' => ['N', 'W'], 'N' => ['M', 'H'], 'U' => ['V', 'N'], 'V' => ['U', 'Y'], 'H' => ['N', 'K'], 'I' => ['L', 'J'], 'L' => ['I', 'J'], 'J' => ['I', 'G']];
        $pool = array_values(array_unique([...($alike[$letter] ?? []), ...$this->sample(array_diff(range('A', 'Z'), [$letter]), 6)]));
        $others = array_slice(array_values(array_diff($pool, [$letter])), 0, $count - 1);

        if ($from === 'upper') {
            return $this->build('letters', "{$letter} → ".strtolower($letter), 'איזו אות קטנה מתאימה לאות הגדולה?', null,
                strtolower($letter), array_map('strtolower', $others), ['text' => 'איזו אות קטנה מתאימה?', 'big' => $letter]);
        }

        return $this->build('letters', strtolower($letter)." → {$letter}", 'איזו אות גדולה מתאימה לאות הקטנה?', null,
            $letter, $others, ['text' => 'איזו אות גדולה מתאימה?', 'big' => strtolower($letter)]);
    }

    /** A B C ? */
    private function alphabet(int $count): array
    {
        $start = $this->int(0, 22);
        $run = array_slice(range('A', 'Z'), $start, 4);
        $answer = array_pop($run);
        $near = array_filter([chr(ord($answer) + 1), chr(ord($answer) - 2), chr(ord($answer) + 2), chr(ord($answer) - 3)], fn ($l) => ctype_upper($l) && ! in_array($l, $run, true));
        $others = array_slice(array_values(array_unique([...$near, ...$this->sample(array_diff(range('A', 'Z'), [$answer, ...$run]), 3)])), 0, $count - 1);

        return $this->build('letters', implode(' ', $run).' ?', 'איזו אות באה אחר כך?', implode(', ', $run),
            $answer, $others, ['text' => 'איזו אות באה אחר כך?', 'big' => implode(' ', $run).' ?']);
    }

    // -------------------------------------------------------------- phonics

    /** Picture and word read aloud: which letter does it start with? */
    private function firstLetter(array $spec, int $count): array
    {
        $word = $this->pickEntry($spec, fn ($e) => ! preg_match('/^(ch|sh|th|ph|wh|kn|wr)/', $e['en']) && ! str_contains($e['en'], ' '));
        $letter = $word['en'][0];

        return $this->build('phonics', "{$word['en']} → {$letter}", 'באיזו אות מתחילה המילה', $word['en'],
            $letter, $this->letterDistractors($letter, $count - 1), ['emoji' => $word['emoji'], 'text' => 'באיזו אות מתחילה?']);
    }

    private function lastLetter(array $spec, int $count): array
    {
        $word = $this->pickEntry($spec, fn ($e) => ! preg_match('/(e|h|y|w|ss|ll)$/', $e['en']) && ! str_contains($e['en'], ' '));
        $letter = substr($word['en'], -1);

        return $this->build('phonics', "{$word['en']} → {$letter}", 'באיזו אות מסתיימת המילה', $word['en'],
            $letter, $this->letterDistractors($letter, $count - 1), ['emoji' => $word['emoji'], 'text' => 'באיזו אות מסתיימת?']);
    }

    /** c?t with a picture of a cat: which letter is missing? */
    private function missingLetter(array $spec, int $count): array
    {
        $vowelOnly = (bool) ($spec['vowel'] ?? false);
        $word = $this->pickEntry($spec, fn ($e) => ! str_contains($e['en'], ' ') && (! $vowelOnly || preg_match('/^[^aeiou]+[aeiou][^aeiou]+$/', $e['en'])));
        $en = $word['en'];

        $positions = [];
        for ($i = 0; $i < strlen($en); $i++) {
            $isVowel = in_array($en[$i], self::VOWELS, true);
            // Skip doubled letters (ball): either blank would be right.
            $doubled = ($en[$i - 1] ?? '') === $en[$i] || ($en[$i + 1] ?? '') === $en[$i];
            if (! $doubled && (! $vowelOnly || $isVowel) && ($i > 0 || strlen($en) <= 3)) {
                $positions[] = $i;
            }
        }
        $pos = $this->pick($positions ?: [1]);
        $letter = $en[$pos];
        $pool = in_array($letter, self::VOWELS, true) ? self::VOWELS : range('a', 'z');

        // A distractor must not spell another real word (h?t could be hat, hot, hit, hut).
        $real = WordBank::allWords();
        $candidates = array_values(array_filter(
            $this->random->shuffleArray($pool),
            fn ($l) => $l !== $letter && ! isset($real[substr_replace($en, $l, $pos, 1)]) && ! in_array($l, self::SOUND_ALIKE[$letter] ?? [], true),
        ));
        if (count($candidates) < $count - 1) {
            $candidates = [...$candidates, ...$this->sample(array_diff(range('a', 'z'), [$letter, ...$candidates]), $count - 1)];
        }

        $masked = substr_replace($en, '?', $pos, 1);

        return $this->build('phonics', $masked, 'איזו אות חסרה במילה', ($spec['say'] ?? true) ? $en : null,
            $letter, array_slice($candidates, 0, $count - 1), ['emoji' => $word['emoji'], 'big' => $masked, 'text' => 'איזו אות חסרה?']);
    }

    // -------------------------------------------------------------- reading

    /** Hear a word, pick how it's written among similar-looking words. */
    private function hearWord(array $spec, int $count): array
    {
        $word = $this->pickEntry($spec, fn ($e) => ! str_contains($e['en'], ' '));
        $others = $this->similarWords($word['en'], $count - 1);

        return $this->build('reading', "{$word['en']} (שמיעה)", 'איזו מילה שמעת?', $word['en'],
            $word['en'], $others, ['text' => 'איזו מילה שמעת?', 'listen' => true]);
    }

    /** Picture → written word. */
    private function pictureWord(array $spec, int $count): array
    {
        [$word, $others] = $this->entryAndOthers($spec, $count - 1, 'en');
        $say = (bool) ($spec['say'] ?? false);

        return $this->build('reading', "{$word['emoji']} → {$word['en']}", $say ? 'איזו מילה מתאימה לתמונה? שמע:' : 'איזו מילה מתאימה לתמונה?', $say ? $word['en'] : null,
            $word['en'], array_column($others, 'en'), ['emoji' => $word['emoji'], 'text' => 'איזו מילה מתאימה?']);
    }

    /** Written word → picture. */
    private function wordPicture(array $spec, int $count): array
    {
        [$word, $others] = $this->entryAndOthers($spec, $count - 1, 'emoji');

        return $this->build('reading', "{$word['en']} → {$word['emoji']}", 'קרא את המילה ובחר את התמונה', null,
            $word['emoji'], array_column($others, 'emoji'), ['big' => $word['en'], 'text' => 'איזו תמונה מתאימה?']);
    }

    /** 15 → fifteen, or fifteen → 15. */
    private function numberWord(array $spec, int $count): array
    {
        [$word, $others] = $this->entryAndOthers($spec, $count - 1, 'en');

        if (($spec['dir'] ?? 'to_word') === 'to_digit') {
            return $this->build('reading', "{$word['en']} → {$word['emoji']}", 'איזה מספר כתוב כאן?', null,
                $word['emoji'], array_column($others, 'emoji'), ['big' => $word['en'], 'text' => 'איזה מספר כתוב?']);
        }

        return $this->build('reading', "{$word['emoji']} → {$word['en']}", 'איך כותבים את המספר באנגלית?', null,
            $word['en'], array_column($others, 'en'), ['big' => $word['emoji'], 'text' => 'איך כותבים באנגלית?']);
    }

    // ----------------------------------------------------------- vocabulary

    private function hebrewToEnglish(array $spec, int $count): array
    {
        [$word, $others] = $this->entryAndOthers($spec, $count - 1, 'en');

        return $this->build('vocab', "{$word['he']} → {$word['en']}", "איך אומרים {$word['he']} באנגלית?", null,
            $word['en'], array_column($others, 'en'), ['big' => $word['he'], 'bigDir' => 'rtl', 'text' => 'איך אומרים באנגלית?'],
            ['kind' => 'text', 'text' => $word['emoji']]);
    }

    private function englishToHebrew(array $spec, int $count): array
    {
        [$word, $others] = $this->entryAndOthers($spec, $count - 1, 'he');

        return $this->build('vocab', "{$word['en']} → {$word['he']}", 'מה פירוש המילה', $word['en'],
            $word['he'], array_column($others, 'he'), ['big' => $word['en'], 'text' => 'מה פירוש המילה?'],
            ['kind' => 'text', 'text' => $word['emoji']]);
    }

    private function opposite(int $count): array
    {
        [$a, $b] = $this->pick(WordBank::OPPOSITES);
        if ($this->random->getInt(0, 1)) {
            [$a, $b] = [$b, $a];
        }
        $taken = [$a, $b];
        $others = [];
        foreach ($this->random->shuffleArray(WordBank::OPPOSITES) as $pair) {
            foreach ($pair as $w) {
                if (! in_array($w, $taken, true) && count($others) < $count - 1) {
                    $others[] = $w;
                    $taken[] = $w;
                }
            }
        }

        return $this->build('vocab', "{$a} ↔ {$b}", 'מה ההפך של המילה', $a,
            $b, $others, ['big' => $a, 'text' => 'מה ההפך?']);
    }

    /** Monday, Tuesday, ___ */
    private function wordSequence(array $spec, int $count): array
    {
        $set = ($spec['set'] ?? 'days') === 'months' ? WordBank::MONTHS : WordBank::DAYS;
        $n = count($set);
        $start = $this->int(0, $n - 1);
        $run = [$set[$start], $set[($start + 1) % $n]];
        $answer = $set[($start + 2) % $n];
        $others = $this->sample(array_diff($set, [...$run, $answer]), $count - 1);

        return $this->build('vocab', implode(', ', $run).', ?', 'מה בא אחר כך?', implode(', ', $run),
            $answer, $others, ['big' => implode(', ', $run).', ___', 'text' => 'מה בא אחר כך?']);
    }

    /** I have a dog. → יש לי כלב. */
    private function sentence(array $spec, int $count): array
    {
        $templates = [
            'have' => ['I have a %s.', 'יש לי %s.'],
            'see' => ['I see a %s.', 'אני רואה %s.'],
            'like' => ['I like the %s.', 'אני אוהב את ה%s.'],
            'where' => ['Where is the %s?', 'איפה ה%s?'],
            'past' => ['Yesterday I saw a %s.', 'אתמול ראיתי %s.'],
            'future' => ['Tomorrow I will buy a %s.', 'מחר אקנה %s.'],
            'want' => ['I want a %s.', 'אני רוצה %s.'],
            'there' => ['There is a %s in the garden.', 'יש %s בגינה.'],
        ];
        $keys = $spec['templates'] ?? array_keys($templates);
        [$en, $he] = $templates[$this->pick($keys)];

        [$word, $others] = $this->entryAndOthers(['cats' => $spec['cats'] ?? ['farm', 'wild', 'things'], 'single' => true], $count - 1, 'he');
        $article = in_array($word['en'][0], self::VOWELS, true) ? 'an' : 'a';
        $sentenceEn = str_replace(' a %s', " {$article} %s", $en);
        $sentenceEn = sprintf($sentenceEn, $word['en']);

        return $this->build('vocab', $sentenceEn, 'מה פירוש המשפט?', $sentenceEn,
            sprintf($he, $word['he']), array_map(fn ($o) => sprintf($he, $o['he']), $others),
            ['big' => $sentenceEn, 'text' => 'מה פירוש המשפט?']);
    }

    // ------------------------------------------------------------- spelling

    /** Picture and word read aloud: which spelling is right? */
    private function spelling(array $spec, int $count): array
    {
        $min = (int) ($spec['min'] ?? 4);
        $word = $this->pickEntry($spec, fn ($e) => strlen($e['en']) >= $min && ! str_contains($e['en'], ' '));
        $wrong = $this->misspellings($word['en'], $count - 1);

        return $this->build('spelling', "איות: {$word['en']}", 'איך כותבים נכון את המילה', $word['en'],
            $word['en'], $wrong, ['emoji' => $word['emoji'], 'text' => 'מה הכתיב הנכון?']);
    }

    // -------------------------------------------------------------- grammar

    private function grammar(array $spec): array
    {
        $topic = $this->pick($spec['topics'] ?? ['be', 'a_an', 'has_have', 'plural', 'pronoun', 'present_s', 'there']);

        [$sentence, $answer, $options, $hint] = match ($topic) {
            'be' => $this->grammarBe(),
            'a_an' => $this->grammarArticle(),
            'has_have' => $this->grammarHave(),
            'plural' => $this->grammarPlural(),
            'pronoun' => $this->grammarPronoun(),
            'present_s' => $this->grammarPresent(),
            'there' => $this->grammarThere(),
            'past_be' => $this->grammarPastBe(),
            'past_regular' => $this->grammarPastRegular(),
            'past_irregular' => $this->grammarPastIrregular(),
            'comparative' => $this->grammarCompare(false),
            'superlative' => $this->grammarCompare(true),
            'progressive' => $this->grammarProgressive(),
            'questions' => $this->grammarQuestionWords(),
            'future' => $this->grammarFuture(),
            'do_does' => $this->grammarDoDoes(),
            default => throw new InvalidArgumentException("Unknown grammar topic: {$topic}"),
        };

        $others = array_values(array_filter($options, fn ($o) => $o !== $answer));

        return $this->build('grammar', $sentence, 'איזו מילה משלימה את המשפט?', null,
            $answer, $others, ['big' => $sentence, 'text' => 'השלם את המשפט'], ['kind' => 'text', 'text' => $hint]);
    }

    /** @return array{0: string, 1: string, 2: list<string>, 3: string} */
    private function grammarBe(): array
    {
        $subjects = [
            ['I', 'am'], ['He', 'is'], ['She', 'is'], ['It', 'is'], ['We', 'are'], ['You', 'are'], ['They', 'are'],
            ['My mom', 'is'], ['The dog', 'is'], ['The kids', 'are'], ['Dan and Noa', 'are'],
        ];
        $endings = ['happy.', 'at school.', 'in the park.', 'hungry.', 'tired.', 'at home.', 'in the garden.', 'my friend.'];
        [$subject, $verb] = $this->pick($subjects);
        $ending = $this->pick($endings);
        if ($ending === 'my friend.' && $verb === 'are') {
            $ending = 'my friends.';
        }
        if ($ending === 'my friend.' && $subject === 'I') {
            $ending = 'happy.';
        }

        return ["{$subject} ___ {$ending}", $verb, ['am', 'is', 'are'], 'I → am · he / she / it → is · we / you / they → are'];
    }

    private function grammarArticle(): array
    {
        $nouns = ['apple', 'egg', 'elephant', 'owl', 'umbrella', 'orange', 'eagle', 'ice cream', 'dog', 'cat', 'ball', 'book', 'banana', 'pencil', 'house', 'car', 'monkey', 'lemon'];
        $noun = $this->pick($nouns);
        $answer = in_array($noun[0], self::VOWELS, true) ? 'an' : 'a';

        return ["I have ___ {$noun}.", $answer, ['a', 'an'], 'לפני מילה שמתחילה בתנועה (a, e, i, o, u) כותבים an'];
    }

    private function grammarHave(): array
    {
        $subjects = [['I', 'have'], ['You', 'have'], ['We', 'have'], ['They', 'have'], ['He', 'has'], ['She', 'has'], ['My brother', 'has'], ['The cat', 'has']];
        $objects = ['a red ball.', 'two dogs.', 'a new bike.', 'a big house.', 'blue eyes.', 'a sister.', 'a lot of books.'];
        [$subject, $verb] = $this->pick($subjects);

        return ["{$subject} ___ ".$this->pick($objects), $verb, ['have', 'has'], 'he / she / it → has · I / you / we / they → have'];
    }

    private function grammarPlural(): array
    {
        // [singular, plural, wrong plural]
        $nouns = [
            ['cat', 'cats', 'cates'], ['dog', 'dogs', 'doges'], ['box', 'boxes', 'boxs'], ['bus', 'buses', 'buss'],
            ['fox', 'foxes', 'foxs'], ['dish', 'dishes', 'dishs'], ['mouse', 'mice', 'mouses'], ['foot', 'feet', 'foots'],
            ['tooth', 'teeth', 'tooths'], ['child', 'children', 'childs'], ['man', 'men', 'mans'], ['ball', 'balls', 'balles'],
            ['book', 'books', 'bookes'], ['watch', 'watches', 'watchs'], ['baby', 'babies', 'babys'],
        ];
        [$one, $many, $wrong] = $this->pick($nouns);
        $number = $this->pick(['two', 'three', 'four', 'five', 'six']);

        return ["one {$one}, {$number} ___", $many, [$many, $one, $wrong], 'ברבים מוסיפים s, ואחרי s, x, sh, ch מוסיפים es'];
    }

    private function grammarPronoun(): array
    {
        $items = [
            ['___ is my brother.', 'He'], ['___ is my sister.', 'She'], ['___ is my dad.', 'He'], ['___ is my mom.', 'She'],
            ['___ is my dog.', 'It'], ['___ is a big tree.', 'It'], ['___ are my friends.', 'They'], ['___ are my parents.', 'They'],
        ];
        [$sentence, $answer] = $this->pick($items);

        return [$sentence, $answer, ['He', 'She', 'It', 'They'], 'he = הוא · she = היא · it = זה (חפץ או חיה) · they = הם'];
    }

    private function grammarPresent(): array
    {
        $verbs = [
            ['play', 'plays', 'football'], ['read', 'reads', 'books'], ['eat', 'eats', 'apples'], ['drink', 'drinks', 'milk'],
            ['go', 'goes', 'to school'], ['watch', 'watches', 'TV'], ['like', 'likes', 'pizza'], ['ride', 'rides', 'a bike'],
        ];
        [$base, $s, $rest] = $this->pick($verbs);
        [$subject, $third] = $this->pick([['He', true], ['She', true], ['My dad', true], ['Noa', true], ['I', false], ['We', false], ['They', false], ['You', false]]);

        return ["{$subject} ___ {$rest} every day.", $third ? $s : $base, [$base, $s], 'אחרי he / she / it מוסיפים s לפועל'];
    }

    private function grammarThere(): array
    {
        $plurals = [['a cat', 'cats'], ['a book', 'books'], ['a tree', 'trees'], ['an apple', 'apples'], ['a car', 'cars']];
        [$single, $plural] = $this->pick($plurals);
        $many = $this->random->getInt(0, 1) === 1;
        $number = $this->pick(['two', 'three', 'four', 'five']);
        $sentence = $many ? "There ___ {$number} {$plural} in the room." : "There ___ {$single} in the room.";

        return [$sentence, $many ? 'are' : 'is', ['is', 'are'], 'אחד → there is · הרבה → there are'];
    }

    private function grammarPastBe(): array
    {
        [$subject, $verb] = $this->pick([['I', 'was'], ['He', 'was'], ['She', 'was'], ['It', 'was'], ['We', 'were'], ['You', 'were'], ['They', 'were'], ['My friends', 'were'], ['The dog', 'was']]);
        $ending = $this->pick(['at home yesterday.', 'at school yesterday.', 'happy last week.', 'tired last night.', 'in the park on Monday.']);

        return ["{$subject} ___ {$ending}", $verb, ['was', 'were', 'is', 'are'], 'עבר: I / he / she / it → was · we / you / they → were'];
    }

    private function grammarPastRegular(): array
    {
        [$base, $past, $rest] = $this->pick([
            ['play', 'played', 'football'], ['watch', 'watched', 'TV'], ['clean', 'cleaned', 'my room'], ['cook', 'cooked', 'dinner'],
            ['visit', 'visited', 'grandma'], ['help', 'helped', 'my dad'], ['open', 'opened', 'the door'], ['walk', 'walked', 'to school'],
        ]);
        $subject = $this->pick(['I', 'She', 'We', 'They', 'My brother']);
        $s = in_array($subject, ['She', 'My brother'], true) ? $base.($base === 'watch' ? 'es' : 's') : $base;

        return ['Yesterday '.$this->mid($subject)." ___ {$rest}.", $past, array_values(array_unique([$past, $base, $s, $base.'ing'])), 'בעבר מוסיפים ed לפועל: play → played'];
    }

    private function grammarPastIrregular(): array
    {
        [$base, $past, $rest] = $this->pick([
            ['go', 'went', 'to the park'], ['eat', 'ate', 'pizza'], ['see', 'saw', 'a movie'], ['have', 'had', 'a party'],
            ['write', 'wrote', 'a letter'], ['drink', 'drank', 'juice'], ['swim', 'swam', 'in the sea'], ['buy', 'bought', 'a new bag'],
            ['take', 'took', 'the bus'], ['make', 'made', 'a cake'], ['sing', 'sang', 'a song'], ['run', 'ran', 'fast'],
        ]);
        $subject = $this->pick(['I', 'She', 'We', 'They', 'Tom']);

        return ['Last week '.$this->mid($subject)." ___ {$rest}.", $past, [$past, $base.'ed', $base, $base.'s'], 'יש פעלים שבעבר משתנים לגמרי: go → went, eat → ate'];
    }

    private function grammarCompare(bool $most): array
    {
        // [adjective, comparative, superlative, wrong comparative]
        $adjectives = [
            ['big', 'bigger', 'biggest', 'more big'], ['fast', 'faster', 'fastest', 'more fast'], ['tall', 'taller', 'tallest', 'more tall'],
            ['small', 'smaller', 'smallest', 'more small'], ['heavy', 'heavier', 'heaviest', 'heavyer'], ['good', 'better', 'best', 'gooder'],
            ['beautiful', 'more beautiful', 'most beautiful', 'beautifuller'], ['hot', 'hotter', 'hottest', 'hoter'],
        ];
        [$adj, $er, $est, $wrong] = $this->pick($adjectives);
        $pairs = [
            'big' => ['An elephant', 'a cat'], 'fast' => ['A car', 'a bike'], 'tall' => ['A giraffe', 'a dog'], 'small' => ['A mouse', 'a horse'],
            'heavy' => ['A truck', 'a car'], 'good' => ['Pizza', 'soup'], 'beautiful' => ['A rainbow', 'a cloud'], 'hot' => ['The sun', 'the moon'],
        ];
        [$a, $b] = $pairs[$adj];

        if ($most) {
            $sentence = match ($adj) {
                'good' => 'This is the ___ day of my life!',
                'hot' => 'August is the ___ month of the year.',
                'beautiful' => 'She is the ___ girl in the story.',
                'big', 'heavy' => 'The blue whale is the ___ animal in the world.',
                'fast' => 'The cheetah is the ___ animal in the world.',
                'tall' => 'The giraffe is the ___ animal in the zoo.',
                'small' => 'The mouse is the ___ animal in the house.',
            };

            return [$sentence, $est, [$est, $er, $adj, ($adj === 'good' ? 'goodest' : 'most '.$adj)], 'הכי: the + est (biggest), או the most + מילה ארוכה'];
        }

        return ["{$a} is ___ than {$b}.", $er, [$er, $adj, $est, $wrong], 'השוואה: than + er (bigger), או more + מילה ארוכה'];
    }

    private function grammarProgressive(): array
    {
        [$base, $ing, $rest] = $this->pick([
            ['play', 'playing', 'football'], ['read', 'reading', 'a book'], ['eat', 'eating', 'an apple'], ['swim', 'swimming', 'in the pool'],
            ['run', 'running', 'in the park'], ['write', 'writing', 'a letter'], ['sleep', 'sleeping', 'in bed'], ['cook', 'cooking', 'dinner'],
        ]);
        [$subject, $be] = $this->pick([['I', 'am'], ['She', 'is'], ['He', 'is'], ['We', 'are'], ['They', 'are']]);

        return ["Look! {$subject} {$be} ___ {$rest}.", $ing, [$ing, $base, $base.'s', $base.'ed'], 'עכשיו: am / is / are + ing'];
    }

    private function grammarQuestionWords(): array
    {
        [$sentence, $answer] = $this->pick([
            ['___ is your name?', 'What'], ['___ do you live?', 'Where'], ['___ is your teacher?', 'Who'], ['___ old are you?', 'How'],
            ['___ is your birthday?', 'When'], ['___ are you sad?', 'Why'], ['___ color is your bag?', 'What'], ['___ is the cat? Under the bed.', 'Where'],
        ]);
        $others = $this->sample(array_diff(['What', 'Where', 'Who', 'When', 'How', 'Why'], [$answer]), 3);

        return [$sentence, $answer, [$answer, ...$others], 'what = מה · where = איפה · who = מי · when = מתי · how = איך · why = למה'];
    }

    private function grammarFuture(): array
    {
        $rest = $this->pick(['go to the beach.', 'visit my grandma.', 'play football.', 'buy a new bike.', 'see a movie.']);
        $subject = $this->pick(['I', 'We', 'She', 'They', 'My dad']);

        return ['Tomorrow '.$this->mid($subject)." ___ {$rest}", 'will', ['will', 'was', 'did', 'is'], 'עתיד: will + פועל'];
    }

    private function grammarDoDoes(): array
    {
        [$subject, $aux] = $this->pick([['you', 'Do'], ['they', 'Do'], ['we', 'Do'], ['she', 'Does'], ['he', 'Does'], ['your dog', 'Does']]);
        $verb = $this->pick(['like apples', 'play tennis', 'live in Tel Aviv', 'have a bike', 'speak English']);

        return ["___ {$subject} {$verb}?", $aux, ['Do', 'Does'], 'שאלה: he / she / it → Does · I / you / we / they → Do'];
    }

    /** A subject in the middle of a sentence: "My dad" → "my dad", but "I" and names stay. */
    private function mid(string $subject): string
    {
        return in_array($subject, ['I', 'Tom', 'Noa'], true) ? $subject : lcfirst($subject);
    }

    // -------------------------------------------------------------- helpers

    /**
     * The question envelope. The right answer and the distractors are shuffled into labels;
     * choices are their indexes.
     *
     * @param  list<string>  $others
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $hint
     */
    private function build(string $skill, string $label, string $speech, ?string $speechEn, string $answer, array $others, array $data, array $hint = ['kind' => 'none']): array
    {
        $labels = $this->random->shuffleArray(array_values(array_unique([$answer, ...array_values($others)])));

        return [
            'type' => 'prompt',
            'skill' => $skill,
            'label' => mb_substr($label, 0, 110),
            'speech' => $speech,
            'speechEn' => $speechEn,
            'answer' => array_search($answer, $labels, true),
            'choices' => array_keys($labels),
            'labels' => $labels,
            'data' => $data,
            'hint' => $hint,
        ];
    }

    /**
     * A random entry plus distractors whose $field differs from it and from each other.
     *
     * @return array{0: array{en: string, he: string, emoji: string, cat: string}, 1: list<array{en: string, he: string, emoji: string, cat: string}>}
     */
    private function entryAndOthers(array $spec, int $n, string $field): array
    {
        $pool = $this->pool($spec);
        $word = $this->pick($pool);

        $others = [];
        $seen = [$word[$field] => true];
        foreach ($this->random->shuffleArray($pool) as $e) {
            if (count($others) >= $n) {
                break;
            }
            if (! isset($seen[$e[$field]])) {
                $seen[$e[$field]] = true;
                $others[] = $e;
            }
        }

        return [$word, $others];
    }

    private function pickEntry(array $spec, ?callable $filter = null): array
    {
        $pool = $this->pool($spec);
        if ($filter) {
            $pool = array_filter($pool, $filter);
        }

        return $this->pick(array_values($pool));
    }

    /**
     * Words of the spec's categories; max_len keeps short words, limit keeps the first N.
     *
     * @return list<array{en: string, he: string, emoji: string, cat: string}>
     */
    private function pool(array $spec): array
    {
        $pool = WordBank::from($spec['cats'] ?? ['farm']);
        if (isset($spec['max_len'])) {
            $pool = array_values(array_filter($pool, fn ($e) => strlen($e['en']) <= $spec['max_len']));
        }
        if (! empty($spec['single'])) {
            // One-word Hebrew meanings only, so they fit into a sentence.
            $pool = array_values(array_filter($pool, fn ($e) => ! str_contains($e['he'], ' ') && ! str_contains($e['en'], ' ')));
        }
        if (isset($spec['limit'])) {
            $pool = array_slice($pool, 0, (int) $spec['limit']);
        }

        return $pool;
    }

    /** @return list<string> */
    private function letters(array $spec): array
    {
        $range = $spec['letters'] ?? 'A-Z';
        [$from, $to] = explode('-', $range);

        return range($from, $to);
    }

    /** @return list<string> */
    private function letterDistractors(string $letter, int $n): array
    {
        $exclude = [$letter, ...(self::SOUND_ALIKE[$letter] ?? [])];

        return $this->sample(array_diff(range('a', 'z'), $exclude, ['q', 'x']), $n);
    }

    /** Real words that differ by one letter (cat → bat, cut, cap), topped up with misspellings. */
    private function similarWords(string $word, int $n): array
    {
        $similar = [];
        foreach (array_keys(WordBank::allWords()) as $w) {
            if ($w !== $word && strlen($w) === strlen($word) && levenshtein($w, $word) === 1) {
                $similar[] = $w;
            }
        }
        $picked = $this->sample($similar, $n);
        if (count($picked) < $n) {
            $picked = [...$picked, ...array_slice(array_diff($this->misspellings($word, $n), $picked), 0, $n - count($picked))];
        }

        return array_values($picked);
    }

    /** @return list<string> misspelled versions of $word that are not real words */
    private function misspellings(string $word, int $n): array
    {
        $real = WordBank::allWords();
        $variants = [];
        $len = strlen($word);

        for ($guard = 0; count($variants) < $n && $guard < 200; $guard++) {
            $w = $word;
            switch ($this->int(0, 4)) {
                case 0: // swap two neighbours (not the first letter)
                    if ($len < 3) {
                        break;
                    }
                    $i = $this->int(1, $len - 2);
                    $w[$i] = $word[$i + 1];
                    $w[$i + 1] = $word[$i];
                    break;
                case 1: // drop a letter
                    $i = $this->int(1, $len - 1);
                    $w = substr($word, 0, $i).substr($word, $i + 1);
                    break;
                case 2: // double a letter
                    $i = $this->int(1, $len - 1);
                    $w = substr($word, 0, $i).$word[$i].substr($word, $i);
                    break;
                case 3: // change a vowel
                    $vowels = [];
                    for ($i = 0; $i < $len; $i++) {
                        if (in_array($word[$i], self::VOWELS, true)) {
                            $vowels[] = $i;
                        }
                    }
                    if ($vowels) {
                        $i = $this->pick($vowels);
                        $w[$i] = $this->pick(array_values(array_diff(self::VOWELS, [$word[$i]])));
                    }
                    break;
                default: // sound-alike letter swap
                    $map = ['c' => 'k', 'k' => 'c', 's' => 'z', 'f' => 'ph', 'ee' => 'ea', 'ea' => 'ee', 'oo' => 'u', 'y' => 'ie', 'ck' => 'k', 'sh' => 'ch'];
                    $from = $this->pick(array_keys($map));
                    $at = strpos($word, $from, 1);
                    if ($at !== false) {
                        $w = substr_replace($word, $map[$from], $at, strlen($from));
                    }
            }

            if ($w !== $word && strlen($w) > 1 && ! isset($real[$w]) && ! in_array($w, $variants, true)) {
                $variants[] = $w;
            }
        }

        return $variants;
    }

    /**
     * @param  array<int|string, string>  $items
     * @return list<string>
     */
    private function sample(array $items, int $n): array
    {
        return array_slice($this->random->shuffleArray(array_values($items)), 0, max(0, $n));
    }

    private function int(int $min, int $max): int
    {
        return $this->random->getInt($min, max($min, $max));
    }

    private function pick(array $items): mixed
    {
        return $items[$this->random->getInt(0, count($items) - 1)];
    }
}
