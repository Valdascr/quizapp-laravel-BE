<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function user_can_register_and_login()
    {
        // Register
        $response = $this->postJson('/api/register', [
            'name' => 'Jonas',
            'email' => 'jonas@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(201);

        // Login
        $login = $this->postJson('/api/login', [
            'email' => 'jonas@example.com',
            'password' => 'password',
        ]);

        $login->assertStatus(200)
              ->assertJsonStructure(['user', 'token']);
    }
    #[Test]
    public function user_can_login_with_correct_credentials()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['user', 'token']);
    }
    #[Test]
    public function user_cannot_login_with_invalid_credentials()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'wrong@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(422);
    }
    #[Test]
    public function authenticated_user_can_access_protected_route() 
    {
        $user = User::factory()->create();

        $token = $user->createToken('api-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
                         ->getJson('/api/users/'.$user->id);

        $response->assertStatus(200)
                 ->assertJson([
                     'id' => $user->id,
                     'email' => $user->email,
                 ]);
    }
    #[Test]
    public function guest_cannot_access_protected_route()
    {
        $user = User::factory()->create();

        $response = $this->getJson('/api/users/'.$user->id);

        $response->assertStatus(401);
    }
}
