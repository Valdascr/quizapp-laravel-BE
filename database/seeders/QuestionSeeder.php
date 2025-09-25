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
        $q1 = Question::create([
            'question' => 'What is the capital of Japan?',
            'category_id' => 1,
        ]);

        $q1->answers()->createMany([
            ['answer_text' => 'London', 'is_correct' => false],
            ['answer_text' => 'Rome', 'is_correct' => false],
            ['answer_text' => 'Tokyo', 'is_correct' => true],
            ['answer_text' => 'Seoul', 'is_correct' => false],
        ]);

        $q2 = Question::create([
        'question' => 'Which continent is the Sahara Desert located in?',
        'category_id' => 2,
        ]);
        $q2->answers()->createMany([
            ['answer_text' => 'Asia', 'is_correct' => false],
            ['answer_text' => 'Australia', 'is_correct' => false],
            ['answer_text' => 'South America', 'is_correct' => false],
            ['answer_text' => 'Africa', 'is_correct' => true],
        ]);
        $q3 = Question::create([
        'question' => 'What is the longest river in the world?',
        'category_id' => 3,
        ]);
        $q3->answers()->createMany([
            ['answer_text' => 'Amazon', 'is_correct' => false],
            ['answer_text' => 'Nile', 'is_correct' => true],
            ['answer_text' => 'Yangtze', 'is_correct' => false],
            ['answer_text' => 'Mississippi', 'is_correct' => false],
        ]);
        $q4 = Question::create([
        'question' => 'Which country has the most islands in the world?',
        'category_id' => 4,
        ]);
        $q4->answers()->createMany([
            ['answer_text' => 'Sweden', 'is_correct' => true],
            ['answer_text' => 'Indonesia', 'is_correct' => false],
            ['answer_text' => 'Philippines', 'is_correct' => false],
            ['answer_text' => 'Canada', 'is_correct' => false],
        ]);
    }
}
