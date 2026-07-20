<?php

namespace App\Services;

use App\Models\Habit;
use App\Models\UserStreak;
use Carbon\Carbon;

class StreakService
{
    /**
     * Recalculate and update the streak for a specific habit.
     * This processes the complete history of completions to ensure streak accuracy.
     */
    public function recalculateStreak(Habit $habit): UserStreak
    {
        // Get completions as models to ensure the 'completed_at' cast is applied
        $completions = $habit->completions()
            ->orderBy('completed_at', 'asc')
            ->get()
            ->map(fn($completion) => Carbon::parse($completion->completed_at)->startOfDay());

        $currentStreak = 0;
        $longestStreak = 0;
        $lastCompletedAt = null;

        if ($completions->isNotEmpty()) {
            if ($habit->frequency === 'daily') {
                list($currentStreak, $longestStreak) = $this->calculateDailyStreaks($completions);
            } else {
                list($currentStreak, $longestStreak) = $this->calculateWeeklyStreaks($completions);
            }
            $lastCompletedAt = $completions->last();
        }

        $streak = UserStreak::updateOrCreate(
            ['habit_id' => $habit->id],
            [
                'user_id' => $habit->user_id,
                'current_streak' => $currentStreak,
                'longest_streak' => $longestStreak,
                'last_completed_at' => $lastCompletedAt ? $lastCompletedAt->toDateString() : null,
            ]
        );

        return $streak;
    }

    /**
     * Calculate streaks for daily habits.
     */
    private function calculateDailyStreaks($completions): array
    {
        $current = 0;
        $longest = 0;
        $prevDate = null;

        foreach ($completions as $date) {
            if ($prevDate === null) {
                $current = 1;
            } else {
                // Cast to integer to prevent strict type check failures on floats
                $diff = (int) abs($date->diffInDays($prevDate));

                if ($diff === 1) {
                    // Consecutive day
                    $current++;
                } elseif ($diff > 1) {
                    // Missed day(s), reset streak
                    $current = 1;
                }
                // If diff is 0, it means duplicate completions on the same day, which we ignore/prevent.
            }
            
            if ($current > $longest) {
                $longest = $current;
            }

            $prevDate = $date;
        }

        // Check if the streak has expired (i.e. was not completed yesterday or today)
        if ($prevDate !== null) {
            $today = Carbon::today()->startOfDay();
            $diffFromLast = (int) abs($today->diffInDays($prevDate));
            if ($diffFromLast > 1) {
                $current = 0; // Streak broken because they missed yesterday and today
            }
        }

        return [$current, $longest];
    }

    /**
     * Calculate streaks for weekly habits.
     */
    private function calculateWeeklyStreaks($completions): array
    {
        $current = 0;
        $longest = 0;
        $prevWeek = null;

        foreach ($completions as $date) {
            // Get week representation
            $weekYear = $date->format('o-W');

            if ($prevWeek === null) {
                $current = 1;
            } else {
                // Parse the previous week and compare
                $prevWeekCarbon = Carbon::parse($date)->setISODate(
                    (int) substr($prevWeek, 0, 4),
                    (int) substr($prevWeek, 5, 2)
                )->startOfDay();
                
                $diffInWeeks = (int) abs($date->diffInWeeks($prevWeekCarbon));

                if ($diffInWeeks === 1) {
                    $current++;
                } elseif ($diffInWeeks > 1) {
                    $current = 1;
                }
            }

            if ($current > $longest) {
                $longest = $current;
            }

            $prevWeek = $weekYear;
        }

        // Check if weekly streak has expired (i.e. last completion was more than 1 week ago)
        if ($prevWeek !== null) {
            $lastCompletedWeek = Carbon::parse($completions->last())->startOfDay();
            $diffFromLast = (int) abs(Carbon::today()->startOfDay()->diffInWeeks($lastCompletedWeek));
            if ($diffFromLast > 1) {
                $current = 0; // Streak broken
            }
        }

        return [$current, $longest];
    }
}
