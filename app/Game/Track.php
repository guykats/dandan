<?php

namespace App\Game;

/**
 * One learning path: a subject for a grade, e.g. math for grade 3.
 * Worlds of 8 stations each; the 8th station of every world is a review "challenge".
 *
 * Each station lists one or more specs; every exercise in a round picks one of them.
 * `visual` stations always show the visual hint instead of only after a mistake.
 */
final class Track
{
    public const PER_WORLD = 8;

    /** @var list<array{id: int, world: int, title: string, boss: bool, visual: bool, specs: list<array<string, mixed>>}> */
    private array $stations = [];

    /**
     * @param  list<array{id: string, name: string}>  $worlds  id is the background scene
     * @param  list<array{0: string, 1: bool, 2: list<array<string, mixed>>}>  $raw  [title, visual, specs]
     */
    public function __construct(
        public readonly string $subject,
        public readonly int $grade,
        public readonly array $worlds,
        array $raw,
    ) {
        foreach ($raw as $i => [$title, $visual, $specs]) {
            $this->stations[] = [
                'id' => $i + 1,
                'world' => intdiv($i, self::PER_WORLD),
                'title' => $title,
                'boss' => ($i + 1) % self::PER_WORLD === 0,
                'visual' => $visual,
                'specs' => $specs,
            ];
        }
    }

    public function key(): string
    {
        return "{$this->subject}-{$this->grade}";
    }

    /** @return list<array{id: int, world: int, title: string, boss: bool, visual: bool, specs: list<array<string, mixed>>}> */
    public function stations(): array
    {
        return $this->stations;
    }

    /** @return array{id: int, world: int, title: string, boss: bool, visual: bool, specs: list<array<string, mixed>>}|null */
    public function find(int $id): ?array
    {
        return $this->stations[$id - 1] ?? null;
    }

    public function count(): int
    {
        return count($this->stations);
    }
}
