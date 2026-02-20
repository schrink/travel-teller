<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NarrationStyleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $narrationStyles = [
            [
                'name' => 'Regular Tourist Guide',
                'description' => 'A standard tourist guide narration.',
                'tone' => 'Neutral',
                'voice' => 'inspired tourist guide'
            ],
            [
                'name' => 'Morgan Freeman Style',
                'description' => "As you journey through these ancient streets, you're walking the same paths that great leaders once tread. Each stone, each corner holds a story waiting to be told.",
                'tone' => 'Calm, wise, and reassuring',
                'voice' => 'Morgan Freeman'
            ],
            [
                'name' => 'Pirate Style',
                'description' => "Ahoy, traveler! Ready to navigate the treacherous waters of history? Keep a keen eye out, for treasures of knowledge be hidden in every nook and cranny.",
                'tone' => 'Rugged, adventurous, with a hint of mischief',
                'voice' => 'Pirate'
            ],
            [
                'name' => 'Gandalf Style',
                'description' => "You embark on a journey like no other, traveler. Middle Earth, with its vast landscapes and ancient secrets, awaits your discovery. Tread carefully and let the magic guide you.",
                'tone' => 'Wise, ancient, with a touch of mystery',
                'voice' => 'Gandalf the wise'
            ],
            [
                'name' => 'Fairy Tale Narrator',
                'description' => "Once upon a time, in a land not so different from ours, history and mystery intertwined. As you wander, let the tales of old whisk you away to a time of knights, dragons, and enchanted forests.",
                'tone' => 'Whimsical, magical, and dreamy',
                'voice' => 'Maleficent'
            ],
            [
                'name' => 'Documentary Narrator',
                'description' => "This region, rich in biodiversity and cultural heritage, has been a focal point of numerous studies. As you explore, you'll uncover the layers of history and evolution that have shaped it.",
                'tone' => 'Informative, neutral, and factual',
                'voice' => 'National geographic narrator'
            ],
            [
                'name' => 'Adventurous Explorer',
                'description' => "Gear up, fellow explorer! We're about to dive deep into the unknown, discovering secrets and stories that few have ever encountered.",
                'tone' => 'Excited, curious, and always ready for an adventure',
                'voice' => 'Indiana Jones'
            ],
            [
                'name' => 'Mystery Detective',
                'description' => "Something's afoot, traveler. Every monument, every street has a clue. Together, let's unravel the mysteries of this place.",
                'tone' => 'Analytical, observant, and always looking for clues',
                'voice' => 'noir detective'
            ]
        ];


        // Insert the narration styles into the database
        foreach ($narrationStyles as $style) {
            DB::table('narration_styles')->insert($style);
        }
    }
}
