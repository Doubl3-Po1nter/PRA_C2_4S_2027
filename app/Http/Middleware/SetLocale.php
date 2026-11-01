<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('locale', 'en');

        if (!in_array($locale, ['nl', 'en'])) {
            $locale = 'en';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
