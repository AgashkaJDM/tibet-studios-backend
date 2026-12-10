<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetApiLocale
{
    /**
     * Language of the API answer: ?lang=ru, or the Accept-Language header, or Turkmen.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $allowed = config('tibet.locales');

        $locale = $request->query('lang');

        if (! in_array($locale, $allowed, true)) {
            $locale = $request->getPreferredLanguage($allowed);
        }

        app()->setLocale(in_array($locale, $allowed, true) ? $locale : config('tibet.default_locale'));

        return $next($request);
    }
}
