<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Answers;


class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $question = Question::create([
            'question' => 'What is the capital of Japan?',
            'category_id' => 1,
        ]);

        $question->answers()->createMany([
            ['answer_text' => 'Tokyo', 'is_correct' => true],
            ['answer_text' => 'London', 'is_correct' => false],
            ['answer_text' => 'Rome', 'is_correct' => false],
            ['answer_text' => 'Seoul', 'is_correct' => false],
        ]);
    }
}
