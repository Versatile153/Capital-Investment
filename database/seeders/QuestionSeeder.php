<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Question;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


public function run()
{
    $questions = [
        [
            'question' => 'What is the capital of Nigeria?',
            'answer' => 'Abuja',
            'options' => ['Abuja', 'Lagos', 'Kano', 'Port Harcourt'],
        ],
        [
            'question' => 'Who is the current president of the United States?',
            'answer' => 'Joe Biden',
            'options' => ['Joe Biden', 'Donald Trump', 'Barack Obama', 'George Bush'],
        ],
        [
            'question' => 'Which planet is known as the Red Planet?',
            'answer' => 'Mars',
            'options' => ['Mars', 'Venus', 'Saturn', 'Earth'],
        ],
        [
            'question' => 'What is the largest ocean on Earth?',
            'answer' => 'Pacific Ocean',
            'options' => ['Atlantic Ocean', 'Indian Ocean', 'Arctic Ocean', 'Pacific Ocean'],
        ],
        [
            'question' => 'Which continent is known as the “Dark Continent”?',
            'answer' => 'Africa',
            'options' => ['Asia', 'Africa', 'Europe', 'America'],
        ],
        [
            'question' => 'Who developed the theory of relativity?',
            'answer' => 'Albert Einstein',
            'options' => ['Isaac Newton', 'Albert Einstein', 'Nikolai Tesla', 'Galileo Galilei'],
        ],
        [
            'question' => 'What is the smallest country in the world?',
            'answer' => 'Vatican City',
            'options' => ['Monaco', 'Vatican City', 'San Marino', 'Liechtenstein'],
        ],
        [
            'question' => 'In which year did World War II end?',
            'answer' => '1945',
            'options' => ['1942', '1943', '1944', '1945'],
        ],
        [
            'question' => 'Which element has the chemical symbol "O"?',
            'answer' => 'Oxygen',
            'options' => ['Oxygen', 'Osmium', 'Ozone', 'Opium'],
        ],
        [
            'question' => 'What is the largest animal on Earth?',
            'answer' => 'Blue Whale',
            'options' => ['Elephant', 'Giraffe', 'Blue Whale', 'Shark'],
        ],
        [
            'question' => 'Which country is known as the Land of the Rising Sun?',
            'answer' => 'Japan',
            'options' => ['China', 'South Korea', 'Japan', 'India'],
        ],
        [
            'question' => 'What is the most widely spoken language in the world?',
            'answer' => 'English',
            'options' => ['Mandarin', 'English', 'Spanish', 'Hindi'],
        ],
        [
            'question' => 'What is the capital city of France?',
            'answer' => 'Paris',
            'options' => ['Paris', 'London', 'Rome', 'Berlin'],
        ],
        [
            'question' => 'What is the hardest natural substance on Earth?',
            'answer' => 'Diamond',
            'options' => ['Gold', 'Diamond', 'Iron', 'Platinum'],
        ],
        [
            'question' => 'Which instrument is used to measure temperature?',
            'answer' => 'Thermometer',
            'options' => ['Barometer', 'Thermometer', 'Micrometer', 'Altimeter'],
        ],
        [
            'question' => 'What is the tallest mountain in the world?',
            'answer' => 'Mount Everest',
            'options' => ['K2', 'Mount Everest', 'Kangchenjunga', 'Makalu'],
        ],
        [
            'question' => 'Who painted the Mona Lisa?',
            'answer' => 'Leonardo da Vinci',
            'options' => ['Pablo Picasso', 'Vincent van Gogh', 'Leonardo da Vinci', 'Claude Monet'],
        ],
        [
            'question' => 'Which country is the largest by land area?',
            'answer' => 'Russia',
            'options' => ['China', 'United States', 'Canada', 'Russia'],
        ],
        [
            'question' => 'What is the largest organ in the human body?',
            'answer' => 'Skin',
            'options' => ['Heart', 'Brain', 'Lungs', 'Skin'],
        ],
        [
            'question' => 'What is the main ingredient in guacamole?',
            'answer' => 'Avocado',
            'options' => ['Tomato', 'Avocado', 'Lemon', 'Cucumber'],
        ],
        [
            'question' => 'In which country did the Olympic Games originate?',
            'answer' => 'Greece',
            'options' => ['Greece', 'Egypt', 'Rome', 'France'],
        ],
        [
            'question' => 'What is the currency of Japan?',
            'answer' => 'Yen',
            'options' => ['Yuan', 'Yen', 'Won', 'Ringgit'],
        ],
        [
            'question' => 'Who was the first man to step on the Moon?',
            'answer' => 'Neil Armstrong',
            'options' => ['Yuri Gagarin', 'Neil Armstrong', 'Buzz Aldrin', 'John Glenn'],
        ],
        // Add more questions as necessary
    ];

    foreach ($questions as $question) {
        Question::create($question);
    }
}

}
