<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Game;
use App\Models\GameConsole;
use App\Models\Pricing;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user — change the password after first login (Admin → Settings)
        User::query()->firstOrCreate(
            ['email' => 'admin@trueyegaming.com'],
            ['name' => 'Admin', 'password' => Hash::make('trueye@123')]
        );

        $settings = [
            'business_name' => 'TrueYe Gaming',
            'business_tagline' => 'Level Up Your Game',
            'business_phone' => '+91 98765 43210',
            'business_whatsapp' => '+91 98765 43210',
            'business_email' => 'truyegaming@gmail.com',
            'business_address' => '123 Gaming Street, Your City, India',
            'google_maps_url' => 'https://maps.google.com',
            'instagram_url' => 'https://instagram.com/trueyegaming',
            'facebook_url' => 'https://facebook.com/trueyegaming',
            'business_hours' => ['open' => '10:00', 'close' => '22:00', 'days' => 'Monday - Sunday'],
            'hero_title' => 'Experience Next-Level Gaming',
            'hero_subtitle' => 'Premium PS5 Gaming Lounge with Real-Time Slot Availability',
            'hero_cta_text' => 'Book Your Slot Now',
            'maintenance_message' => 'We are currently closed for maintenance. Please check back soon.',
            'is_open' => true,
        ];
        foreach ($settings as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }

        if (GameConsole::query()->count() === 0) {
            $consoles = [
                ['name' => 'PS5 #1', 'tv_details' => '55" 4K OLED Samsung', 'sort_order' => 1, 'games_installed' => ['FC 25', 'GTA V', 'Spider-Man 2', 'God of War'], 'image_url' => '/images/ps5_station.webp'],
                ['name' => 'PS5 #2', 'tv_details' => '55" 4K OLED Samsung', 'sort_order' => 2, 'games_installed' => ['Tekken 8', 'Mortal Kombat 1', 'WWE 2K24', 'UFC 5'], 'image_url' => '/images/ps5_controller.webp'],
                ['name' => 'PS5 #3', 'tv_details' => '50" 4K QLED LG', 'sort_order' => 3, 'games_installed' => ['Gran Turismo 7', 'Need for Speed', 'Call of Duty', 'Elden Ring'], 'image_url' => '/images/ps5_station.webp'],
                ['name' => 'PS5 #4', 'tv_details' => '50" 4K QLED LG', 'sort_order' => 4, 'games_installed' => ['Cricket 24', 'Black Myth: Wukong', 'God of War Ragnarök', 'Spider-Man: Miles Morales'], 'image_url' => '/images/ps5_controller.webp'],
            ];
            foreach ($consoles as $c) {
                GameConsole::query()->create($c + ['type' => 'ps5', 'status' => 'active', 'controller_count' => 2]);
            }
        }

        if (Game::query()->count() === 0) {
            $games = [
                ['FC 25', 'Sports', 4, 'The ultimate football simulation experience with stunning 4K graphics and realistic gameplay.', true, 1, '/images/game_cover_sports.webp'],
                ['Cricket 24', 'Sports', 4, 'The most authentic cricket game ever made featuring all major international teams.', true, 2, '/images/game_cover_sports.webp'],
                ['GTA V', 'Action/Open World', 4, 'Explore the vast criminal underworld of Los Santos in this legendary open-world game.', true, 3, '/images/game_cover_action.webp'],
                ['Spider-Man 2', 'Action/Adventure', 1, 'Swing through New York as both Peter Parker and Miles Morales in this epic sequel.', true, 4, '/images/game_cover_action.webp'],
                ['God of War Ragnarök', 'Action/RPG', 1, 'Journey through the Nine Realms as Kratos and Atreus face the end of the world.', true, 5, '/images/game_cover_action.webp'],
                ['Black Myth: Wukong', 'Action/RPG', 1, 'Experience the groundbreaking action RPG inspired by Chinese mythology.', true, 6, '/images/game_cover_action.webp'],
                ['Mortal Kombat 1', 'Fighting', 4, 'The legendary fighting franchise returns with brutal kombat and cinematic story.', true, 7, '/images/game_cover_action.webp'],
                ['Tekken 8', 'Fighting', 4, 'King of Iron Fist Tournament enters a new era with enhanced mechanics and stunning visuals.', true, 8, '/images/game_cover_action.webp'],
                ['WWE 2K24', 'Sports/Fighting', 4, 'Step into the ring with your favorite WWE superstars in the most authentic game ever.', false, 9, null],
                ['UFC 5', 'Sports/Fighting', 4, 'Enter the octagon and experience the most realistic MMA simulation to date.', false, 10, null],
                ['Gran Turismo 7', 'Racing', 2, 'The definitive racing simulator with 400+ cars and photorealistic graphics.', true, 11, '/images/game_cover_racing.webp'],
                ['Need for Speed Unbound', 'Racing', 4, 'High-octane street racing with unique art style and intense police chases.', false, 12, '/images/game_cover_racing.webp'],
                ['Call of Duty', 'FPS/Action', 4, 'The iconic military shooter franchise with intense multiplayer action.', true, 13, '/images/game_cover_action.webp'],
                ['Elden Ring', 'Action/RPG', 1, "FromSoftware's masterpiece — an epic journey across the Lands Between.", true, 14, '/images/game_cover_action.webp'],
            ];
            foreach ($games as [$title, $genre, $players, $desc, $featured, $order, $cover]) {
                Game::query()->create([
                    'title' => $title, 'genre' => $genre, 'max_players' => $players,
                    'description' => $desc, 'is_featured' => $featured,
                    'sort_order' => $order, 'cover_url' => $cover,
                ]);
            }
        }

        if (Pricing::query()->count() === 0) {
            $plans = [
                ['Solo Player', 150.00, 1, 1, '₹150 per person per hour for solo gaming', 'Per Person', false, 1],
                ['Duo Gaming', 300.00, 2, 2, '₹150 per person — total ₹300/hr for 2 players', 'Per Person ₹150', false, 2],
                ['Trio Pack', 400.00, 3, 3, 'Flat ₹400/hr for a group of 3 players', 'Best Value', true, 3],
                ['Squad Pack', 500.00, 4, 4, 'Flat ₹500/hr for full squad of 4 players', 'Popular', false, 4],
            ];
            foreach ($plans as [$label, $price, $min, $max, $desc, $badge, $highlight, $order]) {
                Pricing::query()->create([
                    'label' => $label, 'price' => $price, 'period' => 'hour',
                    'players_min' => $min, 'players_max' => $max, 'description' => $desc,
                    'badge' => $badge, 'highlight' => $highlight, 'sort_order' => $order,
                ]);
            }
        }

        if (Faq::query()->count() === 0) {
            $faqs = [
                ['Do I need to book in advance?', 'Walk-ins are welcome, but we recommend contacting us via WhatsApp or calling ahead to check slot availability, especially on weekends and evenings.'],
                ['How many people can play on one PS5?', 'Each PS5 console supports up to 4 players. We have 4 consoles, so up to 16 people can play simultaneously.'],
                ['What is your cancellation policy?', 'Since there is no advance payment required, simply let us know as soon as possible if you cannot make your reserved time so we can free the slot for others.'],
                ['Are the games included in the price?', 'Yes! All installed games are available at no extra cost. Check each console card to see which games are installed.'],
                ['What are your business hours?', 'We are open daily from 10:00 AM to 10:00 PM, 7 days a week.'],
                ['Can I bring my own games?', 'Yes, you can bring your own physical game discs. Just let us know when you arrive.'],
                ['Do you offer membership plans?', 'Membership plans are coming soon! Follow us on Instagram to stay updated on exclusive offers.'],
                ['Is there food and beverages available?', "We have a selection of snacks and beverages available at the lounge. Check with our staff for today's menu."],
            ];
            foreach ($faqs as $i => [$q, $a]) {
                Faq::query()->create(['question' => $q, 'answer' => $a, 'sort_order' => $i + 1]);
            }
        }

        if (Review::query()->count() === 0) {
            $reviews = [
                ['Arjun Sharma', 5, 'Best gaming lounge in the city! The PS5 setups are amazing, screens are huge and the place is super clean. Definitely coming back every weekend!'],
                ['Priya Patel', 5, 'Loved the experience! Played FC 25 and Spider-Man 2 — both looked incredible on those 4K screens. The staff is very friendly too.'],
                ['Rahul Kumar', 5, 'Great place to hang out with friends. The squad pricing is really worth it. 4 of us played for 2 hours and it was totally affordable!'],
                ['Neha Singh', 4, 'Amazing setup and premium feel. The real-time slot availability on the website is super convenient — no need to call and ask.'],
                ['Vikram Reddy', 5, 'Played Tekken 8 and Mortal Kombat here — the controllers are in perfect condition and the TV quality is top notch. Highly recommend!'],
                ['Ananya Gupta', 5, 'Came here for a birthday celebration with friends. The staff arranged everything perfectly. Will definitely visit again!'],
            ];
            foreach ($reviews as $i => [$name, $rating, $text]) {
                Review::query()->create([
                    'reviewer_name' => $name, 'rating' => $rating,
                    'review_text' => $text, 'sort_order' => $i + 1,
                ]);
            }
        }
    }
}
