<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

/**
 * LocalizationMiddleware
 * Sets the application locale based on session value.
 * Applied globally so every request uses the correct language.
 */
class LocalizationMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Read locale from session, default to 'en'
        $locale = Session::get('locale', config('app.locale', 'en'));

        // Validate only allowed locales
        if (in_array($locale, ['en', 'hi'])) {
            App::setLocale($locale);
        } else {
            App::setLocale('en');
        }

        return $next($request);
    }
}
