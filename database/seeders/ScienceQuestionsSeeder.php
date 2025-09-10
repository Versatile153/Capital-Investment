<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Science; // Ensure you are importing the Science model correctly

class ScienceQuestionsSeeder extends Seeder
{
    public function run()
    {
        $url = 'https://opentdb.com/api.php?amount=500&category=17&type=multiple';
        $response = file_get_contents($url);
        $data = json_decode($response, true);

        foreach ($data['results'] as $question) {
            Science::create([
                'question' => $question['question'],
                'answer' => $question['correct_answer'],
                'options' => json_encode($question['incorrect_answers']),
            ]);
        }
    }
}
