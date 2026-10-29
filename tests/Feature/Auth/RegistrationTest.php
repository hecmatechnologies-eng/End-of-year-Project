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

    public function test_new_farmers_can_register(): void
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
        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_a_farm_name_is_required_to_register(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Test Farmer',
            'email' => 'farmer@example.com',
            'phone' => '+256700000000',
            'district' => 'Soroti',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('farm_name');
        $this->assertGuest();
    }
}
