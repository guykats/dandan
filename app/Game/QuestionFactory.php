<?php

namespace App\Game;

use InvalidArgumentException;
use Random\Randomizer;

/**
 * Builds a single exercise from a spec such as ['kind' => 'add', 'mode' => 'carry'].
 *
 * Every question has the same envelope:
 *   type      'equation' | 'count' | 'compare' | 'sequence' | 'prompt'  (how the screen draws it)
 *   skill     see Curriculum::SKILLS (for stats)
 *   label     short text for the parent screen, e.g. "3 + ? = 10"
 *   speech    Hebrew sentence read aloud
 *   speechEn  optional English words read aloud after the Hebrew sentence (English questions)
 *   answer    the correct choice value
 *   choices   values for the answer buttons (compare uses 0 '<', 1 '=', 2 '>')
 *   labels    optional button texts indexed by choice value (English words, pictures)
 *   data      type-specific drawing data; 'prompt' has text / big / bigDir / emoji / listen,
 *             where big may hold fractions as {3/4} and a blank as ? or ___
 *   hint      visual help: apples | tenframe | compareObjects | step | groups | text | none
 *
 * Math grades 3-4 use × for multiplication and : for division, as in Israeli schools.
 */
class QuestionFactory
{
    public const COMPARE_LESS = 0;

    public const COMPARE_EQUAL = 1;

    public const COMPARE_GREATER = 2;

    private const ITEMS = [
        'apple' => 'תפוחים',
        'star' => 'כוכבים',
        'fish' => 'דגים',
        'balloon' => 'בלונים',
    ];

    public function __construct(private Randomizer $random) {}

    /**
     * @param  array<string, mixed>  $spec
     * @return array<string, mixed>
     */
    public function make(array $spec, int $choiceCount = 4): array
    {
        return match ($spec['kind']) {
            'count' => $this->count($spec, $choiceCount),
            'add' => $this->equation('+', $this->addOperands($spec), $spec, $choiceCount),
            'sub' => $this->equation('-', $this->subOperands($spec), $spec, $choiceCount),
            'missing' => $this->missing($spec, $choiceCount),
            'compare' => $this->compare($spec),
            'sequence' => $this->sequence($spec, $choiceCount),
            'mul' => $this->equation('×', $this->mulOperands($spec), $spec, $choiceCount),
            'div' => $this->equation(':', $this->divOperands($spec), $spec, $choiceCount),
            'place' => $this->place($spec, $choiceCount),
            'round' => $this->rounding($spec, $choiceCount),
            'order' => $this->order($spec, $choiceCount),
            'remainder' => $this->remainder($spec, $choiceCount),
            'fraction' => $this->fraction($spec, $choiceCount),
            'divisible' => $this->divisible($spec, $choiceCount),
            'word' => $this->wordProblem($spec, $choiceCount),
            'decimal' => $this->decimal($spec, $choiceCount),
            'percent' => $this->percent($spec, $choiceCount),
            'theory' => $this->numberTheory($spec, $choiceCount),
            'average' => $this->average($choiceCount),
            'ratio' => $this->ratio($choiceCount),
            'power' => $this->power($choiceCount),
            default => throw new InvalidArgumentException("Unknown kind: {$spec['kind']}"),
        };
    }

    // ---------------------------------------------------------------- count

    /** @param array<string, mixed> $spec */
    private function count(array $spec, int $choiceCount): array
    {
        $n = $this->int($spec['min'] ?? 1, $spec['max'] ?? 10);
        $item = $this->pick(array_keys(self::ITEMS));
        $max = max(10, (int) ($spec['max'] ?? 10));

        return [
            'type' => 'count',
            'skill' => 'count',
            'label' => "{$n} ".self::ITEMS[$item],
            'speech' => 'כמה '.self::ITEMS[$item].' יש?',
            'answer' => $n,
            'choices' => $this->numberChoices($n, [$n + 1, $n - 1, $n + 2, $n - 2], 1, $max, $choiceCount),
            'data' => ['n' => $n, 'item' => $item],
            'hint' => ['kind' => 'none'],
        ];
    }

    // ------------------------------------------------------------ equations

    /**
     * @param  array<string, mixed>  $spec
     * @return array{0: int, 1: int}
     */
    private function addOperands(array $spec): array
    {
        $mode = $spec['mode'] ?? 'basic';

        switch ($mode) {
            case 'basic':
                $sum = $this->int($spec['min'] ?? 2, $spec['max'] ?? 10);
                $a = $this->int(max(1, $sum - 10), min(10, $sum - 1));

                return [$a, $sum - $a];
            case 'ten_plus':
                $n = $this->int(1, 9);

                return $this->random->getInt(0, 1) ? [10, $n] : [$n, 10];
            case 'teen_no_carry':
                $a = $this->int(11, 18);
                $b = $this->int(1, 9 - $a % 10);

                return [$a, $b];
            case 'carry':
                do {
                    $a = $this->int(2, 9);
                    $b = $this->int(2, 9);
                } while ($a + $b <= 10);

                return [$a, $b];
            case 'doubles':
                $n = $this->int(1, 10);

                return [$n, $n];
            case 'to20':
                $sum = $this->int(2, 20);
                $a = $this->int(max(1, $sum - 10), min(10, $sum - 1));

                return $this->random->getInt(0, 1) ? [$a, $sum - $a] : [$sum - $a, $a];
            case 'round_tens':
                // 30 + 40 within 100.
                $a = $this->int(1, 8) * 10;

                return [$a, $this->int(1, 10 - $a / 10) * 10];
            case 'two_one':
                // 34 + 5, sometimes crossing the ten.
                $a = $this->int(11, 89);

                return [$a, $this->int(1, min(9, 100 - $a))];
            case 'two_digit':
                // No carrying: units and tens each stay below 10.
                do {
                    $a = $this->int(11, 88);
                    $b = $this->int(11, 88);
                } while ($a % 10 + $b % 10 > 9 || intdiv($a, 10) + intdiv($b, 10) > 9);

                return [$a, $b];
            case 'two_digit_carry':
                do {
                    $a = $this->int(12, 89);
                    $b = $this->int(12, 89);
                } while ($a % 10 + $b % 10 <= 9 || $a + $b > 100);

                return [$a, $b];
            case 'tens':
                // Whole tens or hundreds: 340 + 50, 300 + 400.
                if ($this->random->getInt(0, 1)) {
                    $a = $this->int(1, 8) * 100;

                    return [$a, $this->int(1, (1000 - $a) / 100 - 1 ?: 1) * 100];
                }
                do {
                    $a = $this->int(11, 89) * 10;
                    $b = $this->int(1, 9) * 10;
                } while ($a + $b > 1000);

                return [$a, $b];
            case 'three_digit':
                do {
                    $a = $this->int(101, 888);
                    $b = $this->int(11, 888);
                } while (! $this->noCarry($a, $b) || $a + $b > 999);

                return [$a, $b];
            case 'three_digit_carry':
                do {
                    $a = $this->int(102, 899);
                    $b = $this->int(12, 899);
                } while ($this->noCarry($a, $b) || $a + $b > 1000);

                return [$a, $b];
            case 'thousands':
                // 3000 + 400, 2500 + 300: round numbers up to 10,000.
                $a = $this->int(1, 8) * 1000 + ($this->random->getInt(0, 1) ? $this->int(1, 9) * 100 : 0);
                $b = $this->random->getInt(0, 1) ? $this->int(1, 9) * 100 : $this->int(1, intdiv(9999 - $a, 1000) ?: 1) * 1000;

                return [$a, min($b, 10000 - $a)];
            case 'four_digit':
                do {
                    $a = $this->int(1000, 7999);
                    $b = $this->int(100, 4999);
                } while ($a + $b > 9999);

                return [$a, $b];
        }

        throw new InvalidArgumentException("Unknown add mode: {$mode}");
    }

