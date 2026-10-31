<?php

namespace Tests\Feature;

use App\Enums\AnimalStatus;
use App\Enums\ListingStatus;
use App\Models\Animal;
use App\Models\AnimalActivity;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnimalActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_farmer_can_record_a_vaccination_for_their_animal(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();

        $response = $this->actingAs($farmer)->post(route('animals.activities.store', $animal), [
            'type' => 'vaccination',
            'occurred_on' => now()->subDay()->format('Y-m-d'),
            'notes' => 'Annual vaccination.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('animal_activities', [
            'animal_id' => $animal->id,
            'user_id' => $farmer->id,
            'type' => 'vaccination',
            'notes' => 'Annual vaccination.',
        ]);
    }

    public function test_a_treatment_cost_can_be_recorded_with_the_activity(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();

        $this->actingAs($farmer)->post(route('animals.activities.store', $animal), [
            'type' => 'treatment',
            'occurred_on' => now()->subDay()->format('Y-m-d'),
            'amount' => 15000,
            'notes' => 'Treated a mild infection.',
        ])->assertRedirect();

        $this->assertDatabaseHas('animal_activities', [
            'animal_id' => $animal->id,
            'type' => 'treatment',
            'amount' => 15000,
        ]);
    }

    public function test_recording_a_sale_marks_the_animal_and_its_listing_as_sold(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();
        $listing = Listing::factory()->for($animal)->create();
        $saleDate = now()->subDays(3)->format('Y-m-d');

        $response = $this->actingAs($farmer)->post(route('animals.activities.store', $animal), [
            'type' => 'sale',
            'occurred_on' => $saleDate,
            'amount' => 900000,
            'notes' => 'Sold at the farm gate.',
        ]);

        $response->assertRedirect();

        $animal->refresh();
        $listing->refresh();

        $this->assertSame(AnimalStatus::Sold, $animal->status);
        $this->assertSame(ListingStatus::Sold, $listing->status);
        $this->assertSame($saleDate, $listing->sold_at->toDateString());
        $this->assertDatabaseHas('animal_activities', [
            'animal_id' => $animal->id,
            'type' => 'sale',
            'amount' => 900000,
        ]);
    }

    public function test_a_sale_amount_is_required_for_a_sale_activity(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();

        $response = $this->actingAs($farmer)
            ->from(route('animals.show', $animal))
            ->post(route('animals.activities.store', $animal), [
                'type' => 'sale',
                'occurred_on' => now()->format('Y-m-d'),
            ]);

        $response->assertRedirect(route('animals.show', $animal));
        $response->assertSessionHasErrors('amount');
        $this->assertDatabaseCount('animal_activities', 0);
    }

    public function test_activities_cannot_be_recorded_for_a_sold_animal(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create([
            'status' => AnimalStatus::Sold,
        ]);

        $response = $this->actingAs($farmer)
            ->from(route('animals.show', $animal))
            ->post(route('animals.activities.store', $animal), [
                'type' => 'treatment',
                'occurred_on' => now()->format('Y-m-d'),
            ]);

        $response->assertRedirect(route('animals.show', $animal));
        $response->assertSessionHasErrors('type');
        $this->assertDatabaseCount('animal_activities', 0);
    }

    public function test_a_farmer_cannot_record_an_activity_for_another_farmers_animal(): void
    {
        $owner = User::factory()->create();
        $otherFarmer = User::factory()->create();
        $animal = Animal::factory()->for($owner, 'owner')->create();

        $this->actingAs($otherFarmer)
            ->post(route('animals.activities.store', $animal), [
                'type' => 'vaccination',
                'occurred_on' => now()->format('Y-m-d'),
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('animal_activities', 0);
    }

    public function test_deleting_a_sale_reopens_the_animal_and_its_listing(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create([
            'status' => AnimalStatus::Sold,
        ]);
        $listing = Listing::factory()->sold()->for($animal)->create();
        $sale = AnimalActivity::factory()->sale()->for($animal)->for($farmer, 'recordedBy')->create();

        $this->actingAs($farmer)
            ->delete(route('animals.activities.destroy', [$animal, $sale]))
            ->assertRedirect();

        $this->assertDatabaseMissing('animal_activities', ['id' => $sale->id]);
        $this->assertSame(AnimalStatus::Alive, $animal->refresh()->status);
        $this->assertSame(ListingStatus::Active, $listing->refresh()->status);
        $this->assertNull($listing->sold_at);
    }

    public function test_a_farmer_can_record_a_vaccination_with_clinical_specifications_and_next_booster_date(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();

        $occurredOn = now()->subDays(2)->format('Y-m-d');
        $nextDue = now()->addMonths(6)->format('Y-m-d');

        $response = $this->actingAs($farmer)->post(route('animals.activities.store', $animal), [
            'type' => 'vaccination',
            'occurred_on' => $occurredOn,
            'disease' => 'Foot-and-Mouth Disease (FMD)',
            'drug_administered' => 'Aftovaxpur',
            'dosage' => '2ml Subcutaneous',
            'next_due_date' => $nextDue,
            'administered_by' => 'Dr. Opio (District Vet Officer)',
            'batch_number' => 'LOT-2026-FMD-09',
            'notes' => 'Routine biannual herd protection.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('animal_activities', [
            'animal_id' => $animal->id,
            'user_id' => $farmer->id,
            'type' => 'vaccination',
            'disease' => 'Foot-and-Mouth Disease (FMD)',
            'drug_administered' => 'Aftovaxpur',
            'dosage' => '2ml Subcutaneous',
            'administered_by' => 'Dr. Opio (District Vet Officer)',
            'batch_number' => 'LOT-2026-FMD-09',
        ]);

        /** @var AnimalActivity $activity */
        $activity = AnimalActivity::where('animal_id', $animal->id)->first();
        $this->assertSame($nextDue, $activity->next_due_date->toDateString());
        $this->assertFalse($activity->isOverdue());
        $this->assertFalse($activity->isDueSoon(14));
        $this->assertCount(1, AnimalActivity::upcomingDue(200)->get());
    }
}
