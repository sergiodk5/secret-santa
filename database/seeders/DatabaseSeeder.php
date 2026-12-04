<?php

namespace Database\Seeders;

use App\Actions\Groups\DrawNames;
use App\Models\Exclusion;
use App\Models\Group;
use App\Models\Invitation;
use App\Models\Membership;
use App\Models\User;
use App\Models\WishlistItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Notification;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed a demo family. Log in as eleni@example.com with "password".
     */
    public function run(): void
    {
        $eleni = User::factory()->create(['name' => 'Eleni Papadopoulou', 'email' => 'eleni@example.com']);
        $family = collect(['Stella', 'Vicky', 'Kostas', 'Agni', 'Dimitris', 'Giorgos'])
            ->map(fn (string $name) => User::factory()->create(['name' => $name, 'email' => strtolower($name).'@example.com']));

        $christmas = Group::factory()->for($eleni, 'owner')->create([
            'name' => 'Papadopoulos family',
            'budget_amount' => 3000,
            'gift_date' => now()->setMonth(12)->setDay(24),
        ]);

        $memberships = $family->map(fn (User $user) => Membership::factory()->for($christmas)->for($user)->create());

        foreach ($memberships->take(4)->push($christmas->membershipFor($eleni)) as $membership) {
            WishlistItem::factory()->count(3)->sequence(
                ['title' => 'A cosy green wool scarf', 'url' => 'https://example.com/scarf', 'note' => 'Something soft, not itchy', 'position' => 1],
                ['title' => 'Dark chocolate selection', 'url' => null, 'note' => '70% or more, please', 'position' => 2],
                ['title' => 'The Hobbit, illustrated edition', 'url' => 'https://example.com/hobbit', 'note' => null, 'position' => 3],
            )->for($membership)->create();

            $membership->forceFill(['wishlist_ready_at' => now()])->save();
        }

        Exclusion::factory()->for($christmas)->create([
            'first_membership_id' => $memberships[2]->id,
            'second_membership_id' => $memberships[3]->id,
        ]);

        Invitation::factory()->for($christmas)->create(['email' => 'fay@example.com', 'invited_by_id' => $eleni->id]);

        $bookClub = Group::factory()->for($family[0], 'owner')->create(['name' => 'Book club', 'budget_amount' => 1500]);
        Membership::factory()->for($bookClub)->for($eleni)->create();
        Membership::factory()->for($bookClub)->for($family[1])->create();
        Membership::factory()->for($bookClub)->for($family[4])->create();

        Notification::fake();
        app(DrawNames::class)->handle($bookClub);
    }
}
