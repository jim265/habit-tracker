<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Habit;
use App\Services\StreakService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Test User
        $user = User::create([
            'name' => 'Demo User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // 2. Define Habits
        $habitsData = [
            [
                'title' => 'Drink 3L Water',
                'description' => 'Stay hydrated throughout the day.',
                'color' => 'info',
                'icon' => 'cup-hot',
                'frequency' => 'daily',
                'target_count' => 1,
                'reminder_time' => '08:00:00',
            ],
            [
                'title' => 'Read Books',
                'description' => 'Read at least 15 pages of a book.',
                'color' => 'primary',
                'icon' => 'book',
                'frequency' => 'daily',
                'target_count' => 1,
                'reminder_time' => '21:00:00',
            ],
            [
                'title' => 'Gym Workout',
                'description' => 'Strength training or cardio session.',
                'color' => 'danger',
                'icon' => 'activity',
                'frequency' => 'weekly',
                'target_count' => 3,
                'reminder_time' => '18:00:00',
            ],
            [
                'title' => 'Morning Meditate',
                'description' => 'Clear the mind and focus on breathing.',
                'color' => 'success',
                'icon' => 'sun',
                'frequency' => 'daily',
                'target_count' => 1,
                'reminder_time' => '07:00:00',
            ]
        ];

        $streakService = new StreakService();

        // 3. Create Habits and Seeding Completions
        foreach ($habitsData as $data) {
            $habit = $user->habits()->create($data);

            // Generate completions over the past 15 days
            for ($i = 15; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);

                // Skip random days to make data look realistic
                if ($habit->title === 'Drink 3L Water' && $i % 7 === 0) continue;
                if ($habit->title === 'Read Books' && $i % 5 === 0) continue;
                if ($habit->title === 'Gym Workout' && !in_array($date->dayOfWeek, [1, 3, 5])) continue; // Gym only Mon, Wed, Fri
                if ($habit->title === 'Morning Meditate' && $i > 5) continue; // Just started meditating recently

                $habit->completions()->create([
                    'completed_at' => $date->toDateString(),
                    'notes' => $i === 0 ? 'Felt great completing this today!' : 'Done.',
                ]);
            }

            // 4. Initialize Streaks
            $streakService->recalculateStreak($habit);
        }
    }
}
