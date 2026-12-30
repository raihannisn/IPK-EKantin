<?php

namespace Tests\Feature\Auth;

use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        Role::firstOrCreate(
            ['slug' => 'pembeli'],
            [
                'name' => 'Pembeli',
                'description' => 'Melihat menu, mengelola keranjang, dan membuat pesanan',
                'is_active' => true,
            ]
        );

        $response = $this->post('/register', [
            'name' => 'Test User',
            'username' => 'testuser01',
            'phone' => '081234567890',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('pembeli.dashboard', absolute: false));
    }
}