    /**
     * @param  array<string, mixed>  $spec
     * @return array{0: int, 1: int}
     */
    private function subOperands(array $spec): array
    {
        $mode = $spec['mode'] ?? 'basic';

        switch ($mode) {
            case 'basic':
                $a = $this->int(2, $spec['max'] ?? 10);

                return [$a, $this->int(1, $a)];
            case 'teen_no_borrow':
                $a = $this->int(11, 19);

                return [$a, $this->int(1, $a % 10)];
            case 'to_ten':
                // Either back to ten (15 - 5) or take the ten away (15 - 10).
                $a = $this->int(11, 19);

                return [$a, $this->random->getInt(0, 1) ? $a - 10 : 10];
            case 'borrow':
                $a = $this->int(11, 18);

                return [$a, $this->int($a % 10 + 1, 9)];
            case 'to20':
                $a = $this->int(2, 20);

                return [$a, $this->int(1, min(10, $a))];
            case 'round_tens':
                $a = $this->int(2, 10) * 10;

                return [$a, $this->int(1, $a / 10 - 1) * 10];
            case 'two_one':
                $a = $this->int(12, 99);

                return [$a, $this->int(1, 9)];
            case 'two_digit':
                do {
                    $a = $this->int(21, 99);
                    $b = $this->int(11, $a - 1);
                } while ($a % 10 < $b % 10);

                return [$a, $b];
            case 'two_digit_borrow':
                do {
                    $a = $this->int(21, 99);
                    $b = $this->int(12, $a - 1);
                } while ($a % 10 >= $b % 10);

                return [$a, $b];
            case 'tens':
                if ($this->random->getInt(0, 1)) {
                    $a = $this->int(3, 10) * 100;

                    return [$a, $this->int(1, $a / 100 - 1) * 100];
                }
                $a = $this->int(11, 99) * 10;

                return [$a, $this->int(1, min(9, intdiv($a, 10) - 1)) * 10];
            case 'three_digit':
                do {
                    $a = $this->int(200, 999);
                    $b = $this->int(11, $a - 100);
                } while (! $this->noBorrow($a, $b));

                return [$a, $b];
            case 'three_digit_borrow':
                do {
                    $a = $this->int(200, 999);
                    $b = $this->int(12, $a - 50);
                } while ($this->noBorrow($a, $b));

                return [$a, $b];
            case 'thousands':
                $a = $this->int(2, 10) * 1000;

                return [$a, $this->random->getInt(0, 1) ? $this->int(1, 9) * 100 : $this->int(1, $a / 1000 - 1) * 1000];
            case 'four_digit':
                $a = $this->int(2000, 9999);

                return [$a, $this->int(100, $a - 500)];
        }

        throw new InvalidArgumentException("Unknown sub mode: {$mode}");
    }

    /**
     * @param  array<string, mixed>  $spec
     * @return array{0: int, 1: int}
     */
    private function mulOperands(array $spec): array
    {
        $mode = $spec['mode'] ?? 'table';

        $pair = match ($mode) {
            // A times table: the table number times 1-10 (2-10 so it isn't trivial).
            'table' => [(int) $this->pick($spec['tables'] ?? [2, 3, 4, 5, 6, 7, 8, 9, 10]), $this->int(2, 10)],
            'tens' => [$this->int(2, 9), $this->int(1, 9) * 10],
            'hundreds' => [$this->int(2, 9), $this->int(1, 9) * 100],
            'two_by_one' => [$this->int(12, 49), $this->int(2, 9)],
            'three_by_one' => [$this->int(101, 499), $this->int(2, 9)],
            'two_by_two' => [$this->int(11, 49), $this->int(11, 29)],
            'round_big' => [$this->int(2, 9) * 10, $this->int(2, 9) * 100],
            default => throw new InvalidArgumentException("Unknown mul mode: {$mode}"),
        };

        if ($mode === 'three_by_one' && $pair[0] * $pair[1] > 9999) {
            $pair[0] = intdiv(9999, $pair[1]);
        }

        return $this->random->getInt(0, 1) ? $pair : [$pair[1], $pair[0]];
    }

    /**
     * @param  array<string, mixed>  $spec
     * @return array{0: int, 1: int}
     */
    private function divOperands(array $spec): array
    {
        $mode = $spec['mode'] ?? 'table';

        [$divisor, $quotient] = match ($mode) {
            'table' => [(int) $this->pick($spec['tables'] ?? [2, 3, 4, 5, 6, 7, 8, 9, 10]), $this->int(2, 10)],
            'tens' => [$this->int(2, 9), $this->int(1, 9) * 10],
            'two_by_one' => [$d = $this->int(2, 6), $this->int(11, intdiv(99, $d))],
            'three_by_one' => [$d = $this->int(2, 9), $this->int(21, intdiv(999, $d))],
            'long' => [$d = $this->int(3, 9), $this->int(112, intdiv(9999, $d))],
            'by_two_digit' => [$this->int(11, 25), $this->int(3, 30)],
            default => throw new InvalidArgumentException("Unknown div mode: {$mode}"),
        };

        return [$divisor * $quotient, $divisor];
    }

    private function noCarry(int $a, int $b): bool
    {
        for (; $a > 0 || $b > 0; $a = intdiv($a, 10), $b = intdiv($b, 10)) {
            if ($a % 10 + $b % 10 > 9) {
                return false;
            }
        }

        return true;
    }

