<?php

namespace Tests\Feature;

use App\Enums\ActivityType;
use App\Models\Animal;
use App\Models\AnimalActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FarmActivityModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_when_visiting_activities(): void
    {
        $this->get(route('activities.index'))->assertRedirect(route('login'));
    }

    public function test_a_farmer_can_view_the_farm_activities_ledger(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create(['tag_number' => 'TYLI-100']);

        AnimalActivity::factory()->vaccination()->for($animal)->for($farmer, 'recordedBy')->create();
        AnimalActivity::factory()->treatment()->for($animal)->for($farmer, 'recordedBy')->create();

        $response = $this->actingAs($farmer)->get(route('activities.index'));

        $response->assertOk();
        $response->assertSee('Farm Activities Ledger');
        $response->assertSee('TYLI-100');
        $response->assertSee('Vaccinations');
    }

    public function test_activities_can_be_filtered_by_type(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();

        AnimalActivity::factory()->vaccination()->for($animal)->for($farmer, 'recordedBy')->create([
            'disease' => 'Foot-and-Mouth Disease (FMD)',
        ]);
        AnimalActivity::factory()->treatment()->for($animal)->for($farmer, 'recordedBy')->create([
            'disease' => 'East Coast Fever (ECF)',
        ]);

        $response = $this->actingAs($farmer)->get(route('activities.index', ['type' => 'vaccination']));

        $response->assertOk();
        $response->assertSee('Foot-and-Mouth Disease (FMD)');
        $response->assertDontSee('East Coast Fever (ECF)');
    }

    public function test_activities_can_be_filtered_by_search_term(): void
    {
        $farmer = User::factory()->create();
        $animalA = Animal::factory()->for($farmer, 'owner')->create(['tag_number' => 'SPECIAL-99']);
        $animalB = Animal::factory()->for($farmer, 'owner')->create(['tag_number' => 'OTHER-01']);

        AnimalActivity::factory()->vaccination()->for($animalA)->for($farmer, 'recordedBy')->create();
        AnimalActivity::factory()->vaccination()->for($animalB)->for($farmer, 'recordedBy')->create();

        $response = $this->actingAs($farmer)->get(route('activities.index', ['search' => 'SPECIAL-99']));

        $response->assertOk();
        $response->assertSee('SPECIAL-99');
        $activities = $response->viewData('activities');
        $this->assertTrue($activities->pluck('animal.tag_number')->contains('SPECIAL-99'));
        $this->assertFalse($activities->pluck('animal.tag_number')->contains('OTHER-01'));
    }

    public function test_a_farmer_can_record_an_activity_directly_from_the_global_ledger(): void
    {
        $farmer = User::factory()->create();
        $animal = Animal::factory()->for($farmer, 'owner')->create();

        $response = $this->actingAs($farmer)->post(route('activities.store'), [
            'animal_id' => $animal->id,
            'type' => 'vaccination',
            'occurred_on' => now()->format('Y-m-d'),
            'disease' => 'Blackleg',
            'drug_administered' => 'Blanthrax',
            'dosage' => '2ml Subcut.',
            'next_due_date' => now()->addMonths(6)->format('Y-m-d'),
            'administered_by' => 'Dr. Opio',
            'notes' => 'Logged from global farm ledger.',
        ]);

        $response->assertRedirect(route('activities.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('animal_activities', [
            'animal_id' => $animal->id,
            'user_id' => $farmer->id,
            'type' => ActivityType::Vaccination->value,
            'disease' => 'Blackleg',
            'drug_administered' => 'Blanthrax',
        ]);
    }

    public function test_a_farmer_cannot_view_another_farmers_activities(): void
    {
        $farmerA = User::factory()->create();
        $farmerB = User::factory()->create();

        $animalB = Animal::factory()->for($farmerB, 'owner')->create(['tag_number' => 'SECRET-B-TAG']);
        AnimalActivity::factory()->vaccination()->for($animalB)->for($farmerB, 'recordedBy')->create();

        $response = $this->actingAs($farmerA)->get(route('activities.index'));

        $response->assertOk();
        $response->assertDontSee('SECRET-B-TAG');
    }

    public function test_a_farmer_can_record_and_view_a_farm_maintenance_activity_without_an_animal(): void
    {
        $farmer = User::factory()->create();

        $response = $this->actingAs($farmer)->post(route('activities.store'), [
            'type' => ActivityType::FarmMaintenance->value,
            'occurred_on' => now()->format('Y-m-d'),
            'administered_by' => 'Okello Maintenance Crew',
            'next_due_date' => now()->addMonths(2)->format('Y-m-d'),
            'amount' => 120000,
            'metadata' => [
                'category' => 'Fence & Paddock Repair',
                'location' => 'East Paddock',
                'materials' => 'Barbed wire and treated posts',
            ],
            'notes' => 'Replaced broken fence posts along the eastern boundary.',
        ]);

        $response->assertRedirect(route('activities.index'));
        $response->assertSessionHas('status');

        $activity = AnimalActivity::query()->where('type', ActivityType::FarmMaintenance->value)->first();
        $this->assertNotNull($activity);
        $this->assertNull($activity->animal_id);
        $this->assertSame('Fence & Paddock Repair', $activity->metadata['category']);
        $this->assertSame('East Paddock', $activity->metadata['location']);

        $ledger = $this->actingAs($farmer)->get(route('activities.index'));
        $ledger->assertOk();
        $ledger->assertSee('Farm-wide');
        $ledger->assertSee('Fence &amp; Paddock Repair', false);
        $ledger->assertSee('East Paddock');
        $ledger->assertSee('Barbed wire and treated posts');
    }
}
