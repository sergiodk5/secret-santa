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
        App::setLocale($this->resolveLocale($request));

        return $next($request);
    }

    private function resolveLocale(Request $request): string
    {
        /** @var list<string> $supportedLocales */
        $supportedLocales = config('app.supported_locales');

        $chosenLocale = $request->user()->locale ?? $request->session()->get('locale');

        if (in_array($chosenLocale, $supportedLocales, true)) {
            return $chosenLocale;
        }

        return $request->getPreferredLanguage($supportedLocales) ?? config('app.locale');
    }
}
