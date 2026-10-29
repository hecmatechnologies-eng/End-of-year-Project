<?php

namespace Tests\Feature;

use App\Models\Animal;
use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_welcome_page_can_be_rendered(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Tulime');
    }

    public function test_the_animal_pages_can_be_rendered(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();

        $this->actingAs($farmer)
            ->get(route('animals.create'))
            ->assertOk()
            ->assertSee('Add an animal');

        $this->actingAs($farmer)
            ->get(route('animals.edit', $animal))
            ->assertOk()
            ->assertSee($animal->tag_number);

        $this->actingAs($farmer)
            ->get(route('animals.show', $animal))
            ->assertOk()
            ->assertSee('Activity timeline');
    }

    public function test_the_listing_pages_can_be_rendered(): void
    {
        Storage::fake('public');

        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();

        $this->actingAs($farmer)
            ->get(route('listings.create'))
            ->assertOk()
            ->assertSee('Sell an animal');

        $listing = Listing::factory()->for($animal)->create();
        ListingPhoto::factory()->for($listing)->create();

        $this->actingAs($farmer)
            ->get(route('listings.edit', $listing))
            ->assertOk()
            ->assertSee('Edit listing')
            ->assertSee('Current photos');
    }
}
