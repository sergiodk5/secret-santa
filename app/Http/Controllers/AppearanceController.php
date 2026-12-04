<?php

namespace App\Http\Controllers;

use App\Http\Middleware\HandleAppearance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppearanceController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'appearance' => ['required', Rule::in(HandleAppearance::MODES)],
        ]);

        $request->user()?->forceFill(['appearance' => $validated['appearance']])->save();

        return back()->withCookie(cookie()->forever('appearance', $validated['appearance'], httpOnly: false));
    }
}
