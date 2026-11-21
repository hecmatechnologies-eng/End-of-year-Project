<?php

namespace Tests\Feature;

use App\Enums\AnimalStatus;
use App\Models\Animal;
use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_browse_and_view_the_marketplace(): void
    {
        $animal = Animal::factory()->create(['tag_number' => 'PUBLIC-100']);
        $listing = Listing::factory()->for($animal)->create();

        $this->get(route('listings.index'))
            ->assertOk()
            ->assertSee('PUBLIC-100')
            ->assertSee('Sign in to sell');

        $this->get(route('listings.show', $listing))
            ->assertOk()
            ->assertSee('PUBLIC-100')
            ->assertSee('Sign in as a farmer to ask the seller a question.');
    }

    public function test_guests_cannot_create_manage_or_message_listings(): void
    {
        $listing = Listing::factory()->create();

        $this->get(route('listings.create'))->assertRedirect(route('login'));
        $this->post(route('listings.store'), [])->assertRedirect(route('login'));
        $this->get(route('listings.edit', $listing))->assertRedirect(route('login'));
        $this->put(route('listings.update', $listing), [])->assertRedirect(route('login'));
        $this->delete(route('listings.destroy', $listing))->assertRedirect(route('login'));
        $this->post(route('listings.messages.store', $listing), ['body' => 'Hello'])->assertRedirect(route('login'));
    }

    public function test_the_marketplace_only_shows_active_listings(): void
    {
        $activeAnimal = Animal::factory()->create(['tag_number' => 'ACTIVE-100']);
        $soldAnimal = Animal::factory()->create(['tag_number' => 'SOLD-100']);

        Listing::factory()->for($activeAnimal)->create();
        Listing::factory()->sold()->for($soldAnimal)->create();

        $this->actingAs(User::factory()->create())
            ->get(route('listings.index'))
            ->assertOk()
            ->assertSee('ACTIVE-100')
            ->assertDontSee('SOLD-100');
    }

    public function test_the_marketplace_can_be_filtered_by_species_and_district(): void
    {
        $sorotiFarmer = User::factory()->create(['district' => 'Soroti']);
        $kumiFarmer = User::factory()->create(['district' => 'Kumi']);

        $cattle = Animal::factory()->for($sorotiFarmer, 'owner')->create([
            'tag_number' => 'CATTLE-100',
            'species' => 'cattle',
        ]);
        $goat = Animal::factory()->for($kumiFarmer, 'owner')->create([
            'tag_number' => 'GOAT-100',
            'species' => 'goat',
        ]);

        Listing::factory()->for($cattle)->create();
        Listing::factory()->for($goat)->create();

        $this->actingAs(User::factory()->create())
            ->get(route('listings.index', ['species' => 'cattle', 'district' => 'Soroti']))
            ->assertOk()
            ->assertSee('CATTLE-100')
            ->assertDontSee('GOAT-100');
    }

    public function test_a_farmer_can_list_their_own_animal_with_photos(): void
    {
        Storage::fake('public');

        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();

        $response = $this->actingAs($farmer)->post(route('listings.store'), [
            'animal_id' => $animal->id,
            'asking_price' => 1200000,
            'description' => 'Healthy heifer, ready for a new home.',
            'messages_enabled' => '1',
            'photos' => [
                UploadedFile::fake()->image('cow.jpg', 800, 600)->size(500),
            ],
        ]);

        $listing = Listing::where('animal_id', $animal->id)->firstOrFail();
        $photo = $listing->photos()->firstOrFail();

        $response->assertRedirect(route('listings.show', $listing));
        $this->assertSame('1200000.00', $listing->asking_price);
        $this->assertTrue($listing->messages_enabled);
        Storage::disk('public')->assertExists($photo->path);
    }

    public function test_a_farmer_cannot_list_another_farmers_animal(): void
    {
        $owner = User::factory()->create();
        $otherFarmer = User::factory()->create();
        $animal = Animal::factory()->for($owner, 'owner')->create();

        $response = $this->actingAs($otherFarmer)
            ->from(route('listings.create'))
            ->post(route('listings.store'), [
                'animal_id' => $animal->id,
                'asking_price' => 500000,
                'messages_enabled' => '1',
            ]);

        $response->assertRedirect(route('listings.create'));
        $response->assertSessionHasErrors('animal_id');
        $this->assertDatabaseCount('listings', 0);
    }

    public function test_an_animal_can_only_have_one_listing(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();
        Listing::factory()->for($animal)->create();

        $response = $this->actingAs($farmer)
            ->from(route('listings.create'))
            ->post(route('listings.store'), [
                'animal_id' => $animal->id,
                'asking_price' => 700000,
                'messages_enabled' => '1',
            ]);

        $response->assertRedirect(route('listings.create'));
        $response->assertSessionHasErrors('animal_id');
        $this->assertDatabaseCount('listings', 1);
    }

    public function test_a_sold_animal_cannot_be_listed(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create([
            'status' => AnimalStatus::Sold,
        ]);

        $response = $this->actingAs($farmer)
            ->from(route('listings.create'))
            ->post(route('listings.store'), [
                'animal_id' => $animal->id,
                'asking_price' => 700000,
                'messages_enabled' => '1',
            ]);

        $response->assertRedirect(route('listings.create'));
        $response->assertSessionHasErrors('animal_id');
        $this->assertDatabaseCount('listings', 0);
    }

    public function test_a_listing_owner_can_update_the_price_and_message_setting(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();
        $listing = Listing::factory()->for($animal)->create();

        $response = $this->actingAs($farmer)->patch(route('listings.update', $listing), [
            'asking_price' => 990000,
            'description' => 'Updated description.',
            'messages_enabled' => '0',
        ]);

        $response->assertRedirect(route('listings.show', $listing));

        $listing->refresh();

        $this->assertSame('990000.00', $listing->asking_price);
        $this->assertSame('Updated description.', $listing->description);
        $this->assertFalse($listing->messages_enabled);
    }

    public function test_another_farmer_cannot_update_or_delete_a_listing(): void
    {
        $owner = User::factory()->create();
        $otherFarmer = User::factory()->create();
        $listing = Listing::factory()
            ->for(Animal::factory()->for($owner, 'owner'))
            ->create();

        $this->actingAs($otherFarmer)
            ->patch(route('listings.update', $listing), [
                'asking_price' => 1000,
                'messages_enabled' => '1',
            ])
            ->assertForbidden();

        $this->actingAs($otherFarmer)
            ->delete(route('listings.destroy', $listing))
            ->assertForbidden();

        $this->assertDatabaseHas('listings', ['id' => $listing->id]);
    }

    public function test_a_listing_owner_can_delete_the_listing_and_its_photos(): void
    {
        Storage::fake('public');

        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();
        $listing = Listing::factory()->for($animal)->create();
        $photo = ListingPhoto::factory()->for($listing)->create([
            'path' => 'listings/remove-me.jpg',
        ]);

        Storage::disk('public')->put($photo->path, 'photo contents');

        $this->actingAs($farmer)
            ->delete(route('listings.destroy', $listing))
            ->assertRedirect(route('listings.index'));

        $this->assertDatabaseMissing('listings', ['id' => $listing->id]);
        $this->assertDatabaseMissing('listing_photos', ['id' => $photo->id]);
        Storage::disk('public')->assertMissing($photo->path);
        $this->assertDatabaseHas('animals', ['id' => $animal->id]);
    }

    public function test_a_listing_owner_can_remove_a_photo_from_the_listing(): void
    {
        Storage::fake('public');

        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();
        $listing = Listing::factory()->for($animal)->create();
        $photo = ListingPhoto::factory()->for($listing)->create([
            'path' => 'listings/remove-photo.jpg',
        ]);

        Storage::disk('public')->put($photo->path, 'photo contents');

        $this->actingAs($farmer)
            ->delete(route('listings.photos.destroy', [$listing, $photo]))
            ->assertRedirect();

        $this->assertDatabaseMissing('listing_photos', ['id' => $photo->id]);
        Storage::disk('public')->assertMissing($photo->path);
    }

    public function test_a_photo_must_belong_to_the_listing_in_the_route(): void
    {
        $farmer = User::factory()->create();
        $firstListing = Listing::factory()
            ->for(Animal::factory()->for($farmer, 'owner'))
            ->create();
        $secondListing = Listing::factory()
            ->for(Animal::factory()->for($farmer, 'owner'))
            ->create();
        $photo = ListingPhoto::factory()->for($secondListing)->create();

        $this->actingAs($farmer)
            ->delete(route('listings.photos.destroy', [$firstListing, $photo]))
            ->assertNotFound();

        $this->assertDatabaseHas('listing_photos', ['id' => $photo->id]);
    }

    public function test_viewing_a_listing_marks_new_comments_as_read_by_the_owner(): void
    {
        $seller = User::factory()->create();
        $commenter = User::factory()->create();
        $listing = Listing::factory()
            ->for(Animal::factory()->for($seller, 'owner'))
            ->create();

        $message = Message::factory()
            ->for($listing)
            ->for($commenter, 'sender')
            ->create(['body' => 'Is this heifer still available?']);

        $this->actingAs($seller)
            ->get(route('listings.show', $listing))
            ->assertOk()
            ->assertSee('Is this heifer still available?');

        $this->assertNotNull($message->refresh()->read_at);
    }
}
