<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** Best result of one kid at one station of one track. */
#[Fillable(['kid_profile_id', 'track', 'station', 'best_stars', 'plays', 'completed_at'])]
class StationProgress extends Model
{
    protected $table = 'kid_station_progress';

    protected $attributes = [
        'best_stars' => 0,
        'plays' => 0,
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }
}
