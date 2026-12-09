<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\Locale;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sets the locale of the route's group. A first visit to an English page from a browser preferring
 * another language is redirected there; the cookie keeps any later explicit choice.
 */
class Localize
{
    private const int COOKIE_MINUTES = 525_600;

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $locale = 'en'): Response
    {
        $pageLocale = Locale::tryFrom($locale) ?? Locale::English;
        App::setLocale($pageLocale->value);

        if ($request->hasHeader('X-Livewire')) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();

        if ($routeName !== null && $this->shouldRedirect($request, $pageLocale)) {
            $preferred = Locale::preferredBy($request);

            return to_route($preferred->routeName(Locale::pageOf($routeName)), $request->query());
        }

        Cookie::queue(Locale::COOKIE, $pageLocale->value, self::COOKIE_MINUTES);

        return $next($request);
    }

    private function shouldRedirect(Request $request, Locale $pageLocale): bool
    {
        return $request->isMethod('GET')
            && $pageLocale === Locale::English
            && ! $request->hasCookie(Locale::COOKIE)
            && Locale::preferredBy($request) !== Locale::English;
    }
}
