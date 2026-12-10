<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'grade', 'avatar', 'stars'])]
class KidProfile extends Model
{
    /** Avatars a parent can pick for a kid. */
    public const AVATARS = ['🦅', '🦁', '🐯', '🐼', '🦊', '🐸', '🐵', '🦄', '🐙', '🐢', '🐬', '🦖', '🚀', '⚽', '🌟', '🎨'];

    protected $attributes = [
        'stars' => 0,
        'grade' => 1,
        'avatar' => '🦅',
    ];

    public function rounds(): HasMany
    {
        return $this->hasMany(Round::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(StationProgress::class);
    }

    public function stickersUnlocked(): int
    {
        return intdiv($this->stars, (int) config('dandan.stars_per_sticker'));
    }

    /** @return array{id: int, name: string, grade: int, avatar: string, stars: int, stickers: int} */
    public function toShared(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'grade' => $this->grade,
            'avatar' => $this->avatar,
            'stars' => $this->stars,
            'stickers' => $this->stickersUnlocked(),
        ];
    }
}