    private function noBorrow(int $a, int $b): bool
    {
        for (; $b > 0; $a = intdiv($a, 10), $b = intdiv($b, 10)) {
            if ($a % 10 < $b % 10) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  array{0: int, 1: int}  $operands
     * @param  array<string, mixed>  $spec
     */
    private function equation(string $op, array $operands, array $spec, int $choiceCount, string $blank = 'result'): array
    {
        [$a, $b] = $operands;
        $result = match ($op) {
            '+' => $a + $b,
            '-' => $a - $b,
            '×' => $a * $b,
            ':' => intdiv($a, $b),
        };
        $values = ['a' => $a, 'b' => $b, 'result' => $result];
        $answer = $values[$blank];
        $word = self::OP_WORDS[$op];

        $speech = match ($blank) {
            'result' => "כמה זה {$a} {$word} {$b}?",
            'b' => "{$a} {$word} כמה זה {$result}?",
            'a' => "כמה {$word} {$b} זה {$result}?",
        };

        $shown = fn (string $k) => $k === $blank ? '?' : (string) $values[$k];
        $label = "{$shown('a')} {$op} {$shown('b')} = {$shown('result')}";

        $small = max($a, $b, $result) <= 20 && in_array($op, ['+', '-'], true);

        if ($small) {
            $wrongOp = match ($blank) {
                'result' => $op === '+' ? abs($a - $b) : $a + $b,
                'b' => $op === '+' ? $result + $a : $a + $result,
                'a' => $op === '+' ? $result + $b : abs($result - $b),
            };
            // A wrong-operation result of 0 (e.g. 7 - 7 for 7 + 7) is too obviously wrong to be a useful distractor.
            $candidates = array_values(array_filter([$answer + 1, $answer - 1, $wrongOp, $answer + 2, $answer - 2], fn ($n) => $n !== 0 || $answer <= 3));
            $choices = $this->numberChoices($answer, $candidates, 0, 20, $choiceCount);
        } else {
            $choices = $this->numberChoices($answer, $this->bigDistractors($op, $a, $b, $answer, $blank), max(0, $answer > 30 ? 1 : 0), max(20, $answer * 2), $choiceCount);
        }

        return [
            'type' => 'equation',
            'skill' => $blank === 'result' ? self::OP_SKILLS[$op] : 'missing',
            'label' => $label,
            'speech' => $speech,
            'answer' => $answer,
            'choices' => $choices,
            'data' => ['a' => $a, 'op' => $op, 'b' => $b, 'result' => $result, 'blank' => $blank],
            'hint' => $this->equationHint($op, $a, $b, $result, $blank),
        ];
    }

    private const OP_WORDS = ['+' => 'ועוד', '-' => 'פחות', '×' => 'כפול', ':' => 'חלקי'];

    private const OP_SKILLS = ['+' => 'add', '-' => 'sub', '×' => 'mul', ':' => 'div'];

    /**
     * Typical mistakes for larger numbers: off by one, by ten or by a hundred, a forgotten carry,
     * a neighbouring times-table fact.
     *
     * @return list<int>
     */
    private function bigDistractors(string $op, int $a, int $b, int $answer, string $blank): array
    {
        if (in_array($op, ['×', ':'], true) && $blank === 'result' && $op === '×') {
            $base = [$answer + $a, $answer - $a, $answer + $b, $answer - $b];
            if ($answer >= 100) {
                $base = [...$base, $answer + 10, $answer - 10, $answer + 100];
            }

            return [...$base, $a + $b, $answer + 1];
        }

        if ($answer <= 20) {
            return [$answer + 1, $answer - 1, $answer + 2, $answer - 2];
        }

        $candidates = [$answer + 10, $answer - 10, $answer + 1, $answer - 1];
        if ($answer >= 100) {
            $candidates = [$answer + 100, $answer - 100, ...$candidates];
        }
        if ($answer >= 1000) {
            $candidates = [$answer + 1000, $answer - 1000, ...$candidates];
        }

        return $candidates;
    }

    private function equationHint(string $op, int $a, int $b, int $result, string $blank): array
    {
        if ($op === '×') {
            return $a <= 10 && $b <= 10 ? ['kind' => 'groups', 'rows' => $a, 'cols' => $b] : ['kind' => 'none'];
        }

        if ($op === ':') {
            // Dots in rows of the divisor: the number of rows is the answer.
            return $b <= 10 && $result <= 10 && $blank === 'result' ? ['kind' => 'groups', 'rows' => $result, 'cols' => $b] : ['kind' => 'none'];
        }

        if ($result > 20 || $a > 20) {
            return ['kind' => 'text', 'text' => 'מתחילים מהיחידות, אחר כך העשרות והמאות'];
        }

        if ($blank === 'result' && $a <= 10 && $b <= 10 && ($op === '-' || $result <= 20)) {
            return ['kind' => 'apples', 'a' => $a, 'b' => $b, 'op' => $op];
        }

        if ($op === '+' && $result <= 10) {
            // Ten-frame: the known addend is filled, the rest up to the total are empty slots.
            $known = $blank === 'a' ? $b : $a;

            return ['kind' => 'tenframe', 'filled' => $known, 'total' => $result];
        }

        return ['kind' => 'none'];
    }

    // -------------------------------------------------------------- missing

    /** @param array<string, mixed> $spec */
    private function missing(array $spec, int $choiceCount): array
    {
        $mode = $spec['mode'] ?? 'addend';

        switch ($mode) {
            case 'complement10':
                $n = $this->int(1, 9);

                return $this->random->getInt(0, 1)
                    ? $this->equation('+', [$n, 10 - $n], $spec, $choiceCount, 'b')
                    : $this->equation('+', [10 - $n, $n], $spec, $choiceCount, 'a');
            case 'addend':
                $c = $this->int(3, $spec['max'] ?? 10);
                $a = $this->int(1, $c - 1);

                return $this->equation('+', [$a, $c - $a], $spec, $choiceCount, $this->pick(['a', 'b']));
            case 'any':
                $max = (int) ($spec['max'] ?? 20);
                if ($this->random->getInt(0, 1)) {
                    $c = $this->int(3, $max);
                    $a = $this->int(1, min(10, $c - 1));

                    return $this->equation('+', [$a, $c - $a], $spec, $choiceCount, $this->pick(['a', 'b']));
                }
                $a = $this->int(3, $max);

                return $this->equation('-', [$a, $this->int(1, min(10, $a - 1))], $spec, $choiceCount, $this->pick(['a', 'b']));
            case 'factor':
                // 3 × ? = 24
                $pair = [(int) $this->pick($spec['tables'] ?? [2, 3, 4, 5, 6, 7, 8, 9, 10]), $this->int(2, 10)];

                return $this->equation('×', $this->random->getInt(0, 1) ? $pair : [$pair[1], $pair[0]], $spec, $choiceCount, $this->pick(['a', 'b']));
            case 'big':
                // ? + 250 = 600 with whole tens, up to $max.
                $max = (int) ($spec['max'] ?? 1000);
                $step = $max > 1000 ? 100 : ($max > 100 ? 10 : 1);
                $c = $this->int(10, intdiv($max, $step)) * $step;
                $a = $this->int(1, intdiv($c, $step) - 1) * $step;
                $op = $this->pick(['+', '-']);

                return $op === '+'
                    ? $this->equation('+', [$a, $c - $a], $spec, $choiceCount, $this->pick(['a', 'b']))
                    : $this->equation('-', [$c, $a], $spec, $choiceCount, $this->pick(['a', 'b']));
        }

        throw new InvalidArgumentException("Unknown missing mode: {$mode}");
    }

    // -------------------------------------------------------------- compare

    /** @param array<string, mixed> $spec */
    private function compare(array $spec): array
    {
        $mode = $spec['mode'] ?? 'numbers';
        $max = (int) ($spec['max'] ?? 10);

        if (str_starts_with($mode, 'fraction')) {
            return $this->compareFractions($mode);
        }

        if ($mode === 'mul_expression') {
            return $this->compareMul();
        }

        if ($mode === 'decimal') {
            return $this->compareDecimals();
        }

        $left = $this->int(1, $max);
        // About one in four comparisons is "equal", so '=' is a real option.
        $right = $this->random->getInt(1, 4) === 1 ? $left : $this->otherThan($left, 1, $max);
        if ($mode === 'expression' && $right !== $left) {
            // Keep the number close to the expression's value so it has to be worked out.
            do {
                $right = max(1, min($max, $left + $this->int(-3, 3)));
            } while ($right === $left);
        }
        if ($mode === 'numbers' && $max > 100 && $right !== $left) {
            // Big numbers: same number of digits and close, so place value decides.
            $left = $this->int(intdiv($max, 10), $max - 1);
            $right = $this->closeNumber($left);
        }

        $leftSide = ['value' => $left, 'expr' => null];
        $rightSide = ['value' => $right, 'expr' => null];
        $speechLeft = (string) $left;

        if ($mode === 'expression') {
            $leftSide['expr'] = $this->expressionFor($left);
            $speechLeft = str_replace(['+', '-'], ['ועוד', 'פחות'], $leftSide['expr']);
        }

        $leftLabel = $leftSide['expr'] ?? (string) $left;

        return [
            'type' => 'compare',
            'skill' => 'compare',
            'label' => "{$leftLabel} ? {$right}",
            'speech' => $mode === 'objects'
                ? 'באיזה צד יש יותר? בחר את הסימן הנכון'
                : "איזה סימן מתאים בין {$speechLeft} לבין {$right}?",
            'answer' => $this->compareAnswer($left <=> $right),
            'choices' => [self::COMPARE_LESS, self::COMPARE_EQUAL, self::COMPARE_GREATER],
            'data' => ['left' => $leftSide, 'right' => $rightSide, 'objects' => $mode === 'objects'],
            'hint' => $max <= 10 && $mode !== 'objects'
                ? ['kind' => 'compareObjects', 'left' => $left, 'right' => $right]
                : ['kind' => 'none'],
        ];
    }

    private function compareAnswer(int $spaceship): int
    {
        return match ($spaceship) {
            -1 => self::COMPARE_LESS,
            0 => self::COMPARE_EQUAL,
            1 => self::COMPARE_GREATER,
        };
    }

    /** A different number with the same digit count that differs in one or two places. */
    private function closeNumber(int $n): int
    {
        $digits = strlen((string) $n);
        do {
            $place = 10 ** $this->int(0, $digits - 1);
            $m = $n + $this->pick([-1, 1]) * $this->int(1, 9) * $place;
        } while ($m === $n || strlen((string) $m) !== $digits || $m < 1);

        return $m;
    }

    /** 6 × 7 ? 40 */
    private function compareMul(): array
    {
        $a = $this->int(2, 10);
        $b = $this->int(2, 10);
        $left = $a * $b;
        $right = $this->random->getInt(1, 4) === 1 ? $left : max(1, $left + $this->pick([-1, 1]) * $this->int(1, 5));
        $expr = "{$a} × {$b}";

        return [
            'type' => 'compare',
            'skill' => 'compare',
            'label' => "{$expr} ? {$right}",
            'speech' => "איזה סימן מתאים בין {$a} כפול {$b} לבין {$right}?",
            'answer' => $this->compareAnswer($left <=> $right),
            'choices' => [self::COMPARE_LESS, self::COMPARE_EQUAL, self::COMPARE_GREATER],
            'data' => ['left' => ['value' => $left, 'expr' => $expr], 'right' => ['value' => $right, 'expr' => null], 'objects' => false],
            'hint' => ['kind' => 'none'],
        ];
    }

    /**
     * fraction_unit: 1/3 ? 1/5; fraction_same_den: 3/8 ? 5/8; fraction_same_num: 2/3 ? 2/5.
     */
    private function compareFractions(string $mode): array
    {
        $dens = [2, 3, 4, 5, 6, 8, 10];
        do {
            [$n1, $d1, $n2, $d2] = match ($mode) {
                'fraction_unit' => [1, $this->pick($dens), 1, $this->pick($dens)],
                'fraction_same_den' => [$this->int(1, 9), $d = $this->pick([5, 6, 7, 8, 9, 10]), $this->int(1, 9), $d],
                'fraction_same_num' => [$n = $this->int(2, 4), $this->pick([5, 6, 7, 8, 9, 10]), $n, $this->pick([5, 6, 7, 8, 9, 10])],
                default => throw new InvalidArgumentException("Unknown compare mode: {$mode}"),
            };
            // About one in five is equal; otherwise the two fractions differ.
            $equal = $n1 === $n2 && $d1 === $d2;
        } while ($n1 >= $d1 || $n2 >= $d2 || ($equal && $this->random->getInt(1, 5) > 1));

        $answer = $this->compareAnswer(($n1 * $d2) <=> ($n2 * $d1));

        return [
            'type' => 'compare',
            'skill' => 'fraction',
            'label' => "{$n1}/{$d1} ? {$n2}/{$d2}",
            'speech' => 'איזה סימן מתאים בין '.$this->fractionWords($n1, $d1).' לבין '.$this->fractionWords($n2, $d2).'?',
            'answer' => $answer,
            'choices' => [self::COMPARE_LESS, self::COMPARE_EQUAL, self::COMPARE_GREATER],
            'data' => [
                'left' => ['value' => $n1 * $d2, 'expr' => "{{$n1}/{$d1}}"],
                'right' => ['value' => $n2 * $d1, 'expr' => "{{$n2}/{$d2}}"],
                'objects' => false,
            ],
            'hint' => ['kind' => 'text', 'text' => $mode === 'fraction_same_den'
                ? 'כשהמכנה שווה, משווים את המונים'
                : 'כשמחלקים ליותר חלקים, כל חלק קטן יותר'],
        ];
    }

    /** An addition or subtraction (operands up to 10) whose value is $value. */
    private function expressionFor(int $value): string
    {
        if ($value >= 2 && $this->random->getInt(0, 1)) {
            $a = $this->int(max(1, $value - 10), min(10, $value - 1));

            return "{$a} + ".($value - $a);
        }

        $b = $this->int(1, min(10, 20 - $value));

        return ($value + $b)." - {$b}";
    }

    // ------------------------------------------------------------- sequence

    /** @param array<string, mixed> $spec */
    private function sequence(array $spec, int $choiceCount): array
    {
        $steps = $spec['steps'] ?? [1];
        $max = (int) ($spec['max'] ?? 20);
        $length = 5;

        $step = (int) $this->pick($steps);
        $span = abs($step) * ($length - 1);
        $start = $step > 0 ? $this->int(0, $max - $span) : $this->int($span, $max);

        $items = [];
        for ($i = 0; $i < $length; $i++) {
            $items[] = $start + $i * $step;
        }

        $blankIndex = $this->int(1, $length - 1);
        $answer = $items[$blankIndex];
        $shown = $items;
        $shown[$blankIndex] = null;

        $spoken = implode(', ', array_map(fn ($n) => $n === null ? 'משהו' : (string) $n, $shown));
        $label = implode(', ', array_map(fn ($n) => $n === null ? '?' : (string) $n, $shown));

        return [
            'type' => 'sequence',
            'skill' => 'sequence',
            'label' => $label,
            'speech' => "איזה מספר חסר? {$spoken}",
            'answer' => $answer,
            'choices' => abs($step) <= 5
                ? $this->numberChoices($answer, [$answer + 1, $answer - 1, $answer + $step * 2, $answer - $step * 2, $answer + 2], 0, max($max, 20), $choiceCount)
                : $this->numberChoices($answer, [$answer + $step, $answer - $step, $answer + intdiv($step, 10), $answer + $step * 2, $answer - intdiv($step, 10)], 0, max($max, 20) + abs($step) * 2, $choiceCount),
            'data' => ['items' => $shown],
            'hint' => ['kind' => 'step', 'step' => $step],
        ];
    }

    // ------------------------------------------------------- grades 3 and 4

    private const PLACES = ['יחידות', 'עשרות', 'מאות', 'אלפים', 'עשרות האלפים', 'מאות האלפים'];

    /**
     * digit: which digit is in the hundreds place; value: what is the 3 in 4,372 worth;
     * compose: 4000 + 300 + 70 + 2.
     *
     * @param  array<string, mixed>  $spec
     */
    private function place(array $spec, int $choiceCount): array
    {
        $mode = $spec['mode'] ?? 'digit';
        $digits = (int) ($spec['digits'] ?? 3);

        // Distinct digits, no zeros, so every question has exactly one right answer.
        do {
            $n = $this->int(10 ** ($digits - 1), 10 ** $digits - 1);
            $chars = str_split((string) $n);
        } while (count(array_unique($chars)) !== $digits || in_array('0', $chars, true));

        $shown = $this->formatNumber($n);

        if ($mode === 'digit') {
            $pos = $this->int(0, $digits - 1);
            $answer = intdiv($n, 10 ** $pos) % 10;
            $place = self::PLACES[$pos];

            return $this->prompt('place', "ספרת ה{$place} ב-{$n}", "מה ספרת ה{$place} במספר {$n}?", $answer,
                $this->numberChoices($answer, array_map('intval', $chars), 1, 9, $choiceCount),
                ['text' => "מה ספרת ה{$place}?", 'big' => $shown], ['kind' => 'text', 'text' => 'מימין לשמאל: יחידות, עשרות, מאות, אלפים']);
        }

        if ($mode === 'value') {
            $pos = $this->int(1, $digits - 1);
            $digit = intdiv($n, 10 ** $pos) % 10;
            $answer = $digit * 10 ** $pos;
            $candidates = array_map(fn ($p) => $digit * 10 ** $p, range(0, $digits));

            return $this->prompt('place', "ערך הספרה {$digit} ב-{$n}", "מה הערך של הספרה {$digit} במספר {$n}?", $answer,
                $this->numberChoices($answer, $candidates, 1, 10 ** ($digits + 1), $choiceCount),
                ['text' => "מה הערך של הספרה {$digit}?", 'big' => $shown], ['kind' => 'text', 'text' => 'מימין לשמאל: יחידות, עשרות, מאות, אלפים']);
        }

        // compose
        $parts = [];
        foreach (array_reverse(range(0, $digits - 1)) as $pos) {
            $parts[] = (intdiv($n, 10 ** $pos) % 10) * 10 ** $pos;
        }
        $shuffled = $this->random->shuffleArray($chars);
        $candidates = [(int) implode('', $shuffled), (int) strrev((string) $n), $n + 10, $n - 10, $n + 100];

        return $this->prompt('place', implode(' + ', $parts), 'כמה זה '.implode(' ועוד ', $parts).'?', $n,
            $this->numberChoices($n, $candidates, 10 ** ($digits - 1), 10 ** $digits - 1, $choiceCount),
            ['big' => implode(' + ', array_map(fn ($p) => $this->formatNumber($p), $parts)).' = ?']);
    }

    /** @param array<string, mixed> $spec */
    private function rounding(array $spec, int $choiceCount): array
    {
        $to = $spec['to'] ?? 10;
        $max = (int) ($spec['max'] ?? 1000);
        do {
            $n = $this->int($to * 10 + 1, $max - 1);
        } while ($n % $to === 0);

        $down = intdiv($n, $to) * $to;
        $answer = $n - $down >= $to / 2 ? $down + $to : $down;
        $other = $answer === $down ? $down + $to : $down;
        $placeName = match ($to) {
            10 => 'לעשרות',
            100 => 'למאות',
            default => 'לאלפים',
        };
        $coarser = $to * 10;
        $coarse = (int) (round($n / $coarser) * $coarser);

        $nearest = $to === 1000 ? 'הקרובים' : 'הקרובות';

        return $this->prompt('round', "{$n} ← {$placeName}", "עגל את המספר {$n} {$placeName} {$nearest}", $answer,
            $this->numberChoices($answer, [$other, $coarse, $n, $answer + $to, $answer - $to, $down - $to], 0, $max + $coarser, $choiceCount),
            ['text' => "עגל {$placeName} {$nearest}", 'big' => $this->formatNumber($n)],
            ['kind' => 'text', 'text' => 'מסתכלים על הספרה שמימין: 5 ומעלה מעגלים למעלה']);
    }

    /** Order of operations: 2 + 3 × 4, with parentheses in "parens" mode. */
    private function order(array $spec, int $choiceCount): array
    {
        $mode = $spec['mode'] ?? 'basic';
        $a = $this->int(2, 9);
        $b = $this->int(2, 9);
        $c = $this->int(2, 9);

        $form = $mode === 'parens'
            ? $this->pick(['(a+b)×c', 'a×(b+c)', '(a-b)×c', 'c×(a-b)'])
            : $this->pick(['a+b×c', 'a×b+c', 'a×b-c', 'P-b×c', 'a+P:c']);

        if (str_contains($form, 'a-b') && $a <= $b) {
            [$a, $b] = [$b + 1, $a];
        }
        if ($form === 'a×b-c') {
            $c = $this->int(1, min(9, $a * $b - 1));
        }
        $p = $b * $c + $this->int(1, 20); // big enough to subtract b × c from
        $q = $c * $this->int(2, 9);       // divisible by c

        [$expr, $answer, $leftToRight, $spoken] = match ($form) {
            'a+b×c' => ["{$a} + {$b} × {$c}", $a + $b * $c, ($a + $b) * $c, "{$a} ועוד {$b} כפול {$c}"],
            'a×b+c' => ["{$a} × {$b} + {$c}", $a * $b + $c, $a * ($b + $c), "{$a} כפול {$b} ועוד {$c}"],
            'a×b-c' => ["{$a} × {$b} - {$c}", $a * $b - $c, $a * ($b - $c), "{$a} כפול {$b} פחות {$c}"],
            'P-b×c' => ["{$p} - {$b} × {$c}", $p - $b * $c, ($p - $b) * $c, "{$p} פחות {$b} כפול {$c}"],
            'a+P:c' => ["{$a} + {$q} : {$c}", $a + intdiv($q, $c), intdiv($a + $q, $c), "{$a} ועוד {$q} חלקי {$c}"],
            '(a+b)×c' => ["({$a} + {$b}) × {$c}", ($a + $b) * $c, $a + $b * $c, "בסוגריים {$a} ועוד {$b}, ואז כפול {$c}"],
            'a×(b+c)' => ["{$a} × ({$b} + {$c})", $a * ($b + $c), $a * $b + $c, "{$a} כפול, בסוגריים, {$b} ועוד {$c}"],
            '(a-b)×c' => ["({$a} - {$b}) × {$c}", ($a - $b) * $c, $a - $b * $c, "בסוגריים {$a} פחות {$b}, ואז כפול {$c}"],
            'c×(a-b)' => ["{$c} × ({$a} - {$b})", $c * ($a - $b), $c * $a - $b, "{$c} כפול, בסוגריים, {$a} פחות {$b}"],
        };

        return $this->prompt('order', "{$expr} = ?", "כמה זה {$spoken}?", $answer,
            $this->numberChoices($answer, [$leftToRight, $answer + 1, $answer - 1, $answer + $c, $answer + 10], 0, max(30, $answer * 2), $choiceCount),
            ['big' => str_replace('-', '−', $expr).' = ?'],
            ['kind' => 'text', 'text' => $mode === 'parens' ? 'קודם מה שבסוגריים' : 'קודם כפל וחילוק, אחר כך חיבור וחיסור']);
    }

    /** 17 : 5 = 3 with a remainder of 2. */
    private function remainder(array $spec, int $choiceCount): array
    {
        $ask = $spec['ask'] ?? $this->pick(['remainder', 'quotient']);
        $divisor = $this->int(3, 9);
        $quotient = $this->int(2, (int) ($spec['max_quotient'] ?? 9));
        $rest = $this->int(1, $divisor - 1);
        $n = $divisor * $quotient + $rest;

        if ($ask === 'remainder') {
            return $this->prompt('div', "{$n} : {$divisor} — שארית", "מה השארית כשמחלקים {$n} ב-{$divisor}?", $rest,
                $this->numberChoices($rest, [$rest + 1, $rest - 1, $quotient, $divisor - $rest], 0, $divisor + 2, $choiceCount),
                ['text' => 'מה השארית?', 'big' => "{$n} : {$divisor}"],
                ['kind' => 'text', 'text' => "{$divisor} × {$quotient} = ".($divisor * $quotient)]);
        }

        return $this->prompt('div', "{$n} : {$divisor} — כמה שלמים", "{$n} חלקי {$divisor}: כמה יוצא, בלי השארית?", $quotient,
            $this->numberChoices($quotient, [$quotient + 1, $quotient - 1, $rest, $quotient + 2], 0, 20, $choiceCount),
            ['text' => 'כמה יוצא (בלי השארית)?', 'big' => "{$n} : {$divisor}"],
            ['kind' => 'text', 'text' => 'מחפשים בלוח הכפל של '.$divisor.' את המספר הקרוב מלמטה']);
    }

    /**
     * of_unit: 1/4 of 12; of: 3/4 of 20; equivalent: 1/2 = ?/8; add_same: 2/7 + 3/7 = ?/7.
     *
     * @param  array<string, mixed>  $spec
     */
    private function fraction(array $spec, int $choiceCount): array
    {
        $mode = $spec['mode'] ?? 'of_unit';

        switch ($mode) {
            case 'of_unit':
            case 'of':
                $d = (int) $this->pick($spec['dens'] ?? [2, 3, 4, 5, 10]);
                $num = $mode === 'of' && $d > 2 ? $this->int(2, $d - 1) : 1;
                $whole = $d * $this->int(2, 10);
                $part = intdiv($whole, $d);
                $answer = $part * $num;
                $words = $this->fractionWords($num, $d);

                return $this->prompt('fraction', "{$num}/{$d} מ-{$whole}", "כמה זה {$words} מ-{$whole}?", $answer,
                    $this->numberChoices($answer, [$part, $whole - $answer, $answer + $num, $answer - $num, $whole], 1, $whole + 10, $choiceCount),
                    ['text' => 'כמה זה?', 'big' => "{{$num}/{$d}} מ־{$whole}", 'bigDir' => 'rtl'],
                    ['kind' => 'text', 'text' => "מחלקים את {$whole} ל-{$d} חלקים שווים".($num > 1 ? " ולוקחים {$num} חלקים" : '')]);

            case 'equivalent':
                $d = (int) $this->pick([2, 3, 4, 5]);
                $n = $this->int(1, $d - 1);
                $k = $this->int(2, 5);
                $askNum = $this->random->getInt(0, 1) === 1;
                $answer = $askNum ? $n * $k : $d * $k;
                $big = $askNum ? "{{$n}/{$d}} = {?/".($d * $k).'}' : "{{$n}/{$d}} = {".($n * $k).'/?}';
                $label = $askNum ? "{$n}/{$d} = ?/".($d * $k) : "{$n}/{$d} = ".($n * $k).'/?';

                return $this->prompt('fraction', $label, 'איזה מספר חסר בשבר השווה?', $answer,
                    $this->numberChoices($answer, [$answer + 1, $answer - 1, $askNum ? $n + $k : $d + $k, $answer * 2], 1, 30, $choiceCount),
                    ['big' => $big],
                    ['kind' => 'text', 'text' => "כופלים את המונה ואת המכנה באותו מספר ({$k})"]);

            case 'add_same':
            case 'sub_same':
                $d = $this->int(5, 12);
                $x = $this->int(1, $d - 2);
                $y = $this->int(1, $d - 1 - $x);
                $add = $mode === 'add_same';
                [$x, $y] = $add ? [$x, $y] : [$x + $y, $y];
                $answer = $add ? $x + $y : $x - $y;
                $sign = $add ? '+' : '−';

                return $this->prompt('fraction', "{$x}/{$d} ".($add ? '+' : '-')." {$y}/{$d}", $add ? 'כמה זה? מחברים את השברים' : 'כמה זה? מחסירים את השברים', $answer,
                    $this->numberChoices($answer, [$answer + 1, $answer - 1, $add ? $answer + $d : $x + $y, $add ? abs($x - $y) : $x + $y], 0, $d * 2, $choiceCount),
                    ['big' => "{{$x}/{$d}} {$sign} {{$y}/{$d}} = {?/{$d}}"],
                    ['kind' => 'text', 'text' => 'המכנה נשאר אותו דבר, '.($add ? 'מחברים' : 'מחסירים').' רק את המונים']);

            case 'add_diff':
                // 1/2 + 1/4 = ?/4: one denominator is a multiple of the other.
                $d1 = (int) $this->pick([2, 3, 4, 5]);
                $k = $this->int(2, 3);
                $d2 = $d1 * $k;
                do {
                    $n1 = $this->int(1, $d1 - 1);
                    $n2 = $this->int(1, $d2 - 1);
                } while ($n1 * $k + $n2 > $d2);
                $answer = $n1 * $k + $n2;

                return $this->prompt('fraction', "{$n1}/{$d1} + {$n2}/{$d2}", 'כמה זה? מחברים שברים עם מכנים שונים', $answer,
                    $this->numberChoices($answer, [$n1 + $n2, $answer + 1, $answer - 1, $answer + $k], 1, $d2 * 2, $choiceCount),
                    ['big' => "{{$n1}/{$d1}} + {{$n2}/{$d2}} = {?/{$d2}}"],
                    ['kind' => 'text', 'text' => "קודם מרחיבים: {$n1}/{$d1} = ".($n1 * $k)."/{$d2}"]);

            case 'simplify':
                // 6/8 = 3/? (or ?/4)
                $d = (int) $this->pick([3, 4, 5, 6, 7, 8, 9, 10]);
                $n = $this->int(1, $d - 1);
                while ($this->gcd($n, $d) > 1) {
                    $n = $this->int(1, $d - 1);
                }
                $k = $this->int(2, 5);
                $askNum = $this->random->getInt(0, 1) === 1;
                $answer = $askNum ? $n : $d;
                $big = '{'.($n * $k).'/'.($d * $k).'} = '.($askNum ? "{?/{$d}}" : "{{$n}/?}");

                return $this->prompt('fraction', ($n * $k).'/'.($d * $k).' = '.($askNum ? "?/{$d}" : "{$n}/?"), 'צמצם את השבר. איזה מספר חסר?', $answer,
                    $this->numberChoices($answer, [$answer + 1, $answer - 1, $answer * 2, $answer + $k], 1, 20, $choiceCount),
                    ['big' => $big],
                    ['kind' => 'text', 'text' => "מחלקים את המונה ואת המכנה ב-{$k}"]);

            case 'mixed':
                // 11/4 = 2 and ?/4
                $d = $this->int(3, 9);
                $whole = $this->int(1, 4);
                $rest = $this->int(1, $d - 1);
                $top = $whole * $d + $rest;

                return $this->prompt('fraction', "{$top}/{$d} = {$whole} ?/{$d}", 'הפוך לשבר מעורב. איזה מספר חסר?', $rest,
                    $this->numberChoices($rest, [$rest + 1, $rest - 1, $whole, $d - $rest], 0, $d + 2, $choiceCount),
                    ['big' => "{{$top}/{$d}} = {$whole}{?/{$d}}"],
                    ['kind' => 'text', 'text' => "כמה פעמים {$d} נכנס ב-{$top}, ומה נשאר?"]);

            case 'multiply':
                // 2/3 × 6 = ?, or 2/3 × 3/4 = ?/12
                if ($this->random->getInt(0, 1)) {
                    $d = $this->int(2, 9);
                    $n = $this->int(1, $d - 1);
                    $m = $d * $this->int(1, 6);
                    $answer = intdiv($n * $m, $d);

                    return $this->prompt('fraction', "{$n}/{$d} × {$m}", 'כמה זה? כפל שבר במספר', $answer,
                        $this->numberChoices($answer, [$n * $m, intdiv($m, $d), $answer + $n, $answer - $n], 0, max(20, $n * $m + 5), $choiceCount),
                        ['big' => "{{$n}/{$d}} × {$m} = ?"],
                        ['kind' => 'text', 'text' => "מחלקים את {$m} ב-{$d} וכופלים ב-{$n}"]);
                }
                $d1 = $this->int(2, 5);
                $d2 = $this->int(2, 5);
                $n1 = $this->int(1, $d1 - 1);
                $n2 = $this->int(1, $d2 - 1);
                $answer = $n1 * $n2;

                return $this->prompt('fraction', "{$n1}/{$d1} × {$n2}/{$d2}", 'כמה זה? כופלים מונה במונה ומכנה במכנה', $answer,
                    $this->numberChoices($answer, [$n1 + $n2, $answer + 1, $answer + $n1, $answer * 2], 1, 25, $choiceCount),
                    ['big' => "{{$n1}/{$d1}} × {{$n2}/{$d2}} = {?/".($d1 * $d2).'}'],
                    ['kind' => 'text', 'text' => 'מונה כפול מונה, מכנה כפול מכנה']);
        }

        throw new InvalidArgumentException("Unknown fraction mode: {$mode}");
    }

    /** Which number divides by 3 with no remainder? */
    private function divisible(array $spec, int $choiceCount): array
    {
        $by = (int) $this->pick($spec['by'] ?? [2, 3, 5, 9, 10]);
        $answer = $by * $this->int(intdiv(100, $by) + 1, intdiv(999, $by));

        $choices = [$answer];
        while (count($choices) < $choiceCount) {
            $n = $this->int(101, 999);
            if ($n % $by !== 0 && ! in_array($n, $choices, true)) {
                $choices[] = $n;
            }
        }

        $rules = [
            2 => 'מספר זוגי מתחלק ב-2: ספרת היחידות זוגית',
            3 => 'מתחלק ב-3 אם סכום הספרות מתחלק ב-3',
            5 => 'מתחלק ב-5 אם ספרת היחידות היא 0 או 5',
            9 => 'מתחלק ב-9 אם סכום הספרות מתחלק ב-9',
            10 => 'מתחלק ב-10 אם ספרת היחידות היא 0',
            4 => 'מתחלק ב-4 אם המספר שבנוי משתי הספרות האחרונות מתחלק ב-4',
            6 => 'מתחלק ב-6 אם הוא זוגי וגם מתחלק ב-3',
        ];

        return $this->prompt('divisible', "מתחלק ב-{$by}: {$answer}", "איזה מספר מתחלק ב-{$by} בלי שארית?", $answer,
            $this->random->shuffleArray($choices),
            ['text' => "איזה מספר מתחלק ב-{$by} בלי שארית?"],
            ['kind' => 'text', 'text' => $rules[$by] ?? '']);
    }

    private const WORD_ITEMS = ['מדבקות', 'סוכריות', 'עוגיות', 'גולות', 'מכוניות', 'תמונות', 'בובות'];

    /**
     * Short word problems; nouns are feminine so the numbers are read in the right gender.
     *
     * @param  array<string, mixed>  $spec
     */
    private function wordProblem(array $spec, int $choiceCount): array
    {
        $op = $this->pick($spec['ops'] ?? ['+', '-', '×', ':']);
        $big = ($spec['size'] ?? 'small') === 'big';
        $item = $this->pick(self::WORD_ITEMS);

        switch ($op) {
            case '+':
                [$a, $b] = $this->addOperands(['mode' => $big ? 'three_digit_carry' : 'two_digit_carry']);
                $answer = $a + $b;
                $text = "בקופסה היו {$a} {$item}. הוסיפו עוד {$b}. כמה {$item} יש עכשיו בקופסה?";
                break;
            case '-':
                [$a, $b] = $this->subOperands(['mode' => $big ? 'three_digit_borrow' : 'two_digit_borrow']);
                $answer = $a - $b;
                $text = "בקופסה היו {$a} {$item}. לקחו מהקופסה {$b}. כמה {$item} נשארו?";
                break;
            case '×':
                $a = $this->int(3, $big ? 12 : 9);
                $b = $this->int(2, $big ? 25 : 9);
                $answer = $a * $b;
                $text = "יש {$a} שקיות, ובכל שקית {$b} {$item}. כמה {$item} יש בסך הכול?";
                break;
            default:
                $b = $this->int(2, 9);
                $answer = $this->int(2, $big ? 20 : 9);
                $a = $b * $answer;
                $text = "{$a} {$item} חולקו שווה בשווה ל-{$b} ילדים. כמה {$item} קיבל כל ילד?";
                $op = ':';
        }

        $choices = $this->numberChoices($answer, $this->bigDistractors($op, $a, $b, $answer, 'result'), 1, max(20, $answer * 2), $choiceCount);
        $choices = $this->uniqueRetry($choices, $answer, $choiceCount);

        return $this->prompt('word', mb_substr($text, 0, 110), $text, $answer, $choices, ['text' => $text, 'long' => true]);
    }

    /** @param list<int> $choices */
    private function uniqueRetry(array $choices, int $answer, int $count): array
    {
        return count(array_unique($choices)) === $count ? $choices : $this->numberChoices($answer, [], 1, max(20, $answer * 2), $count);
    }

    /**
     * Common shape for questions drawn as a card of text.
     *
     * @param  list<int>  $choices
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $hint
     */
    private function prompt(string $skill, string $label, string $speech, int $answer, array $choices, array $data, array $hint = ['kind' => 'none']): array
    {
        return [
            'type' => 'prompt',
            'skill' => $skill,
            'label' => $label,
            'speech' => $speech,
            'answer' => $answer,
            'choices' => $choices,
            'data' => $data,
            'hint' => $hint,
        ];
    }

    private function formatNumber(int $n): string
    {
        return $n >= 1000 ? number_format($n) : (string) $n;
    }

    /** Hebrew words for a fraction: "חצי", "שלושה רבעים", "שתי חמישיות". */
    public function fractionWords(int $n, int $d): string
    {
        // [singular, plural, masculine]
        $names = [
            2 => ['חצי', 'חצאים', true],
            3 => ['שליש', 'שלישים', true],
            4 => ['רבע', 'רבעים', true],
            5 => ['חמישית', 'חמישיות', false],
            6 => ['שישית', 'שישיות', false],
            7 => ['שביעית', 'שביעיות', false],
            8 => ['שמינית', 'שמיניות', false],
            9 => ['תשיעית', 'תשיעיות', false],
            10 => ['עשירית', 'עשיריות', false],
        ];
        if (! isset($names[$d])) {
            return "{$n} חלקי {$d}";
        }
        [$one, $many, $masculine] = $names[$d];
        if ($n === 1) {
            return $one;
        }

        $masc = [2 => 'שני', 3 => 'שלושה', 4 => 'ארבעה', 5 => 'חמישה', 6 => 'שישה', 7 => 'שבעה', 8 => 'שמונה', 9 => 'תשעה', 10 => 'עשרה', 11 => 'אחד עשר'];
        $fem = [2 => 'שתי', 3 => 'שלוש', 4 => 'ארבע', 5 => 'חמש', 6 => 'שש', 7 => 'שבע', 8 => 'שמונה', 9 => 'תשע', 10 => 'עשר', 11 => 'אחת עשרה'];
        $count = ($masculine ? $masc : $fem)[$n] ?? (string) $n;

        return "{$count} {$many}";
    }

    // -------------------------------------------------------- grades 5 and 6

    /** 0.5 ? 0.45 */
    private function compareDecimals(): array
    {
        do {
            $a = $this->int(1, 99);
            $b = $this->random->getInt(1, 5) === 1 ? $a : $this->int(1, 99);
            // Make it tricky: one of them with one digit after the point (0.5 vs 0.45).
            $aShort = $a % 10 === 0;
        } while ($a === $b && $this->random->getInt(0, 1));

        $text = fn (int $v) => '0.'.($v % 10 === 0 ? (string) intdiv($v, 10) : str_pad((string) $v, 2, '0', STR_PAD_LEFT));
        [$left, $right] = [$text($a), $text($b)];

        return [
            'type' => 'compare',
            'skill' => 'decimal',
            'label' => "{$left} ? {$right}",
            'speech' => 'איזה סימן מתאים בין '.$this->decimalWords($left).' לבין '.$this->decimalWords($right).'?',
            'answer' => $this->compareAnswer($a <=> $b),
            'choices' => [self::COMPARE_LESS, self::COMPARE_EQUAL, self::COMPARE_GREATER],
            'data' => ['left' => ['value' => $a, 'expr' => $left], 'right' => ['value' => $b, 'expr' => $right], 'objects' => false],
            'hint' => ['kind' => 'text', 'text' => $aShort ? '0.5 = 0.50 — משווים ספרה אחרי ספרה' : 'משווים קודם את העשיריות, אחר כך את המאיות'],
        ];
    }

    /**
     * Decimals: add, sub, place (which digit is tenths), shift (× or : by 10/100), mul (0.3 × 4).
     * Answers are shown as text, so choices are indexes into labels.
     *
     * @param  array<string, mixed>  $spec
     */
    private function decimal(array $spec, int $choiceCount): array
    {
        $mode = $spec['mode'] ?? 'add';

        if ($mode === 'place') {
            do {
                $n = $this->int(1001, 99999);
            } while (count(array_unique(str_split((string) $n))) !== strlen((string) $n) || str_contains((string) $n, '0'));
            $text = $this->dec($n, 2);
            $ask = $this->pick(['עשיריות', 'מאיות', 'יחידות']);
            $answer = match ($ask) {
                'מאיות' => $n % 10,
                'עשיריות' => intdiv($n, 10) % 10,
                'יחידות' => intdiv($n, 100) % 10,
            };

            return $this->prompt('decimal', "ספרת ה{$ask} ב-{$text}", "מה ספרת ה{$ask} במספר ".$this->decimalWords($text).'?', $answer,
                $this->numberChoices($answer, array_map('intval', str_split((string) $n)), 1, 9, $choiceCount),
                ['text' => "מה ספרת ה{$ask}?", 'big' => $text], ['kind' => 'text', 'text' => 'אחרי הנקודה: עשיריות, ואחריהן מאיות']);
        }

        // Values in hundredths.
        [$a, $op, $b, $answer, $places] = match ($mode) {
            'add' => [$x = $this->int(11, 899), '+', $y = $this->int(11, 899), $x + $y, 2],
            'add_tenths' => [$x = $this->int(1, 99) * 10, '+', $y = $this->int(1, 99) * 10, $x + $y, 1],
            'sub' => [$x = $this->int(200, 999), '-', $y = $this->int(11, $x - 50), $x - $y, 2],
            'mul' => [$x = $this->int(1, 9) * 10, '×', $y = $this->int(2, 9), $x * $y, 1],
            'shift' => [0, '', 0, 0, 2],
        };

        if ($mode === 'shift') {
            $n = $this->int(11, 9999);
            $factor = $this->pick([10, 100, 1000]);
            $times = $this->random->getInt(0, 1) === 1;
            // Keep both the number and the result at no more than three decimal places.
            $base = $this->dec($n, 2);
            $result = $times ? $this->shiftString($base, strlen((string) $factor) - 1) : $this->shiftString($base, -(strlen((string) $factor) - 1));
            $wrong = [
                $this->shiftString($base, $times ? -(strlen((string) $factor) - 1) : strlen((string) $factor) - 1),
                $this->shiftString($result, 1),
                $this->shiftString($result, -1),
            ];
            $sym = $times ? '×' : ':';

            return $this->labeled('decimal', "{$base} {$sym} {$factor}", 'כמה זה '.$this->decimalWords($base).' '.($times ? 'כפול' : 'חלקי')." {$factor}?",
                $result, $wrong, ['big' => "{$base} {$sym} {$factor} = ?"],
                ['kind' => 'text', 'text' => $times ? 'בכפל ב-10, 100, 1000 הנקודה זזה ימינה' : 'בחילוק ב-10, 100, 1000 הנקודה זזה שמאלה']);
        }

        $shownA = $op === '×' ? $this->dec($a, 1) : $this->dec($a, $places);
        $shownB = $op === '×' ? (string) $b : $this->dec($b, $places);
        $result = $this->dec($answer, $places);
        $near = $places === 1 ? [$answer + 10, $answer - 10, $answer + 100, $answer - 100] : [$answer + 10, $answer - 10, $answer + 100, $answer + 1, $answer - 1];
        $wrong = array_map(fn ($v) => $this->dec($v, $places), $near);
        if ($op === '×') {
            $wrong[] = (string) (intdiv($a, 10) * $b);
        }
        $wordOp = self::OP_WORDS[$op];
        $sign = $op === '-' ? '−' : $op;

        return $this->labeled('decimal', "{$shownA} {$op} {$shownB}", 'כמה זה '.$this->decimalWords($shownA)." {$wordOp} ".$this->decimalWords($shownB).'?',
            $result, $wrong, ['big' => "{$shownA} {$sign} {$shownB} = ?"],
            ['kind' => 'text', 'text' => $op === '×' ? 'כופלים בלי הנקודה, ואחר כך מחזירים אותה' : 'כותבים נקודה מתחת לנקודה']);
    }

    /** Move the decimal point: shiftString("3.47", 1) = "34.7". */
    private function shiftString(string $num, int $by): string
    {
        [$int, $frac] = array_pad(explode('.', $num), 2, '');
        $digits = $int.$frac;
        $point = strlen($int) + $by;
        if ($point <= 0) {
            $digits = str_repeat('0', 1 - $point).$digits;
            $point = 1;
        }
        if ($point > strlen($digits)) {
            $digits .= str_repeat('0', $point - strlen($digits));
        }
        $out = ltrim(substr($digits, 0, $point), '0');
        $out = $out === '' ? '0' : $out;
        $after = rtrim(substr($digits, $point), '0');

        return $after === '' ? $out : "{$out}.{$after}";
    }

    /** Hundredths as text: 345 → "3.45", 340 → "3.4", 300 → "3". */
    private function dec(int $hundredths, int $places = 2): string
    {
        $neg = $hundredths < 0 ? '-' : '';
        $v = abs($hundredths);
        $text = intdiv($v, 100).'.'.str_pad((string) ($v % 100), 2, '0', STR_PAD_LEFT);
        $text = rtrim(rtrim($text, '0'), '.');

        return $neg.$text;
    }

    /** "3.45" spoken: "3 נקודה 45". */
    private function decimalWords(string $n): string
    {
        return str_replace('.', ' נקודה ', $n);
    }

    /** 25% of 80. */
    private function percent(array $spec, int $choiceCount): array
    {
        $p = (int) $this->pick($spec['percents'] ?? [10, 20, 25, 50, 75]);
        $unit = intdiv(100, $this->gcd($p, 100));
        $whole = $unit * $this->int(2, 20);
        $answer = intdiv($whole * $p, 100);

        return $this->prompt('percent', "{$p}% מ-{$whole}", "כמה זה {$p} אחוז מ-{$whole}?", $answer,
            $this->numberChoices($answer, [$whole - $answer, intdiv($whole, 10), $answer + 10, $answer * 2, $answer - 5], 1, $whole * 2, $choiceCount),
            ['text' => 'כמה זה?', 'big' => "{$p}% מ־{$whole}", 'bigDir' => 'rtl'],
            ['kind' => 'text', 'text' => [10 => '10% זה עשירית', 20 => '20% זה חמישית', 25 => '25% זה רבע', 50 => '50% זה חצי', 75 => '75% זה שלושה רבעים'][$p] ?? "{$p}% זה {$p} חלקי 100"]);
    }

    /** gcd, lcm, prime. */
    private function numberTheory(array $spec, int $choiceCount): array
    {
        $mode = $spec['mode'] ?? $this->pick(['gcd', 'lcm', 'prime']);

        if ($mode === 'prime') {
            $primes = [2, 3, 5, 7, 11, 13, 17, 19, 23, 29, 31, 37, 41, 43, 47, 53, 59, 61, 67, 71, 73, 79, 83, 89, 97];
            $answer = (int) $this->pick($primes);
            $choices = [$answer];
            while (count($choices) < $choiceCount) {
                $n = $this->int(4, 99);
                if (! in_array($n, $primes, true) && ! in_array($n, $choices, true)) {
                    $choices[] = $n;
                }
            }

            return $this->prompt('theory', "ראשוני: {$answer}", 'איזה מספר הוא מספר ראשוני?', $answer, $this->random->shuffleArray($choices),
                ['text' => 'איזה מספר ראשוני?'], ['kind' => 'text', 'text' => 'מספר ראשוני מתחלק רק ב-1 ובעצמו']);
        }

        do {
            $g = $this->int(2, 9);
            $a = $g * $this->int(1, 6);
            $b = $g * $this->int(1, 6);
        } while ($a === $b || $this->gcd($a, $b) !== $g || $a * $b / $g > 120);

        if ($mode === 'gcd') {
            return $this->prompt('theory', "ממג״ב({$a}, {$b})", "מה המחלק המשותף הגדול ביותר של {$a} ושל {$b}?", $g,
                $this->numberChoices($g, [$g * 2, intdiv($g, 2), $g + 1, min($a, $b)], 1, max($a, $b), $choiceCount),
                ['text' => 'המחלק המשותף הגדול ביותר', 'big' => "{$a}, {$b}"], ['kind' => 'text', 'text' => 'המספר הגדול ביותר ששני המספרים מתחלקים בו']);
        }

        $lcm = intdiv($a * $b, $g);

        return $this->prompt('theory', "כמ״ק({$a}, {$b})", "מה הכפולה המשותפת הקטנה ביותר של {$a} ושל {$b}?", $lcm,
            $this->numberChoices($lcm, [$a * $b, $lcm * 2, max($a, $b), $lcm + $g], 2, $a * $b * 2, $choiceCount),
            ['text' => 'הכפולה המשותפת הקטנה ביותר', 'big' => "{$a}, {$b}"], ['kind' => 'text', 'text' => 'המספר הקטן ביותר שמתחלק בשני המספרים']);
    }

    private function average(int $choiceCount): array
    {
        $n = $this->int(3, 4);
        $avg = $this->int(5, 30);
        $values = [];
        for ($i = 0; $i < $n - 1; $i++) {
            $values[] = $avg + $this->int(-5, 5);
        }
        $values[] = $avg * $n - array_sum($values);
        $list = implode(', ', $values);

        return $this->prompt('average', "ממוצע: {$list}", "מה הממוצע של המספרים {$list}?", $avg,
            $this->numberChoices($avg, [array_sum($values), $avg + 1, $avg - 1, $avg + 2], 1, array_sum($values) + 5, $choiceCount),
            ['text' => 'מה הממוצע?', 'big' => $list], ['kind' => 'text', 'text' => "מחברים את כל המספרים ומחלקים ב-{$n}"]);
    }

    private function ratio(int $choiceCount): array
    {
        do {
            $x = $this->int(1, 5);
            $y = $this->int(2, 7);
        } while ($x === $y || $this->gcd($x, $y) !== 1);
        $k = $this->int(2, 6);
        $text = "בכיתה היחס בין בנים לבנות הוא {$x}:{$y}. יש ".($x * $k).' בנים. כמה בנות יש?';
        $answer = $y * $k;

        return $this->prompt('ratio', "{$x}:{$y}, ".($x * $k).' → ?', $text, $answer,
            $this->numberChoices($answer, [$x * $k + $y - $x, $y + $k, $answer + $y, $answer - $y], 1, $answer * 2, $choiceCount),
            ['text' => $text, 'long' => true], ['kind' => 'text', 'text' => "כל {$x} בנים מתאימים ל-{$y} בנות"]);
    }

    private function power(int $choiceCount): array
    {
        $base = $this->int(2, 12);
        $exp = $base <= 5 ? $this->int(2, 3) : 2;
        $answer = $base ** $exp;
        $words = $exp === 2 ? 'בריבוע' : 'בחזקת 3';

        return $this->prompt('power', "{$base}^{$exp}", "כמה זה {$base} {$words}?", $answer,
            $this->numberChoices($answer, [$base * $exp, $answer + $base, $answer - $base, $base * 10], 1, $answer * 2, $choiceCount),
            ['big' => "{$base}".($exp === 2 ? '²' : '³').' = ?'], ['kind' => 'text', 'text' => "{$base} כפול עצמו {$exp} פעמים"]);
    }

    private function gcd(int $a, int $b): int
    {
        return $b === 0 ? $a : $this->gcd($b, $a % $b);
    }

    /**
     * A question whose answers are text (decimals): choices are indexes into labels.
     *
     * @param  list<string>  $others
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $hint
     */
    private function labeled(string $skill, string $label, string $speech, string $answer, array $others, array $data, array $hint): array
    {
        $others = array_values(array_unique(array_filter($others, fn ($o) => $o !== $answer && ! str_starts_with($o, '-'))));
        $labels = $this->random->shuffleArray([$answer, ...array_slice($this->random->shuffleArray($others), 0, 3)]);

        return [
            'type' => 'prompt',
            'skill' => $skill,
            'label' => $label,
            'speech' => $speech,
            'answer' => array_search($answer, $labels, true),
            'choices' => array_keys($labels),
            'labels' => $labels,
            'data' => $data,
            'hint' => $hint,
        ];
    }

    // -------------------------------------------------------------- helpers

    /**
     * Correct answer plus plausible distractors, topped up with random numbers in range, shuffled.
     *
     * @param  list<int>  $candidates
     * @return list<int>
     */
    private function numberChoices(int $answer, array $candidates, int $min, int $max, int $count): array
    {
        $candidates = array_values(array_unique(array_filter(
            $candidates,
            fn (int $n) => $n !== $answer && $n >= $min && $n <= $max,
        )));
        $candidates = $this->random->shuffleArray($candidates);

        $choices = [$answer, ...array_slice($candidates, 0, $count - 1)];

        while (count($choices) < $count) {
            $n = $this->int($min, $max);
            if (! in_array($n, $choices, true)) {
                $choices[] = $n;
            }
        }

        return $this->random->shuffleArray($choices);
    }

    private function int(int $min, int $max): int
    {
        return $this->random->getInt($min, max($min, $max));
    }

    private function otherThan(int $n, int $min, int $max): int
    {
        do {
            $m = $this->int($min, $max);
        } while ($m === $n && $max > $min);

        return $m;
    }

    /**
     * @template T
     *
     * @param  list<T>  $items
     * @return T
     */
    private function pick(array $items): mixed
    {
        return $items[$this->random->getInt(0, count($items) - 1)];
    }
}
