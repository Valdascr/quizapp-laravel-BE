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
    'question' => 'Who was the first President of the United States?',
    'category_id' => 1,
    ]);

    $q1->answers()->createMany([
        ['answer_text' => 'John Adams', 'is_correct' => false],
        ['answer_text' => 'George Washington', 'is_correct' => true],
        ['answer_text' => 'Abraham Lincoln', 'is_correct' => false],
        ['answer_text' => 'Thomas Jefferson', 'is_correct' => false],
    ]);

    $q2 = Question::create([
        'question' => 'In what year did World War II end?',
        'category_id' => 1,
    ]);

    $q2->answers()->createMany([
        ['answer_text' => '1939', 'is_correct' => false],
        ['answer_text' => '1940', 'is_correct' => false],
        ['answer_text' => '1950', 'is_correct' => false],
        ['answer_text' => '1945', 'is_correct' => true],
    ]);

    $q3 = Question::create([
        'question' => 'Who discovered America in 1492?',
        'category_id' => 1,
    ]);

    $q3->answers()->createMany([
        ['answer_text' => 'Vasco da Gama', 'is_correct' => false],
        ['answer_text' => 'Christopher Columbus', 'is_correct' => true],
        ['answer_text' => 'Leif Erikson', 'is_correct' => false],
        ['answer_text' => 'Amerigo Vespucci', 'is_correct' => false],
    ]);

    $q4 = Question::create([
        'question' => 'What wall fell in 1989?',
        'category_id' => 1,
    ]);

    $q4->answers()->createMany([
        ['answer_text' => 'Great Wall', 'is_correct' => false],
        ['answer_text' => 'Iron Curtain', 'is_correct' => false],
        ['answer_text' => 'Berlin Wall', 'is_correct' => true],
        ['answer_text' => 'Western Wall', 'is_correct' => false],
    ]);

    $q5 = Question::create([
        'question' => 'Which empire built the Colosseum?',
        'category_id' => 1,
    ]);

    $q5->answers()->createMany([
        ['answer_text' => 'Greek Empire', 'is_correct' => false],
        ['answer_text' => 'Ottoman Empire', 'is_correct' => false],
        ['answer_text' => 'Mongol Empire', 'is_correct' => false],
        ['answer_text' => 'Roman Empire', 'is_correct' => true],
    ]);
    $q6 = Question::create([
    'question' => 'What is the chemical symbol for water?',
    'category_id' => 2,
]);

    $q6->answers()->createMany([
        ['answer_text' => 'O₂', 'is_correct' => false],
        ['answer_text' => 'CO₂', 'is_correct' => false],
        ['answer_text' => 'H₂O', 'is_correct' => true],
        ['answer_text' => 'H₂', 'is_correct' => false],
    ]);

    $q7 = Question::create([
        'question' => 'What planet is known as the Red Planet?',
        'category_id' => 2,
    ]);

    $q7->answers()->createMany([
        ['answer_text' => 'Venus', 'is_correct' => false],
        ['answer_text' => 'Jupiter', 'is_correct' => false],
        ['answer_text' => 'Saturn', 'is_correct' => false],
        ['answer_text' => 'Mars', 'is_correct' => true],
    ]);

    $q8 = Question::create([
        'question' => 'What gas do plants absorb from the air?',
        'category_id' => 2,
    ]);

    $q8->answers()->createMany([
        ['answer_text' => 'Carbon Dioxide', 'is_correct' => true],
        ['answer_text' => 'Oxygen', 'is_correct' => false],
        ['answer_text' => 'Nitrogen', 'is_correct' => false],
        ['answer_text' => 'Hydrogen', 'is_correct' => false],
    ]);

    $q9 = Question::create([
        'question' => 'Which organ pumps blood through the body?',
        'category_id' => 2,
    ]);

    $q9->answers()->createMany([
        ['answer_text' => 'Lungs', 'is_correct' => false],
        ['answer_text' => 'Heart', 'is_correct' => true],
        ['answer_text' => 'Liver', 'is_correct' => false],
        ['answer_text' => 'Kidney', 'is_correct' => false],
    ]);

    $q10 = Question::create([
        'question' => 'How many states of matter are commonly known?',
        'category_id' => 2,
    ]);

    $q10->answers()->createMany([
        ['answer_text' => 'Three', 'is_correct' => false],
        ['answer_text' => 'Four', 'is_correct' => true],
        ['answer_text' => 'Five', 'is_correct' => false],
        ['answer_text' => 'Two', 'is_correct' => false],
    ]);
    $q11 = Question::create([
    'question' => 'What is 12 × 8?',
    'category_id' => 3,
]);
    $q11->answers()->createMany([
        ['answer_text' => '96', 'is_correct' => true],
        ['answer_text' => '88', 'is_correct' => false],
        ['answer_text' => '108', 'is_correct' => false],
        ['answer_text' => '112', 'is_correct' => false],
    ]);

    $q12 = Question::create([
        'question' => 'What is the square root of 81?',
        'category_id' => 3,
    ]);

    $q12->answers()->createMany([
        ['answer_text' => '9', 'is_correct' => true],
        ['answer_text' => '8', 'is_correct' => false],
        ['answer_text' => '7', 'is_correct' => false],
        ['answer_text' => '6', 'is_correct' => false],
    ]);

    $q13 = Question::create([
        'question' => 'What is π (pi) rounded to two decimals?',
        'category_id' => 3,
    ]);

    $q13->answers()->createMany([
        ['answer_text' => '3.14', 'is_correct' => true],
        ['answer_text' => '3.41', 'is_correct' => false],
        ['answer_text' => '3.13', 'is_correct' => false],
        ['answer_text' => '3.15', 'is_correct' => false],
    ]);

    $q14 = Question::create([
        'question' => 'What is 100 ÷ 4?',
        'category_id' => 3,
    ]);

    $q14->answers()->createMany([
        ['answer_text' => '25', 'is_correct' => true],
        ['answer_text' => '20', 'is_correct' => false],
        ['answer_text' => '40', 'is_correct' => false],
        ['answer_text' => '22', 'is_correct' => false],
    ]);

    $q15 = Question::create([
        'question' => 'Which of these is a prime number?',
        'category_id' => 3,
    ]);

    $q15->answers()->createMany([
        ['answer_text' => '13', 'is_correct' => true],
        ['answer_text' => '10', 'is_correct' => false],
        ['answer_text' => '20', 'is_correct' => false],
        ['answer_text' => '1', 'is_correct' => false],
    ]);
    $q16 = Question::create([
    'question' => 'What is the largest continent?',
    'category_id' => 4,
    ]);

    $q16->answers()->createMany([
        ['answer_text' => 'Asia', 'is_correct' => true],
        ['answer_text' => 'Africa', 'is_correct' => false],
        ['answer_text' => 'Europe', 'is_correct' => false],
        ['answer_text' => 'Australia', 'is_correct' => false],
    ]);

    $q17 = Question::create([
        'question' => 'Which country has the largest population?',
        'category_id' => 4,
    ]);

    $q17->answers()->createMany([
        ['answer_text' => 'China', 'is_correct' => false],
        ['answer_text' => 'India', 'is_correct' => true],
        ['answer_text' => 'USA', 'is_correct' => false],
        ['answer_text' => 'Russia', 'is_correct' => false],
    ]);

    $q18 = Question::create([
        'question' => 'Which is the largest desert?',
        'category_id' => 4,
    ]);

    $q18->answers()->createMany([
        ['answer_text' => 'Gobi', 'is_correct' => false],
        ['answer_text' => 'Kalahari', 'is_correct' => false],
        ['answer_text' => 'Sahara', 'is_correct' => true],
        ['answer_text' => 'Mojave', 'is_correct' => false],
    ]);

    $q19 = Question::create([
        'question' => 'Which ocean is the deepest?',
        'category_id' => 4,
    ]);

    $q19->answers()->createMany([
        ['answer_text' => 'Atlantic Ocean', 'is_correct' => false],
        ['answer_text' => 'Indian Ocean', 'is_correct' => false],
        ['answer_text' => 'Arctic Ocean', 'is_correct' => false],
        ['answer_text' => 'Pacific Ocean', 'is_correct' => true],
    ]);

    $q20 = Question::create([
        'question' => 'What is the capital of Canada?',
        'category_id' => 4,
    ]);

    $q20->answers()->createMany([
        ['answer_text' => 'Toronto', 'is_correct' => false],
        ['answer_text' => 'Vancouver', 'is_correct' => false],
        ['answer_text' => 'Ottawa', 'is_correct' => true],
        ['answer_text' => 'Montreal', 'is_correct' => false],
    ]);
    $q21 = Question::create([
    'question' => 'Who painted the Mona Lisa?',
    'category_id' => 5,
    ]);

    $q21->answers()->createMany([
        ['answer_text' => 'Vincent van Gogh', 'is_correct' => false],
        ['answer_text' => 'Leonardo da Vinci', 'is_correct' => true],
        ['answer_text' => 'Pablo Picasso', 'is_correct' => false],
        ['answer_text' => 'Michelangelo', 'is_correct' => false],
    ]);

    $q22 = Question::create([
        'question' => 'Which artist is known for painting sunflowers?',
        'category_id' => 5,
    ]);

    $q22->answers()->createMany([
        ['answer_text' => 'Vincent van Gogh', 'is_correct' => true],
        ['answer_text' => 'Claude Monet', 'is_correct' => false],
        ['answer_text' => 'Frida Kahlo', 'is_correct' => false],
        ['answer_text' => 'Andy Warhol', 'is_correct' => false],
    ]);

    $q23 = Question::create([
        'question' => 'What is Salvador Dalí’s art style?',
        'category_id' => 5,
    ]);

    $q23->answers()->createMany([
        ['answer_text' => 'Cubism', 'is_correct' => false],
        ['answer_text' => 'Baroque', 'is_correct' => false],
        ['answer_text' => 'Surrealism', 'is_correct' => true],
        ['answer_text' => 'Realism', 'is_correct' => false],
    ]);

    $q24 = Question::create([
        'question' => 'Which material is used in watercolor painting?',
        'category_id' => 5,
    ]);

    $q24->answers()->createMany([
        ['answer_text' => 'Oil', 'is_correct' => false],
        ['answer_text' => 'Acrylic', 'is_correct' => false],
        ['answer_text' => 'Ink', 'is_correct' => false],
        ['answer_text' => 'Water', 'is_correct' => true],
    ]);

    $q25 = Question::create([
        'question' => 'Which ancient structure is found in Athens?',
        'category_id' => 5,
    ]);

    $q25->answers()->createMany([
        ['answer_text' => 'The Thinker', 'is_correct' => false],
        ['answer_text' => 'The Parthenon', 'is_correct' => true],
        ['answer_text' => 'David', 'is_correct' => false],
        ['answer_text' => 'Venus de Milo', 'is_correct' => false],
    ]);
    $q26 = Question::create([
    'question' => 'Who developed the theory of relativity?',
    'category_id' => 6,
    ]);

    $q26->answers()->createMany([
        ['answer_text' => 'Isaac Newton', 'is_correct' => false],
        ['answer_text' => 'Galileo Galilei', 'is_correct' => false],
        ['answer_text' => 'Albert Einstein', 'is_correct' => true],
        ['answer_text' => 'Nikola Tesla', 'is_correct' => false],
    ]);

    $q27 = Question::create([
        'question' => 'What is the unit of force?',
        'category_id' => 6,
    ]);

    $q27->answers()->createMany([
        ['answer_text' => 'Newton', 'is_correct' => true],
        ['answer_text' => 'Joule', 'is_correct' => false],
        ['answer_text' => 'Watt', 'is_correct' => false],
        ['answer_text' => 'Pascal', 'is_correct' => false],
    ]);

    $q28 = Question::create([
        'question' => 'What does a voltmeter measure?',
        'category_id' => 6,
    ]);

    $q28->answers()->createMany([
        ['answer_text' => 'Current', 'is_correct' => false],
        ['answer_text' => 'Resistance', 'is_correct' => false],
        ['answer_text' => 'Voltage', 'is_correct' => true],
        ['answer_text' => 'Frequency', 'is_correct' => false],
    ]);

    $q29 = Question::create([
        'question' => 'What is the speed of light?',
        'category_id' => 6,
    ]);

    $q29->answers()->createMany([
        ['answer_text' => '300,000 m/s', 'is_correct' => false],
        ['answer_text' => '150,000,000 m/s', 'is_correct' => false],
        ['answer_text' => '299,792,458 m/s', 'is_correct' => true],
        ['answer_text' => '1,080,000,000 km/h', 'is_correct' => false],
    ]);

    $q30 = Question::create([
        'question' => 'What is the center of an atom called?',
        'category_id' => 6,
    ]);

    $q30->answers()->createMany([
        ['answer_text' => 'Proton', 'is_correct' => false],
        ['answer_text' => 'Electron', 'is_correct' => false],
        ['answer_text' => 'Neutron', 'is_correct' => false],
        ['answer_text' => 'Nucleus', 'is_correct' => true],
    ]);
    }
}
