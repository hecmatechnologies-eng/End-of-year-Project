<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_with_basic_details_separate_from_farm_profile(): void
    {
        $response = $this->post('/register', [
            'name' => 'James Okello',
            'email_or_phone' => 'okello@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'okello@example.com')->firstOrFail();

        $this->assertSame('James Okello', $user->name);
        $this->assertSame('okello@example.com', $user->email);
        $this->assertNull($user->phone);
        $this->assertNull($user->farm_name);
        $this->assertNull($user->district);
        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_users_can_register_using_phone_number(): void
    {
        $response = $this->post('/register', [
            'name' => 'Grace Amoding',
            'email_or_phone' => '+256701234567',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('phone', '+256701234567')->firstOrFail();

        $this->assertSame('Grace Amoding', $user->name);
        $this->assertNull($user->email);
        $this->assertSame('+256701234567', $user->phone);
        $this->assertNull($user->farm_name);
    }

    public function test_registration_allows_optional_profile_details_if_provided(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Farmer',
            'email' => 'farmer@example.com',
            'phone' => '+256700000000',
            'farm_name' => 'Arapai Mixed Farm',
            'district' => 'Soroti',
            'village' => 'Arapai',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'farmer@example.com')->firstOrFail();

        $this->assertSame('Arapai Mixed Farm', $user->farm_name);
        $this->assertSame('+256700000000', $user->phone);
        $this->assertSame('Soroti', $user->district);
    }

    public function test_farm_name_is_not_required_to_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Farmer',
            'email_or_phone' => 'farmer2@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('users', [
            'name' => 'Test Farmer',
            'email' => 'farmer2@example.com',
            'farm_name' => null,
        ]);
    }

    public function test_registration_requires_email_or_phone(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Incomplete User',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors(['email_or_phone']);
        $this->assertGuest();
    }
}
