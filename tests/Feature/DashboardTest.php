<?php

namespace Tests\Feature;

use App\Models\Animal;
use App\Models\Listing;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_the_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_the_dashboard_summarises_the_farmers_records(): void
    {
        $farmer = User::factory()->create(['farm_name' => 'Arapai Mixed Farm']);
        $animal = Animal::factory()->for($farmer, 'owner')->create([
            'tag_number' => 'DASH-100',
        ]);
        Listing::factory()->for($animal)->create(['asking_price' => 850000]);

        $buyer = User::factory()->create();
        Message::factory()
            ->for($animal->listing)
            ->for($buyer, 'sender')
            ->create(['body' => 'Can I visit this week?']);

        $this->actingAs($farmer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Arapai Mixed Farm')
            ->assertSee('DASH-100')
            ->assertSee('Can I visit this week?');
    }
}
