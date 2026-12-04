<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        App::setLocale(self::resolve($request));

        return $next($request);
    }

    public static function resolve(Request $request): string
    {
        /** @var list<string> $supportedLocales */
        $supportedLocales = config('app.supported_locales');

        $chosenLocale = $request->user()->locale
            ?? ($request->hasSession() ? $request->session()->get('locale') : null);

        if (in_array($chosenLocale, $supportedLocales, true)) {
            return $chosenLocale;
        }

        return $request->getPreferredLanguage($supportedLocales) ?? config('app.locale');
    }
}
