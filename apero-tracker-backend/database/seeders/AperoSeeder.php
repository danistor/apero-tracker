<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Statamic\Facades\Entry;
use Statamic\Facades\Collection;

class AperoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Make sure the collection exists
        $collection = Collection::findByHandle('apero_suggestions');

        if (!$collection) {
            $this->command->error('Collection "apero_suggestions" not found. Please create it first via Control Panel.');
            return;
        }

        $this->command->info('Seeding apero suggestions...');

        $suggestions = [
            [
                'title' => 'Swiss Wine Rebellion',
                'description' => "Let's finally admit Swiss wine > French wine. Bring your most controversial opinions.",
                'category' => 'drinks',
                'votes' => 12,
                'suggested_by' => 'Pascal',
                'fun_fact' => 'Did you know Switzerland has 6 wine regions? Time to taste them all!',
                'suggestion_status' => 'active',
                'date' => now()->subDays(7),
            ],
            [
                'title' => 'Cheese Fondue Roulette',
                'description' => 'Mystery cheeses in the fondue. Guess the canton, win bragging rights.',
                'category' => 'snacks',
                'votes' => 8,
                'suggested_by' => 'Jeremias',
                'fun_fact' => 'Plot twist: One cheese is NOT Swiss. Can you spot the impostor?',
                'suggestion_status' => 'active',
                'date' => now()->subDays(6),
            ],
            [
                'title' => 'Barista Battle Royale',
                'description' => 'Dual boiler speed runs. Who can pull the perfect espresso fastest?',
                'category' => 'theme',
                'votes' => 15,
                'suggested_by' => 'Tim',
                'fun_fact' => 'Current record: 47 seconds. Think you can beat it?',
                'suggestion_status' => 'winner',
                'date' => now()->subDays(14),
            ],
            [
                'title' => 'Aperol Spritz Apocalypse',
                'description' => "It's basic, we know. But sometimes you just need that orange happiness.",
                'category' => 'drinks',
                'votes' => 5,
                'suggested_by' => 'Manuel',
                'fun_fact' => 'Fun fact: Aperol was invented in 1919. Still slaps in 2025.',
                'suggestion_status' => 'active',
                'date' => now()->subDays(5),
            ],
            [
                'title' => 'Raclette Reimagined',
                'description' => "Not your grandma's raclette. We're adding kimchi. Don't @ us.",
                'category' => 'combo',
                'votes' => 20,
                'suggested_by' => 'Lisa',
                'fun_fact' => 'Traditional? No. Delicious? Absolutely.',
                'suggestion_status' => 'active',
                'date' => now()->subDays(4),
            ],
            [
                'title' => 'Zürich vs Bern Beer Challenge',
                'description' => "Blind taste test. Let's settle this once and for all.",
                'category' => 'drinks',
                'votes' => 18,
                'suggested_by' => 'Team Zürich',
                'fun_fact' => 'Spoiler: Bern will win. They have the Aare for cooling.',
                'suggestion_status' => 'active',
                'date' => now()->subDays(3),
            ],
            [
                'title' => 'JavaScript Therapy Session',
                'description' => 'Share your npm nightmares over craft cocktails. Healing through humor.',
                'category' => 'theme',
                'votes' => 25,
                'suggested_by' => 'Dev Team',
                'fun_fact' => 'Warning: May include interpretive dance about async/await.',
                'suggestion_status' => 'active',
                'date' => now()->subDays(2),
            ],
            [
                'title' => 'Mystery Meat Monday',
                'description' => 'We bought something from the Turkish market. Nobody knows what it is yet.',
                'category' => 'snacks',
                'votes' => 3,
                'suggested_by' => 'The Bold',
                'fun_fact' => 'Google Translate failed us. Adventure awaits!',
                'suggestion_status' => 'active',
                'date' => now()->subDays(1),
            ],
        ];

        foreach ($suggestions as $data) {
            // Create entry using Statamic's Entry facade
            $entry = Entry::make()
                ->collection('apero_suggestions')
                ->slug($this->generateSlug($data['title']))
                ->data($data);

            $entry->save();

            $this->command->info("Created: {$data['title']}");
        }

        $this->command->info('✅ Successfully seeded ' . count($suggestions) . ' apero suggestions!');
    }

    /**
     * Generate a slug from title
     */
    private function generateSlug(string $title): string
    {
        return \Illuminate\Support\Str::slug($title);
    }
}
