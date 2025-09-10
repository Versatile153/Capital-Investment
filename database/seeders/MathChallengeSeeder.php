<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MathChallengeSeeder extends Seeder
{
    public function run()
    {
        // Generate 500 math challenge questions
        $questions = [];

        for ($i = 1; $i <= 500; $i++) {
            // Generate a simple math question (addition or multiplication)
            $num1 = rand(1, 100);
            $num2 = rand(1, 100);
            $operation = rand(1, 2) == 1 ? '+' : '*';
            $question = "{$num1} {$operation} {$num2}";
            $answer = $operation == '+' ? $num1 + $num2 : $num1 * $num2;

            // Generate options (correct answer + 3 random options)
            $options = [$answer];
            while (count($options) < 4) {
                $randomOption = rand($answer - 10, $answer + 10);
                if (!in_array($randomOption, $options)) {
                    $options[] = $randomOption;
                }
            }

            // Shuffle options
            shuffle($options);

            // Prepare the question data
            $questions[] = [
                'question' => $question,
                'answer' => $answer,
                'options' => json_encode($options),
            ];
        }

        // Insert the generated questions into the database
        DB::table('math_challenges')->insert($questions);
    }
}

