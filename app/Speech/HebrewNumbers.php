<?php

namespace App\Speech;

/**
 * Spells out numbers as vocalized Hebrew words before text is sent to a speech engine.
 *
 * Engines read bare digits inconsistently (masculine vs. feminine forms, wrong stress).
 * Plain counting and arithmetic in Hebrew use the feminine forms, so that is what we emit;
 * sentences that count a masculine noun (e.g. "כוכבים") should spell the number themselves.
 */
class HebrewNumbers
{
    /** @var array<int, string> */
    private const WORDS = [
        0 => 'אֶפֶס',
        1 => 'אַחַת',
        2 => 'שְׁתַּיִם',
        3 => 'שָׁלוֹשׁ',
        4 => 'אַרְבַּע',
        5 => 'חָמֵשׁ',
        6 => 'שֵׁשׁ',
        7 => 'שֶׁבַע',
        8 => 'שְׁמוֹנֶה',
        9 => 'תֵּשַׁע',
        10 => 'עֶשֶׂר',
        11 => 'אַחַת עֶשְׂרֵה',
        12 => 'שְׁתֵּים עֶשְׂרֵה',
        13 => 'שְׁלוֹשׁ עֶשְׂרֵה',
        14 => 'אַרְבַּע עֶשְׂרֵה',
        15 => 'חֲמֵשׁ עֶשְׂרֵה',
        16 => 'שֵׁשׁ עֶשְׂרֵה',
        17 => 'שְׁבַע עֶשְׂרֵה',
        18 => 'שְׁמוֹנֶה עֶשְׂרֵה',
        19 => 'תְּשַׁע עֶשְׂרֵה',
        20 => 'עֶשְׂרִים',
    ];

    private const TENS = [2 => 'עֶשְׂרִים', 3 => 'שְׁלוֹשִׁים', 4 => 'אַרְבָּעִים', 5 => 'חֲמִשִּׁים', 6 => 'שִׁשִּׁים', 7 => 'שִׁבְעִים', 8 => 'שְׁמוֹנִים', 9 => 'תִּשְׁעִים'];

    public static function word(int $n): ?string
    {
        if (isset(self::WORDS[$n])) {
            return self::WORDS[$n];
        }

        if ($n > 20 && $n < 100) {
            $tens = self::TENS[intdiv($n, 10)];
            $units = $n % 10;

            return $units === 0 ? $tens : $tens.' וְ'.self::WORDS[$units];
        }

        if ($n >= 100 && $n <= 10000) {
            return self::large($n);
        }

        return null;
    }

    private const HUNDREDS = [1 => 'מֵאָה', 2 => 'מָאתַיִם', 3 => 'שְׁלוֹשׁ מֵאוֹת', 4 => 'אַרְבַּע מֵאוֹת', 5 => 'חֲמֵשׁ מֵאוֹת', 6 => 'שֵׁשׁ מֵאוֹת', 7 => 'שְׁבַע מֵאוֹת', 8 => 'שְׁמוֹנֶה מֵאוֹת', 9 => 'תְּשַׁע מֵאוֹת'];

    private const THOUSANDS = [1 => 'אֶלֶף', 2 => 'אַלְפַּיִם', 3 => 'שְׁלוֹשֶׁת אֲלָפִים', 4 => 'אַרְבַּעַת אֲלָפִים', 5 => 'חֲמֵשֶׁת אֲלָפִים', 6 => 'שֵׁשֶׁת אֲלָפִים', 7 => 'שִׁבְעַת אֲלָפִים', 8 => 'שְׁמוֹנַת אֲלָפִים', 9 => 'תִּשְׁעַת אֲלָפִים', 10 => 'עֲשֶׂרֶת אֲלָפִים'];

    /** 100-10,000: "שלוש מאות שבעים ושתיים", "אלף ומאה". */
    private static function large(int $n): string
    {
        $parts = [];
        if ($n >= 1000) {
            $parts[] = self::THOUSANDS[intdiv($n, 1000)];
        }
        $hundreds = intdiv($n % 1000, 100);
        if ($hundreds > 0) {
            $parts[] = self::HUNDREDS[$hundreds];
        }
        $rest = $n % 100;
        if ($rest > 0) {
            $parts[] = self::word($rest);
        }

        // "And" goes before the last part unless it already has one inside (מאה ושבע, אלף ושלוש מאות,
        // מאה ועשרים, תשע מאות ואחת עשרה, but מאה עשרים ושבע).
        $last = count($parts) - 1;
        if ($last > 0 && ($rest === 0 || $rest < 20 || $rest % 10 === 0)) {
            $parts[$last] = 'וְ'.$parts[$last];
        }

        return implode(' ', $parts);
    }

    public const MODES = ['digits', 'words', 'nikud'];

    /**
     * Prepare numbers for the speech engine.
     *   digits  leave numbers as they are
     *   words   Hebrew words without vowel marks (e.g. "שבע")
     *   nikud   Hebrew words with vowel marks (e.g. "שֶׁבַע")
     * Prefixed forms like "ל-10" become "לעשר" in both word modes.
     */
    public static function spell(string $text, string $mode = 'words'): string
    {
        if ($mode === 'digits') {
            return $text;
        }

        return preg_replace_callback(
            '/(?:(?<prefix>[בהוכלמש])-)?(?<n>\d+)/u',
            function (array $m) use ($mode) {
                $word = self::word((int) $m['n']);
                if ($word === null) {
                    return $m[0];
                }
                if ($mode !== 'nikud') {
                    // Plain spelling of 200 and 2000 needs the double yod, or it reads as "מאות" / "אלפים".
                    $word = preg_replace(['/^אלפים/u', '/מאתים/u'], ['אלפיים', 'מאתיים'], self::stripNikud($word));
                }

                return ($m['prefix'] ?? '').$word;
            },
            $text,
        );
    }

    public static function stripNikud(string $text): string
    {
        return preg_replace('/[\x{0591}-\x{05C7}]/u', '', $text);
    }
}
