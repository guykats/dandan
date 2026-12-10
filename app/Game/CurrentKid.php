<?php

namespace App\Game;

use App\Models\KidProfile;

/** The kid who is playing on this device, remembered in the session. */
class CurrentKid
{
    public const SESSION_KEY = 'kid_id';

    public static function get(): ?KidProfile
    {
        $id = session(self::SESSION_KEY);

        return $id ? KidProfile::query()->find($id) : null;
    }

    public static function set(KidProfile $kid): void
    {
        session([self::SESSION_KEY => $kid->id]);
    }

    public static function forget(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
