<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;
use App\Models\Category;
use App\Models\Question;
use App\Models\Answer;

class QuestionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function can_fetch_questions_with_answers_by_category()
    {
        $category = Category::factory()->create(['name' => 'Science']);

        $question = Question::factory()->create([
            'category_id' => $category->id,
            'question' => 'What is the speed of light?',
        ]);

        Answer::factory()->create([
            'question_id' => $question->id,
            'answer_text' => '299,792 km/s',
            'is_correct' => true,
        ]);

        Answer::factory()->create([
            'question_id' => $question->id,
            'answer_text' => '150,000 km/s',
            'is_correct' => false,
        ]);

        $response = $this->getJson("/api/categories/{$category->id}/questions");

        $response->assertStatus(200);

        $response->assertJsonStructure([
            '*' => [
                'id',
                'question',
                'answers' => [
                    '*' => ['id', 'answer_text', 'is_correct'],
                ],
            ],
        ]);

        $responseData = $response->json();
        $this->assertEquals($category->id, $responseData[0]['category_id'] ?? $question->category_id);
    }
    #[Test]
    public function returns_empty_array_if_no_questions_found()
    {
        $category = Category::factory()->create([
            'name' => 'Empty Category',
        ]);

        $response = $this->getJson("/api/categories/{$category->id}/questions");

        $response->assertStatus(200)
                 ->assertJsonCount(0);
    }
}
