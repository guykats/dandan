<?php

namespace App\Http\Middleware;

use App\Game\CurrentKid;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Kid screens need a chosen kid; otherwise go to the "who's playing?" screen. */
class EnsureKidSelected
{
    public function handle(Request $request, Closure $next): Response
    {
        $kid = CurrentKid::get();

        if ($kid === null) {
            CurrentKid::forget();
            abort_if($request->expectsJson(), 409, 'No kid selected');

            return redirect()->route('kids');
        }

        $request->attributes->set('kid', $kid);

        return $next($request);
    }
}
