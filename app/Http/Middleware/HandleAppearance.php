<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class HandleAppearance
{
    public const array MODES = ['auto', 'light', 'dark'];

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        View::share('appearance', self::resolve($request));

        return $next($request);
    }

    public static function resolve(Request $request): string
    {
        $appearance = $request->user()->appearance ?? $request->cookie('appearance');

        return in_array($appearance, self::MODES, true) ? $appearance : 'auto';
    }
}
