<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use Illuminate\Support\Facades\DB;


class TriviaQuestionsSeeder extends Seeder
{
    public function run()
    {
        // Step 1: Remove all existing questions
        DB::table('questions')->delete(); // This will remove all questions

        // Step 2: Insert 500 random trivia questions
        $triviaQuestions = [
            [
                'question' => 'Who was the first President of the United States?',
                'answer' => 'George Washington',
                'options' => json_encode(['George Washington', 'Abraham Lincoln', 'Thomas Jefferson', 'John Adams'])
            ],
            [
                'question' => 'What is the capital of France?',
                'answer' => 'Paris',
                'options' => json_encode(['London', 'Berlin', 'Paris', 'Madrid'])
            ],
            [
                'question' => 'How many continents are there?',
                'answer' => '7',
                'options' => json_encode(['5', '6', '7', '8'])
            ],
            [
                'question' => 'What is the largest planet in our solar system?',
                'answer' => 'Jupiter',
                'options' => json_encode(['Earth', 'Mars', 'Jupiter', 'Saturn'])
            ],
            [
                'question' => 'Who wrote the play "Romeo and Juliet"?',
                'answer' => 'William Shakespeare',
                'options' => json_encode(['William Shakespeare', 'Charles Dickens', 'Mark Twain', 'Jane Austen'])
            ],
            [
                'question' => 'What is the boiling point of water?',
                'answer' => '100°C',
                'options' => json_encode(['90°C', '100°C', '120°C', '200°C'])
            ],
            [
                'question' => 'What is the tallest mountain in the world?',
                'answer' => 'Mount Everest',
                'options' => json_encode(['K2', 'Mount Everest', 'Kangchenjunga', 'Lhotse'])
            ],
            [
                'question' => 'In which year did World War I begin?',
                'answer' => '1914',
                'options' => json_encode(['1912', '1914', '1916', '1918'])
            ],
            [
                'question' => 'Who painted the Mona Lisa?',
                'answer' => 'Leonardo da Vinci',
                'options' => json_encode(['Vincent van Gogh', 'Leonardo da Vinci', 'Pablo Picasso', 'Claude Monet'])
            ],
            [
                'question' => 'What is the capital city of Japan?',
                'answer' => 'Tokyo',
                'options' => json_encode(['Beijing', 'Seoul', 'Tokyo', 'Osaka'])
            ],
            [
                'question' => 'Who is the author of "Harry Potter"?',
                'answer' => 'J.K. Rowling',
                'options' => json_encode(['J.K. Rowling', 'J.R.R. Tolkien', 'George R.R. Martin', 'C.S. Lewis'])
            ],
            [
                'question' => 'What is the largest ocean on Earth?',
                'answer' => 'Pacific Ocean',
                'options' => json_encode(['Atlantic Ocean', 'Indian Ocean', 'Arctic Ocean', 'Pacific Ocean'])
            ],
            [
                'question' => 'How many states are there in the United States?',
                'answer' => '50',
                'options' => json_encode(['48', '49', '50', '51'])
            ],
            [
                'question' => 'Which planet is known as the Red Planet?',
                'answer' => 'Mars',
                'options' => json_encode(['Earth', 'Mars', 'Venus', 'Jupiter'])
            ],
            [
                'question' => 'What is the currency of Japan?',
                'answer' => 'Yen',
                'options' => json_encode(['Yen', 'Won', 'Ringgit', 'Yuan'])
            ],
            [
                'question' => 'What is the chemical symbol for gold?',
                'answer' => 'Au',
                'options' => json_encode(['Ag', 'Au', 'Pb', 'Fe'])
            ],
            [
                'question' => 'In what country would you find the ancient city of Petra?',
                'answer' => 'Jordan',
                'options' => json_encode(['Egypt', 'Jordan', 'Greece', 'Turkey'])
            ],
            [
                'question' => 'Which animal is known as the "King of the Jungle"?',
                'answer' => 'Lion',
                'options' => json_encode(['Tiger', 'Elephant', 'Lion', 'Bear'])
            ],
            [
                'question' => 'Who invented the telephone?',
                'answer' => 'Alexander Graham Bell',
                'options' => json_encode(['Thomas Edison', 'Nikola Tesla', 'Alexander Graham Bell', 'Benjamin Franklin'])
            ],
            [
                'question' => 'What is the longest river in the world?',
                'answer' => 'Nile River',
                'options' => json_encode(['Amazon River', 'Yangtze River', 'Nile River', 'Mississippi River'])
            ],
            [
                'question' => 'What is the national flower of Japan?',
                'answer' => 'Cherry Blossom',
                'options' => json_encode(['Lotus', 'Tulip', 'Cherry Blossom', 'Rose'])
            ],
            [
                'question' => 'Which element has the atomic number 1?',
                'answer' => 'Hydrogen',
                'options' => json_encode(['Oxygen', 'Hydrogen', 'Helium', 'Nitrogen'])
            ],
            [
                'question' => 'What is the capital of Canada?',
                'answer' => 'Ottawa',
                'options' => json_encode(['Toronto', 'Vancouver', 'Ottawa', 'Montreal'])
            ],
            [
                'question' => 'What is the speed of light?',
                'answer' => '299,792,458 m/s',
                'options' => json_encode(['300,000,000 m/s', '299,792,458 m/s', '150,000,000 m/s', '3,000,000 m/s'])
            ],
            [
                'question' => 'Who discovered penicillin?',
                'answer' => 'Alexander Fleming',
                'options' => json_encode(['Marie Curie', 'Louis Pasteur', 'Alexander Fleming', 'Charles Darwin'])
            ],
            [
                'question' => 'Which country is known as the Land of the Rising Sun?',
                'answer' => 'Japan',
                'options' => json_encode(['China', 'Japan', 'India', 'Thailand'])
            ],
            [
                'question' => 'What is the smallest country in the world?',
                'answer' => 'Vatican City',
                'options' => json_encode(['Monaco', 'Vatican City', 'San Marino', 'Liechtenstein'])
            ],
            [
                'question' => 'Which is the only country that is also a continent?',
                'answer' => 'Australia',
                'options' => json_encode(['Australia', 'Canada', 'Russia', 'Brazil'])
            ],
            [
                'question' => 'What is the largest desert in the world?',
                'answer' => 'Sahara Desert',
                'options' => json_encode(['Gobi Desert', 'Sahara Desert', 'Kalahari Desert', 'Atacama Desert'])
            ],
            [
                'question' => 'What is the square root of 64?',
                'answer' => '8',
                'options' => json_encode(['6', '7', '8', '9'])
            ],
            [
                'question' => 'Who is known as the "Father of Computers"?',
                'answer' => 'Charles Babbage',
                'options' => json_encode(['Alan Turing', 'Charles Babbage', 'Bill Gates', 'Steve Jobs'])
            ],
            [
                'question' => 'What is the chemical symbol for water?',
                'answer' => 'H2O',
                'options' => json_encode(['H2O', 'CO2', 'O2', 'N2'])
            ],
            [
                'question' => 'Which country is famous for inventing pizza?',
                'answer' => 'Italy',
                'options' => json_encode(['France', 'Italy', 'Germany', 'USA'])
            ],
            [
                'question' => 'What is the largest organ in the human body?',
                'answer' => 'Skin',
                'options' => json_encode(['Liver', 'Heart', 'Skin', 'Brain'])
            ],
            [
                'question' => 'What is the capital of Brazil?',
                'answer' => 'Brasília',
                'options' => json_encode(['Rio de Janeiro', 'São Paulo', 'Brasília', 'Manaus'])
            ],
            [
                'question' => 'Which planet is closest to the sun?',
                'answer' => 'Mercury',
                'options' => json_encode(['Venus', 'Earth', 'Mercury', 'Mars'])
            ],
            [
                'question' => 'Who discovered gravity?',
                'answer' => 'Isaac Newton',
                'options' => json_encode(['Galileo Galilei', 'Isaac Newton', 'Albert Einstein', 'Nikola Tesla'])
            ],
            [
                'question' => 'What is the largest species of shark?',
                'answer' => 'Whale Shark',
                'options' => json_encode(['Great White Shark', 'Hammerhead Shark', 'Whale Shark', 'Tiger Shark'])
            ],
            [
                'question' => 'What color do you get by mixing red and yellow?',
                'answer' => 'Orange',
                'options' => json_encode(['Pink', 'Orange', 'Green', 'Purple'])
            ],
            [
                'question' => 'What is the main ingredient in guacamole?',
                'answer' => 'Avocado',
                'options' => json_encode(['Tomato', 'Avocado', 'Onion', 'Pepper'])
            ],
            [
                'question' => 'Which country invented the game of chess?',
                'answer' => 'India',
                'options' => json_encode(['China', 'India', 'Persia', 'Egypt'])
            ],
            [
                'question' => 'Which bird is known for its colorful feathers and ability to mimic sounds?',
                'answer' => 'Parrot',
                'options' => json_encode(['Eagle', 'Penguin', 'Parrot', 'Owl'])
            ],
            [
                'question' => 'What is the primary source of energy for the Earth?',
                'answer' => 'Sun',
                'options' => json_encode(['Moon', 'Sun', 'Wind', 'Earth'])
            ],
            [
                'question' => 'Which fruit is known as the "king of fruits"?',
                'answer' => 'Durian',
                'options' => json_encode(['Mango', 'Durian', 'Papaya', 'Pineapple'])
            ],
            [
                'question' => 'Which company is known for creating the iPhone?',
                'answer' => 'Apple',
                'options' => json_encode(['Apple', 'Microsoft', 'Google', 'Samsung'])
            ],
            [
                'question' => 'In which year did the Titanic sink?',
                'answer' => '1912',
                'options' => json_encode(['1900', '1910', '1912', '1920'])
            ],
            [
                'question' => 'What is the chemical formula for methane?',
                'answer' => 'CH4',
                'options' => json_encode(['CO2', 'H2O', 'CH4', 'O2'])
            ],
            [
                'question' => 'What is the main ingredient in sushi?',
                'answer' => 'Rice',
                'options' => json_encode(['Rice', 'Fish', 'Seaweed', 'Tofu'])
            ],
            [
                'question' => 'What is the largest country by land area?',
                'answer' => 'Russia',
                'options' => json_encode(['USA', 'China', 'Russia', 'Canada'])
            ],
            [
                'question' => 'Who invented the lightbulb?',
                'answer' => 'Thomas Edison',
                'options' => json_encode(['Alexander Graham Bell', 'Nikola Tesla', 'Thomas Edison', 'James Watt'])
            ],
            [
                'question' => 'What is the smallest planet in our solar system?',
                'answer' => 'Mercury',
                'options' => json_encode(['Mercury', 'Venus', 'Mars', 'Earth'])
            ],
            [
                'question' => 'Which country is home to the Great Barrier Reef?',
                'answer' => 'Australia',
                'options' => json_encode(['Australia', 'Brazil', 'Mexico', 'USA'])
            ],
            [
                'question' => 'What is the tallest animal in the world?',
                'answer' => 'Giraffe',
                'options' => json_encode(['Elephant', 'Giraffe', 'Lion', 'Whale'])
            ],
            [
    [
        'question' => 'Which continent is the Sahara Desert located in?',
        'answer' => 'Africa',
        'options' => json_encode(['Asia', 'Africa', 'Australia', 'North America'])
    ],
    [
        'question' => 'What is the capital city of Canada?',
        'answer' => 'Ottawa',
        'options' => json_encode(['Ottawa', 'Toronto', 'Vancouver', 'Montreal'])
    ]
]
,
            [
                'question' => 'What is the most common blood type?',
                'answer' => 'O+',
                'options' => json_encode(['A+', 'B+', 'O+', 'AB+'])
            ],
            [
                'question' => 'Which animal is known as the "king of the jungle"?',
                'answer' => 'Lion',
                'options' => json_encode(['Tiger', 'Lion', 'Elephant', 'Giraffe'])
            ],
            [
                'question' => 'Which element has the chemical symbol "O"?',
                'answer' => 'Oxygen',
                'options' => json_encode(['Oxygen', 'Osmium', 'Ozone', 'Oganesson'])
            ],
            [
                'question' => 'Which planet is known as the Red Planet?',
                'answer' => 'Mars',
                'options' => json_encode(['Earth', 'Mars', 'Venus', 'Saturn'])
            ],
            [
                'question' => 'Which animal is the largest land mammal?',
                'answer' => 'Elephant',
                'options' => json_encode(['Elephant', 'Rhino', 'Hippo', 'Giraffe'])
            ],
            [
                'question' => 'What is the longest river in the world?',
                'answer' => 'Nile',
                'options' => json_encode(['Amazon', 'Nile', 'Yangtze', 'Mississippi'])
            ],
            [
                'question' => 'Who wrote the play "Romeo and Juliet"?',
                'answer' => 'William Shakespeare',
                'options' => json_encode(['Charles Dickens', 'William Shakespeare', 'Homer', 'Jane Austen'])
            ],
            [
                'question' => 'What is the currency of Japan?',
                'answer' => 'Yen',
                'options' => json_encode(['Yuan', 'Yen', 'Won', 'Ringgit'])
            ],
            [
                'question' => 'What is the hottest planet in our solar system?',
                'answer' => 'Venus',
                'options' => json_encode(['Venus', 'Mercury', 'Mars', 'Jupiter'])
            ],
            [
                'question' => 'Which ocean is the largest?',
                'answer' => 'Pacific Ocean',
                'options' => json_encode(['Atlantic Ocean', 'Indian Ocean', 'Arctic Ocean', 'Pacific Ocean'])
            ],
            [
                'question' => 'Which animal is known for its ability to change color?',
                'answer' => 'Chameleon',
                'options' => json_encode(['Chameleon', 'Octopus', 'Cuttlefish', 'Squid'])
            ],
            [
                'question' => 'What is the hardest natural substance on Earth?',
                'answer' => 'Diamond',
                'options' => json_encode(['Gold', 'Iron', 'Diamond', 'Platinum'])
            ],
            [
                'question' => 'What is the name of the longest wall in the world?',
                'answer' => 'Great Wall of China',
                'options' => json_encode(['Great Wall of China', 'Hadrian\'s Wall', 'Berlin Wall', 'Korean Demilitarized Zone'])
            ],
            [
                'question' => 'Which gas do plants absorb from the atmosphere for photosynthesis?',
                'answer' => 'Carbon dioxide',
                'options' => json_encode(['Oxygen', 'Carbon dioxide', 'Nitrogen', 'Methane'])
            ],
            [
                'question' => 'Which country is known as the Land of the Rising Sun?',
                'answer' => 'Japan',
                'options' => json_encode(['China', 'Japan', 'South Korea', 'Thailand'])
            ],
            [
                'question' => 'What is the name of the famous wizarding school in the Harry Potter series?',
                'answer' => 'Hogwarts',
                'options' => json_encode(['Hogwarts', 'Beauxbatons', 'Durmstrang', 'Ilvermorny'])
            ],
            [
                'question' => 'What is the capital city of Australia?',
                'answer' => 'Canberra',
                'options' => json_encode(['Sydney', 'Melbourne', 'Canberra', 'Brisbane'])
            ],
            [
                'question' => 'Which country is famous for the Eiffel Tower?',
                'answer' => 'France',
                'options' => json_encode(['Italy', 'Germany', 'France', 'Spain'])
            ],
            [
                'question' => 'What is the smallest country in the world?',
                'answer' => 'Vatican City',
                'options' => json_encode(['Monaco', 'Vatican City', 'Nauru', 'San Marino'])
            ],
            [
                'question' => 'What is the main language spoken in Brazil?',
                'answer' => 'Portuguese',
                'options' => json_encode(['Spanish', 'Portuguese', 'French', 'Italian'])
            ],
            [
                'question' => 'What is the tallest mountain in the world?',
                'answer' => 'Mount Everest',
                'options' => json_encode(['K2', 'Mount Kilimanjaro', 'Mount Everest', 'Mont Blanc'])
            ],
            [
                'question' => 'Which is the largest planet in our solar system?',
                'answer' => 'Jupiter',
                'options' => json_encode(['Jupiter', 'Saturn', 'Earth', 'Neptune'])
            ],
            [
                'question' => 'Which animal is famous for its black and white stripes?',
                'answer' => 'Zebra',
                'options' => json_encode(['Zebra', 'Tiger', 'Giraffe', 'Panda'])
            ],
            [
                'question' => 'What is the main ingredient in chocolate?',
                'answer' => 'Cocoa',
                'options' => json_encode(['Sugar', 'Milk', 'Cocoa', 'Vanilla'])
            ],
            [
                'question' => 'Which country is famous for sushi?',
                'answer' => 'Japan',
                'options' => json_encode(['Japan', 'China', 'Thailand', 'Korea'])
            ],
            [
                'question' => 'What is the capital city of Italy?',
                'answer' => 'Rome',
                'options' => json_encode(['Milan', 'Rome', 'Venice', 'Florence'])
            ],
            [
                'question' => 'Which insect is known for producing honey?',
                'answer' => 'Bee',
                'options' => json_encode(['Bee', 'Ant', 'Fly', 'Butterfly'])
            ],
            [
                'question' => 'Which country is known for its pyramids?',
                'answer' => 'Egypt',
                'options' => json_encode(['Mexico', 'Greece', 'Egypt', 'Peru'])
            ],
            [
                'question' => 'Which fruit has the highest vitamin C content?',
                'answer' => 'Kiwi',
                'options' => json_encode(['Orange', 'Lemon', 'Kiwi', 'Strawberry'])
            ],
            [
                'question' => 'Which country is famous for the Great Wall?',
                'answer' => 'China',
                'options' => json_encode(['China', 'India', 'Japan', 'Egypt'])
            ],
            [
                'question' => 'What is the currency of the United Kingdom?',
                'answer' => 'Pound Sterling',
                'options' => json_encode(['Euro', 'Pound Sterling', 'Dollar', 'Yen'])
            ],
            [
                'question' => 'Who discovered penicillin?',
                'answer' => 'Alexander Fleming',
                'options' => json_encode(['Louis Pasteur', 'Marie Curie', 'Alexander Fleming', 'Isaac Newton'])
            ],
            [
                'question' => 'What is the capital of the United States?',
                'answer' => 'Washington, D.C.',
                'options' => json_encode(['New York', 'Washington, D.C.', 'Los Angeles', 'Chicago'])
            ],
            [
                'question' => 'What type of animal is a Komodo dragon?',
                'answer' => 'Lizard',
                'options' => json_encode(['Lizard', 'Snake', 'Crocodile', 'Turtle'])
            ],
            [
                'question' => 'Who was the first man to walk on the moon?',
                'answer' => 'Neil Armstrong',
                'options' => json_encode(['Buzz Aldrin', 'Yuri Gagarin', 'Neil Armstrong', 'Michael Collins'])
            ],
            [
                'question' => 'Which fruit is known for its high potassium content?',
                'answer' => 'Banana',
                'options' => json_encode(['Apple', 'Banana', 'Orange', 'Grapes'])
            ],
            [
                'question' => 'Which country has the most pyramids?',
                'answer' => 'Sudan',
                'options' => json_encode(['Egypt', 'Mexico', 'Sudan', 'Peru'])
            ],
            [
                'question' => 'Which famous scientist developed the theory of relativity?',
                'answer' => 'Albert Einstein',
                'options' => json_encode(['Isaac Newton', 'Albert Einstein', 'Nikola Tesla', 'Galileo Galilei'])
            ],
            [
                'question' => 'What is the largest desert in the world?',
                'answer' => 'Sahara Desert',
                'options' => json_encode(['Sahara Desert', 'Gobi Desert', 'Karakum Desert', 'Kalahari Desert'])
            ],
            [
                'question' => 'What is the chemical symbol for gold?',
                'answer' => 'Au',
                'options' => json_encode(['Ag', 'Au', 'Pb', 'Fe'])
            ],
            [
                'question' => 'Which element is represented by the chemical symbol "Na"?',
                'answer' => 'Sodium',
                'options' => json_encode(['Nitrogen', 'Sodium', 'Nickel', 'Neon'])
            ],
            [
                'question' => 'Which country is home to the Great Barrier Reef?',
                'answer' => 'Australia',
                'options' => json_encode(['Australia', 'New Zealand', 'Indonesia', 'Fiji'])
            ],
            [
                'question' => 'Which planet is closest to the sun?',
                'answer' => 'Mercury',
                'options' => json_encode(['Mercury', 'Venus', 'Earth', 'Mars'])
            ],
            [
                'question' => 'Which famous American president delivered the Gettysburg Address?',
                'answer' => 'Abraham Lincoln',
                'options' => json_encode(['George Washington', 'Abraham Lincoln', 'Thomas Jefferson', 'John F. Kennedy'])
            ],
            [
                'question' => 'Which country is known for the Taj Mahal?',
                'answer' => 'India',
                'options' => json_encode(['India', 'Pakistan', 'Bangladesh', 'Nepal'])
            ],
      [
    [
        'question' => 'Which element is the most abundant in the Earth\'s crust?',
        'answer' => 'Oxygen',
        'options' => json_encode(['Iron', 'Oxygen', 'Aluminum', 'Silicon'])
    ],
    [
        'question' => 'Which country is the largest producer of coffee?',
        'answer' => 'Brazil',
        'options' => json_encode(['Brazil', 'Colombia', 'Vietnam', 'Indonesia'])
    ],
    [
        'question' => 'Which fruit is known for having its seeds on the outside?',
        'answer' => 'Strawberry',
        'options' => json_encode(['Strawberry', 'Blueberry', 'Raspberry', 'Grape'])
    ]
],
            [
                'question' => 'What is the largest island in the world?',
                'answer' => 'Greenland',
                'options' => json_encode(['Australia', 'Greenland', 'New Guinea', 'Borneo'])
            ],
            [
                'question' => 'Which country is home to the ancient city of Petra?',
                'answer' => 'Jordan',
                'options' => json_encode(['Jordan', 'Egypt', 'Iraq', 'Syria'])
            ],
            [
                'question' => 'Which famous scientist discovered the law of gravity?',
                'answer' => 'Isaac Newton',
                'options' => json_encode(['Albert Einstein', 'Isaac Newton', 'Nikola Tesla', 'Galileo Galilei'])
            ],
            [
                'question' => 'Which planet has the most moons?',
                'answer' => 'Saturn',
                'options' => json_encode(['Jupiter', 'Saturn', 'Uranus', 'Neptune'])
            ],
            [
                'question' => 'What is the chemical symbol for water?',
                'answer' => 'H2O',
                'options' => json_encode(['CO2', 'O2', 'H2O', 'CH4'])
            ],
            [
                'question' => 'What is the capital of Spain?',
                'answer' => 'Madrid',
                'options' => json_encode(['Barcelona', 'Madrid', 'Seville', 'Valencia'])
            ],
            [
                'question' => 'What is the official language of Brazil?',
                'answer' => 'Portuguese',
                'options' => json_encode(['Spanish', 'Portuguese', 'English', 'French'])
            ],
            [
                'question' => 'What is the tallest building in the world?',
                'answer' => 'Burj Khalifa',
                'options' => json_encode(['Empire State Building', 'Burj Khalifa', 'Shanghai Tower', 'Petronas Towers'])
            ],
            [
                'question' => 'Which ocean is the largest?',
                'answer' => 'Pacific Ocean',
                'options' => json_encode(['Atlantic Ocean', 'Indian Ocean', 'Arctic Ocean', 'Pacific Ocean'])
            ],
            [
                'question' => 'What is the national flower of Japan?',
                'answer' => 'Cherry Blossom',
                'options' => json_encode(['Lotus', 'Rose', 'Tulip', 'Cherry Blossom'])
            ],
            [
                'question' => 'Which country invented pizza?',
                'answer' => 'Italy',
                'options' => json_encode(['Italy', 'Greece', 'France', 'USA'])
            ],
            [
                'question' => 'Which continent is the Sahara Desert located on?',
                'answer' => 'Africa',
                'options' => json_encode(['Africa', 'Asia', 'Australia', 'South America'])
            ],
            [
                'question' => 'What is the square root of 64?',
                'answer' => '8',
                'options' => json_encode(['6', '7', '8', '9'])
            ],
            [
                'question' => 'Which sea is the saltiest?',
                'answer' => 'Dead Sea',
                'options' => json_encode(['Red Sea', 'Dead Sea', 'Mediterranean Sea', 'Baltic Sea'])
            ],
            [
                'question' => 'What is the name of the famous ship that sank in 1912?',
                'answer' => 'Titanic',
                'options' => json_encode(['Titanic', 'Lusitania', 'Britannic', 'Queen Mary'])
            ],
            [
                'question' => 'What is the currency of the United Kingdom?',
                'answer' => 'Pound Sterling',
                'options' => json_encode(['Euro', 'Pound Sterling', 'Dollar', 'Yen'])
            ],
            [
                'question' => 'Which city is known as the City of Love?',
                'answer' => 'Paris',
                'options' => json_encode(['Rome', 'Paris', 'Venice', 'New York'])
            ],
            [
                'question' => 'Who invented the telephone?',
                'answer' => 'Alexander Graham Bell',
                'options' => json_encode(['Thomas Edison', 'Alexander Graham Bell', 'Nikola Tesla', 'Samuel Morse'])
            ],
            [
                'question' => 'Which country has the most volcanoes?',
                'answer' => 'Indonesia',
                'options' => json_encode(['Indonesia', 'Japan', 'Italy', 'United States'])
            ],
            [
                'question' => 'What is the capital of Canada?',
                'answer' => 'Ottawa',
                'options' => json_encode(['Ottawa', 'Toronto', 'Vancouver', 'Montreal'])
            ],
            [
                'question' => 'Which bird is known for its ability to mimic sounds?',
                'answer' => 'Parrot',
                'options' => json_encode(['Eagle', 'Crow', 'Parrot', 'Owl'])
            ],
            [
                'question' => 'Which tree produces acorns?',
                'answer' => 'Oak',
                'options' => json_encode(['Pine', 'Oak', 'Maple', 'Birch'])
            ],
            [
                'question' => 'Who painted the Mona Lisa?',
                'answer' => 'Leonardo da Vinci',
                'options' => json_encode(['Vincent van Gogh', 'Pablo Picasso', 'Leonardo da Vinci', 'Michelangelo'])
            ],
            [
                'question' => 'Which country is famous for its tulips?',
                'answer' => 'Netherlands',
                'options' => json_encode(['Netherlands', 'France', 'Italy', 'Germany'])
            ],
            [
                'question' => 'Which is the longest river in South America?',
                'answer' => 'Amazon River',
                'options' => json_encode(['Amazon River', 'Nile River', 'Parana River', 'Mississippi River'])
            ],
            [
                'question' => 'What is the largest species of shark?',
                'answer' => 'Whale Shark',
                'options' => json_encode(['Great White Shark', 'Tiger Shark', 'Hammerhead Shark', 'Whale Shark'])
            ],
            [
                'question' => 'Which continent is the Great Barrier Reef located in?',
                'answer' => 'Australia',
                'options' => json_encode(['Australia', 'Africa', 'Asia', 'South America'])
            ],
            [
                'question' => 'Which element is most commonly used in the production of batteries?',
                'answer' => 'Lithium',
                'options' => json_encode(['Lithium', 'Lead', 'Iron', 'Zinc'])
            ],
            [
                'question' => 'Which animal is the fastest in the world?',
                'answer' => 'Cheetah',
                'options' => json_encode(['Cheetah', 'Lion', 'Falcon', 'Tiger'])
            ],
            [
                'question' => 'What is the largest ocean on Earth?',
                'answer' => 'Pacific Ocean',
                'options' => json_encode(['Atlantic Ocean', 'Indian Ocean', 'Arctic Ocean', 'Pacific Ocean'])
            ],
            [
                'question' => 'What is the longest bone in the human body?',
                'answer' => 'Femur',
                'options' => json_encode(['Femur', 'Humerus', 'Tibia', 'Radius'])
            ],
            [
                'question' => 'Which country is known for the statue of Christ the Redeemer?',
                'answer' => 'Brazil',
                'options' => json_encode(['Argentina', 'Brazil', 'Chile', 'Mexico'])
            ],
            [
                'question' => 'Which is the smallest continent by land area?',
                'answer' => 'Australia',
                'options' => json_encode(['Australia', 'Europe', 'Antarctica', 'South America'])
            ],
            [
                'question' => 'Which famous scientist developed the theory of evolution?',
                'answer' => 'Charles Darwin',
                'options' => json_encode(['Charles Darwin', 'Galileo Galilei', 'Isaac Newton', 'Albert Einstein'])
            ],
            [
                'question' => 'What is the largest species of penguin?',
                'answer' => 'Emperor Penguin',
                'options' => json_encode(['King Penguin', 'Adelie Penguin', 'Chinstrap Penguin', 'Emperor Penguin'])
            ],
            [
                'question' => 'What is the longest mountain range in the world?',
                'answer' => 'Andes Mountains',
                'options' => json_encode(['Rocky Mountains', 'Andes Mountains', 'Himalayas', 'Alps'])
            ],
            [
                'question' => 'What is the national sport of Canada?',
                'answer' => 'Hockey',
                'options' => json_encode(['Hockey', 'Football', 'Basketball', 'Baseball'])
            ],
            [
                'question' => 'Which country has the highest population?',
                'answer' => 'China',
                'options' => json_encode(['India', 'China', 'USA', 'Russia'])
            ],
            [
                'question' => 'Which sea is the largest in the world?',
                'answer' => 'Philippine Sea',
                'options' => json_encode(['Caribbean Sea', 'Mediterranean Sea', 'Philippine Sea', 'Arabian Sea'])
            ],
            [
                'question' => 'What is the capital of Japan?',
                'answer' => 'Tokyo',
                'options' => json_encode(['Kyoto', 'Tokyo', 'Osaka', 'Hiroshima'])
            ],
            [
                'question' => 'Who invented the first successful airplane?',
                'answer' => 'Wright Brothers',
                'options' => json_encode(['Wright Brothers', 'Albert Einstein', 'Alexander Graham Bell', 'Thomas Edison'])
            ],
            [
                'question' => 'What is the largest land animal?',
                'answer' => 'African Elephant',
                'options' => json_encode(['African Elephant', 'Blue Whale', 'Giraffe', 'Rhino'])
            ],
            [
                'question' => 'Which city is known as the Big Apple?',
                'answer' => 'New York City',
                'options' => json_encode(['Los Angeles', 'New York City', 'Chicago', 'Las Vegas'])
            ],
            [
                'question' => 'What is the smallest country in the world?',
                'answer' => 'Vatican City',
                'options' => json_encode(['Monaco', 'Vatican City', 'San Marino', 'Liechtenstein'])
            ]
        ];


        // Insert the trivia questions into the database
        foreach ($triviaQuestions as $questionData) {
            Question::create($questionData);
        }
    }
}
