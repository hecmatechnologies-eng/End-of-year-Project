<?php

namespace Tests\Feature;

use App\Models\Animal;
use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnimalManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_animal_records(): void
    {
        $this->get(route('animals.index'))->assertRedirect(route('login'));
    }

    public function test_a_farmer_can_create_an_animal(): void
    {
        $farmer = User::factory()->create();

        $response = $this->actingAs($farmer)->post(route('animals.store'), [
            'tag_number' => 'tyli-0001',
            'name' => 'Nasi',
            'species' => 'cattle',
            'breed' => 'Zebu cross',
            'sex' => 'female',
            'date_of_birth' => now()->subYears(2)->format('Y-m-d'),
            'status' => 'alive',
            'notes' => 'A gentle heifer.',
        ]);

        $animal = Animal::where('tag_number', 'TYLI-0001')->firstOrFail();

        $response->assertRedirect(route('animals.show', $animal));
        $this->assertSame($farmer->id, $animal->user_id);
        $this->assertSame('Nasi', $animal->name);
        $this->assertSame('Zebu cross', $animal->breed);
        $this->assertSame('A gentle heifer.', $animal->notes);
    }

    public function test_a_farmer_can_update_their_own_animal(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create([
            'tag_number' => 'TYLI-1000',
        ]);

        $response = $this->actingAs($farmer)->patch(route('animals.update', $animal), [
            'tag_number' => 'TYLI-1001',
            'name' => 'Updated name',
            'species' => 'goat',
            'breed' => 'Galla',
            'sex' => 'male',
            'date_of_birth' => '2023-02-10',
            'status' => 'alive',
            'notes' => 'Updated notes.',
        ]);

        $response->assertRedirect(route('animals.show', $animal));

        $this->assertDatabaseHas('animals', [
            'id' => $animal->id,
            'tag_number' => 'TYLI-1001',
            'name' => 'Updated name',
            'species' => 'goat',
            'sex' => 'male',
        ]);
    }

    public function test_a_tag_number_must_be_unique_within_the_same_farm(): void
    {
        $farmer = User::factory()->create();
        Animal::factory()->for($farmer, 'owner')->create(['tag_number' => 'TYLI-2000']);

        $response = $this->actingAs($farmer)
            ->from(route('animals.create'))
            ->post(route('animals.store'), [
                'tag_number' => 'TYLI-2000',
                'species' => 'cattle',
                'sex' => 'female',
                'status' => 'alive',
            ]);

        $response->assertRedirect(route('animals.create'));
        $response->assertSessionHasErrors('tag_number');
        $this->assertDatabaseCount('animals', 1);
    }

    public function test_different_farmers_can_use_the_same_tag_number(): void
    {
        $farmerA = User::factory()->create();
        $farmerB = User::factory()->create();

        Animal::factory()->for($farmerA, 'owner')->create(['tag_number' => 'TAG-001']);

        $response = $this->actingAs($farmerB)
            ->post(route('animals.store'), [
                'tag_number' => 'TAG-001',
                'species' => 'cattle',
                'sex' => 'female',
                'status' => 'alive',
            ]);

        $animalB = Animal::where('user_id', $farmerB->id)->where('tag_number', 'TAG-001')->first();

        $this->assertNotNull($animalB);
        $response->assertRedirect(route('animals.show', $animalB));
        $this->assertStringContainsString('/me/animals/'.$animalB->id, route('animals.show', $animalB));
    }

    public function test_another_farmer_cannot_view_an_animal_record(): void
    {
        $owner = User::factory()->create();
        $otherFarmer = User::factory()->create();
        $animal = Animal::factory()->for($owner, 'owner')->create();

        $this->actingAs($otherFarmer)
            ->get(route('animals.show', $animal))
            ->assertForbidden();
    }

    public function test_another_farmer_cannot_update_or_delete_an_animal_record(): void
    {
        $owner = User::factory()->create();
        $otherFarmer = User::factory()->create();
        $animal = Animal::factory()->for($owner, 'owner')->create();

        $this->actingAs($otherFarmer)
            ->patch(route('animals.update', $animal), [
                'tag_number' => $animal->tag_number,
                'species' => $animal->species->value,
                'sex' => $animal->sex->value,
                'status' => $animal->status->value,
            ])
            ->assertForbidden();

        $this->actingAs($otherFarmer)
            ->delete(route('animals.destroy', $animal))
            ->assertForbidden();

        $this->assertDatabaseHas('animals', ['id' => $animal->id]);
    }

    public function test_deleting_an_animal_removes_its_listing_photos_and_stored_files(): void
    {
        Storage::fake('public');

        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();
        $listing = Listing::factory()->for($animal)->create();
        $photo = ListingPhoto::factory()->for($listing)->create([
            'path' => 'listings/to-delete.jpg',
        ]);

        Storage::disk('public')->put($photo->path, 'photo contents');

        $this->actingAs($farmer)
            ->delete(route('animals.destroy', $animal))
            ->assertRedirect(route('animals.index'));

        $this->assertDatabaseMissing('animals', ['id' => $animal->id]);
        $this->assertDatabaseMissing('listings', ['id' => $listing->id]);
        $this->assertDatabaseMissing('listing_photos', ['id' => $photo->id]);
        Storage::disk('public')->assertMissing($photo->path);
    }
}
