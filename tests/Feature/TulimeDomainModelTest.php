<?php

namespace Tests\Feature;

use App\Enums\ActivityType;
use App\Enums\AnimalStatus;
use App\Enums\ListingStatus;
use App\Models\Animal;
use App\Models\AnimalActivity;
use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TulimeDomainModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_farmer_records_birth_health_and_sale_details_for_an_animal(): void
    {
        $farmer = User::factory()->create(['farm_name' => 'Arapai Mixed Farm']);
        $animal = Animal::factory()->for($farmer, 'owner')->create([
            'date_of_birth' => '2024-04-12',
        ]);

        $vaccination = AnimalActivity::factory()->for($animal)->for($farmer, 'recordedBy')->create([
            'type' => ActivityType::Vaccination,
            'occurred_on' => '2026-10-01',
        ]);

        $sale = AnimalActivity::factory()->sale()->for($animal)->for($farmer, 'recordedBy')->create([
            'occurred_on' => '2026-10-20',
        ]);

        $this->assertSame('Arapai Mixed Farm', $farmer->farm_name);
        $this->assertTrue($farmer->animals->contains($animal));
        $this->assertTrue($animal->owner->is($farmer));
        $this->assertSame('2024-04-12', $animal->date_of_birth->toDateString());
        $this->assertSame(ActivityType::Vaccination, $vaccination->type);
        $this->assertSame(ActivityType::Sale, $sale->type);
        $this->assertSame('2026-10-01', $vaccination->occurred_on->toDateString());
        $this->assertNotNull($sale->amount);
    }

    public function test_only_alive_animals_are_returned_by_the_alive_scope(): void
    {
        $alive = Animal::factory()->create();
        $sold = Animal::factory()->create(['status' => AnimalStatus::Sold]);

        $animalIds = Animal::alive()->pluck('id');

        $this->assertTrue($animalIds->contains($alive->id));
        $this->assertFalse($animalIds->contains($sold->id));
    }

    public function test_a_listing_makes_an_existing_animal_visible_with_its_photos(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();

        $listing = Listing::factory()->for($animal, 'animal')->create([
            'asking_price' => 900000,
        ]);

        ListingPhoto::factory()->for($listing)->create(['path' => 'listings/animal-front.jpg', 'sort_order' => 1]);
        ListingPhoto::factory()->for($listing)->create(['path' => 'listings/animal-side.jpg', 'sort_order' => 0]);

        $this->assertTrue($listing->animal->is($animal));
        $this->assertTrue($listing->animal->owner->is($farmer));
        $this->assertTrue($farmer->listings->contains($listing));
        $this->assertTrue($listing->messages_enabled);
        $this->assertSame(AnimalStatus::Alive, $listing->animal->status);
        $this->assertSame(
            ['listings/animal-side.jpg', 'listings/animal-front.jpg'],
            $listing->photos->pluck('path')->all(),
        );
    }

    public function test_an_animal_can_only_have_one_listing(): void
    {
        $listing = Listing::factory()->create();

        $this->expectException(QueryException::class);

        Listing::factory()->for($listing->animal, 'animal')->create();
    }

    public function test_the_active_scope_only_returns_live_listings(): void
    {
        $active = Listing::factory()->create();
        $sold = Listing::factory()->sold()->create();

        $listingIds = Listing::active()->pluck('id');

        $this->assertTrue($listingIds->contains($active->id));
        $this->assertFalse($listingIds->contains($sold->id));
        $this->assertSame(ListingStatus::Sold, $sold->status);
    }

    public function test_messages_are_comments_attached_to_a_listing(): void
    {
        $seller = User::factory()->create();
        $commenter = User::factory()->create();
        $animal = Animal::factory()->for($seller, 'owner')->create();
        $listing = Listing::factory()->for($animal, 'animal')->create();

        $message = Message::factory()->for($listing)->for($commenter, 'sender')->create([
            'body' => 'Is the animal still available?',
        ]);

        $this->assertTrue($message->listing->is($listing));
        $this->assertTrue($message->sender->is($commenter));
        $this->assertTrue($listing->messages->contains($message));
        $this->assertTrue($commenter->sentMessages->contains($message));
    }

    public function test_the_unread_scope_excludes_messages_that_have_been_read(): void
    {
        $unread = Message::factory()->create();
        $read = Message::factory()->read()->create();

        $messageIds = Message::unread()->pluck('id');

        $this->assertTrue($messageIds->contains($unread->id));
        $this->assertFalse($messageIds->contains($read->id));
    }

    public function test_deleting_an_animal_removes_its_activities_listing_photos_and_comments(): void
    {
        $animal = Animal::factory()->create();
        $activity = AnimalActivity::factory()->for($animal)->create();
        $listing = Listing::factory()->for($animal, 'animal')->create();
        $photo = ListingPhoto::factory()->for($listing)->create();
        $message = Message::factory()->for($listing)->create();

        $animal->delete();

        $this->assertModelMissing($activity);
        $this->assertModelMissing($listing);
        $this->assertModelMissing($photo);
        $this->assertModelMissing($message);
    }
}
