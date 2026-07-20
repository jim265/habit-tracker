<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;

class AiCoachService
{
    /**
     * Analyze habit history and generate personalized suggestions.
     * This class can be extended to call OpenAI or other AI endpoints.
     */
    public function generateSuggestions(User $user): array
    {
        $habits = $user->habits()->active()->with(['completions', 'streak'])->get();

        if ($habits->isEmpty()) {
            return [
                'summary' => "You don't have any active habits tracked yet. Let's create some habits to get started!",
                'consistent_habits' => [],
                'missed_habits' => [],
                'time_suggestions' => [],
                'motivation_tips' => [
                    "Start small: pick one simple habit and do it every day.",
                    "Set reminders: choose a time when you are naturally free."
                ],
                'streak_tips' => []
            ];
        }

        $consistentHabits = [];
        $missedHabits = [];
        $timeSuggestions = [];
        $streakTips = [];

        foreach ($habits as $habit) {
            $totalCompletions = $habit->completions->count();
            $streak = $habit->streak;
            $currentStreak = $streak ? $streak->current_streak : 0;
            $longestStreak = $streak ? $streak->longest_streak : 0;

            // Calculate consistency over the past 30 days
            $past30DaysCount = $habit->completions()
                ->where('completed_at', '>=', Carbon::now()->subDays(30)->toDateString())
                ->count();
            
            $targetPossible = $habit->frequency === 'daily' ? 30 : 4;
            $rate = $targetPossible > 0 ? ($past30DaysCount / $targetPossible) * 100 : 0;

            if ($rate >= 75) {
                $consistentHabits[] = [
                    'title' => $habit->title,
                    'rate' => round($rate, 0),
                    'current_streak' => $currentStreak,
                    'message' => "Excellent consistency! You are maintaining a {$currentStreak}-day streak."
                ];
            } else {
                $missedHabits[] = [
                    'title' => $habit->title,
                    'rate' => round($rate, 0),
                    'message' => "Missed frequently. You've completed this only {$past30DaysCount} times in the last 30 days."
                ];
            }

            // Time suggestion
            if ($habit->reminder_time) {
                $timeSuggestions[] = [
                    'title' => $habit->title,
                    'time' => Carbon::parse($habit->reminder_time)->format('g:i A'),
                    'message' => "Your set reminder is at " . Carbon::parse($habit->reminder_time)->format('g:i A') . ". Try completing this habit within 30 minutes of the alarm to build stronger muscle memory."
                ];
            } else {
                $timeSuggestions[] = [
                    'title' => $habit->title,
                    'time' => 'Not set',
                    'message' => "Setting a regular time reminder for '{$habit->title}' can improve your completion rate by up to 50%."
                ];
            }

            // Streak improvement suggestion
            if ($currentStreak > 0 && $currentStreak < 5) {
                $streakTips[] = "You are starting to build momentum with '{$habit->title}' ({$currentStreak}-day streak). Don't break the chain today!";
            } elseif ($currentStreak == 0 && $longestStreak > 0) {
                $streakTips[] = "You previously had a {$longestStreak}-day streak on '{$habit->title}'. Try setting a smaller goal to recover it.";
            }
        }

        // Generic Motivation Tips
        $motivationTips = [
            "Never miss twice: If you miss a day, make it a top priority to complete it the next day.",
            "Habit Stacking: Tie your new habit to an existing one (e.g., 'After I drink my morning coffee, I will meditate for 5 minutes').",
            "Focus on identity, not outcome: Focus on becoming the kind of person who doesn't miss their daily habits."
        ];

        // Overall summary paragraph
        $consistentCount = count($consistentHabits);
        $totalCount = count($habits);
        if ($consistentCount === $totalCount) {
            $summary = "Incredible job! All of your habits are highly consistent. You're building solid routines.";
        } elseif ($consistentCount > 0) {
            $summary = "You're doing great with {$consistentCount} of your {$totalCount} habits, but a few could use a bit more focus. Check the suggestions below to level up.";
        } else {
            $summary = "You're in the building phase! Don't get discouraged by low consistency. Let's focus on one habit at a time and establish a streak.";
        }

        return [
            'summary' => $summary,
            'consistent_habits' => $consistentHabits,
            'missed_habits' => $missedHabits,
            'time_suggestions' => $timeSuggestions,
            'motivation_tips' => $motivationTips,
            'streak_tips' => $streakTips
        ];
    }
}
