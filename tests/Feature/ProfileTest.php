<?php

namespace Tests\Feature;

use App\Models\Animal;
use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test Farmer',
                'email' => 'test@example.com',
                'phone' => '+256711111111',
                'farm_name' => 'Updated Farm',
                'district' => 'Kumi',
                'village' => 'Ongino',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test Farmer', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertSame('+256711111111', $user->phone);
        $this->assertSame('Updated Farm', $user->farm_name);
        $this->assertSame('Kumi', $user->district);
        $this->assertSame('Ongino', $user->village);
        $this->assertNull($user->email_verified_at);
    }

    public function test_a_user_who_registered_without_farm_profile_can_complete_their_profile(): void
    {
        $user = User::factory()->create([
            'farm_name' => null,
            'district' => null,
            'village' => null,
        ]);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => '+256777888999',
                'farm_name' => 'Arapai Organic Farm',
                'district' => 'Soroti',
                'village' => 'Arapai Ward',
            ]);

        $response->assertSessionHasNoErrors()->assertRedirect('/profile');

        $user->refresh();
        $this->assertSame('Arapai Organic Farm', $user->farm_name);
        $this->assertSame('Soroti', $user->district);
        $this->assertSame('Arapai Ward', $user->village);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test Farmer',
                'email' => $user->email,
                'phone' => $user->phone,
                'farm_name' => $user->farm_name,
                'district' => $user->district,
                'village' => $user->village,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_deleting_an_account_removes_the_farm_records_and_listing_photos(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $animal = Animal::factory()->for($user, 'owner')->create();
        $listing = Listing::factory()->for($animal)->create();
        $photo = ListingPhoto::factory()->for($listing)->create([
            'path' => 'listings/account-deletion.jpg',
        ]);

        Storage::disk('public')->put($photo->path, 'photo contents');

        $this->actingAs($user)
            ->delete('/profile', ['password' => 'password'])
            ->assertRedirect('/');

        $this->assertDatabaseMissing('animals', ['id' => $animal->id]);
        $this->assertDatabaseMissing('listings', ['id' => $listing->id]);
        $this->assertDatabaseMissing('listing_photos', ['id' => $photo->id]);
        Storage::disk('public')->assertMissing($photo->path);
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
