<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;
use App\Models\User;
use App\Models\Category;



class ResultTest extends TestCase
{
        use RefreshDatabase;

    #[Test]
        public function authenticated_user_can_save_quiz_result()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/results', [
            'category_id' => $category->id,
            'score' => 4,
            'total' => 5,
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['score' => 4]);

        $this->assertDatabaseHas('quiz_results', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'score' => 4,
        ]);
    }
    #[Test]
    public function guest_cannot_save_result()
    {
        $response = $this->postJson('/api/results', [
            'category_id' => 1,
            'score' => 3,
            'total' => 5,
        ]);

        $response->assertStatus(401);
    }
    #[Test]
    public function result_is_stored_in_quiz_results_table()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $token = $user->createToken('api-token')->plainTextToken;

        $payload = [
            'category_id' => $category->id,
            'score' => 4,
            'total' => 5,
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('/api/results', $payload);

        $response->assertStatus(201);

        $this->assertDatabaseHas('quiz_results', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'score' => 4,
            'total' => 5,
        ]);
    }
}
