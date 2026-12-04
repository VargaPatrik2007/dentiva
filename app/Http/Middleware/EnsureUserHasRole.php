<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Csak a megadott szerepkörű felhasználót engedi tovább.
     *
     * Használat a route-oknál: ->middleware('role:admin') vagy 'role:doctor,admin'
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! in_array($request->user()?->role, $roles, true)) {
            abort(403, 'Nincs jogosultságod ehhez az oldalhoz.');
        }

        return $next($request);
    }
}
