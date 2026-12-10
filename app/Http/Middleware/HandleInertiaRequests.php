<?php

namespace App\Http\Middleware;

use App\Game\CurrentKid;
use App\Game\Curriculum;
use App\Speech\Speech;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'kid' => fn () => $this->kid(),
            'grades' => Curriculum::GRADES,
            'starsPerSticker' => (int) config('dandan.stars_per_sticker'),
            // Name of the server voice when server-side speech is configured, otherwise null.
            'serverVoice' => Speech::fromConfig()?->voice(),
        ];
    }

    /** @return array<string, mixed>|null the kid playing on this device */
    private function kid(): ?array
    {
        return CurrentKid::get()?->toShared();
    }
}
