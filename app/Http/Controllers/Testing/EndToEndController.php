<?php

namespace App\Http\Controllers\Testing;

use App\Actions\Groups\DrawNames;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Membership;
use App\Models\User;
use App\Models\WishlistItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

/**
 * Helpers for the Playwright tests. Only registered when APP_ENV=e2e.
 */
class EndToEndController extends Controller
{
    public static function mailLogPath(): string
    {
        return storage_path('framework/e2e-mails.jsonl');
    }

    public function createUser(Request $request): JsonResponse
    {
        $user = User::factory()
            ->when($request->boolean('unverified'), fn ($factory) => $factory->unverified())
            ->create($request->only(['name', 'email', 'locale']));

        return response()->json($user, 201);
    }

    public function login(Request $request): Response
    {
        Auth::login(User::where('email', $request->string('email'))->firstOrFail());
        $request->session()->regenerate();

        return response()->noContent();
    }

    /**
     * Build a group: owner, members (by email), which members have a ready wishlist with wishes, and optionally draw it.
     */
    public function createGroup(Request $request, DrawNames $drawNames): JsonResponse
    {
        $owner = User::where('email', $request->string('owner'))->firstOrFail();

        $group = Group::factory()->for($owner, 'owner')->create([
            'name' => $request->string('name', 'Test family')->toString(),
            'budget_amount' => $request->integer('budget', 3000),
        ]);

        foreach ($request->array('members') as $email) {
            Membership::factory()->for($group)->for(User::where('email', $email)->firstOrFail())->create();
        }

        foreach ($request->array('ready') as $email) {
            $membership = $group->membershipFor(User::where('email', $email)->firstOrFail());
            WishlistItem::factory()->for($membership)->create([
                'title' => "Wish of {$membership->user->name}",
                'url' => null,
                'note' => null,
            ]);
            $membership->forceFill(['wishlist_ready_at' => now()])->save();
        }

        if ($request->boolean('drawn')) {
            $drawNames->handle($group);
        }

        return response()->json(['id' => $group->id], 201);
    }

    public function mails(Request $request): JsonResponse
    {
        $to = $request->string('to')->lower()->toString();
        $path = self::mailLogPath();

        $mails = File::exists($path)
            ? collect(File::lines($path))->filter()->map(fn (string $line) => json_decode($line, true))
            : collect();

        return response()->json($mails->filter(fn (array $mail) => in_array($to, $mail['to'], true))->values());
    }
}
