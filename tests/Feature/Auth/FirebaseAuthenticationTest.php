<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FirebaseAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_login_creates_a_user_with_first_and_last_name(): void
    {
        $response = $this->postJson(route('auth.firebase.google'), [
            'name' => 'Tharaka Saranga',
            'email' => 'tharaka@example.com',
        ]);

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
                'redirect' => route('home'),
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'tharaka@example.com',
            'first_name' => 'Tharaka',
            'last_name' => 'Saranga',
        ]);
        $this->assertAuthenticated();
    }

    public function test_google_login_uses_a_single_name_for_both_name_fields(): void
    {
        $response = $this->postJson(route('auth.firebase.google'), [
            'name' => 'Tharaka',
            'email' => 'tharaka@example.com',
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('users', [
            'email' => 'tharaka@example.com',
            'first_name' => 'Tharaka',
            'last_name' => 'Tharaka',
        ]);
    }
}
