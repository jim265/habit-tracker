<?php

namespace App\Services;

use App\Models\User;
use App\Models\Habit;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * Get summary metrics for the user's dashboard.
     */
    public function getDashboardMetrics(User $user): array
    {
        $today = Carbon::today()->toDateString();
        
        $totalHabitsCount = $user->habits()->active()->count();
        
        // Count completions today
        $completedTodayCount = $user->completions()
            ->where('completed_at', $today)
            ->whereHas('habit', function ($query) {
                $query->active();
            })
            ->count();
            
        $pendingHabitsCount = max(0, $totalHabitsCount - $completedTodayCount);
        
        // Get streaks
        $streaks = $user->streaks;
        $currentStreak = $streaks->max('current_streak') ?? 0;
        $longestStreak = $streaks->max('longest_streak') ?? 0;

        // Overall Completion Percentage
        $totalPossibleCompletions = $totalHabitsCount * 30; // Let's base on past 30 days
        $actualCompletionsCount = $user->completions()
            ->where('completed_at', '>=', Carbon::now()->subDays(30)->toDateString())
            ->count();
        
        $completionPercentage = $totalPossibleCompletions > 0 
            ? round(($actualCompletionsCount / $totalPossibleCompletions) * 100, 1) 
            : 0;

        // Welcome message greeting
        $hour = Carbon::now()->hour;
        if ($hour < 12) {
            $greeting = "Good morning";
        } elseif ($hour < 17) {
            $greeting = "Good afternoon";
        } else {
            $greeting = "Good evening";
        }

        // Recent activities (last 5 completions)
        $recentActivities = $user->completions()
            ->with('habit')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return [
            'greeting' => $greeting,
            'total_habits' => $totalHabitsCount,
            'completed_today' => $completedTodayCount,
            'pending_habits' => $pendingHabitsCount,
            'current_streak' => $currentStreak,
            'longest_streak' => $longestStreak,
            'completion_percentage' => min(100, $completionPercentage),
            'recent_activities' => $recentActivities,
        ];
    }

    /**
     * Get progress data for Chart.js analytics.
     */
    public function getAnalyticsData(User $user): array
    {
        $now = Carbon::now();

        // 1. Daily Progress (Past 15 days)
        $dailyLabels = [];
        $dailyValues = [];
        for ($i = 14; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i)->toDateString();
            $dailyLabels[] = Carbon::parse($date)->format('M d');
            $dailyValues[] = $user->completions()->where('completed_at', $date)->count();
        }

        // 2. Weekly Progress (Past 8 weeks)
        $weeklyLabels = [];
        $weeklyValues = [];
        for ($i = 7; $i >= 0; $i--) {
            $startOfWeek = Carbon::now()->subWeeks($i)->startOfWeek();
            $endOfWeek = Carbon::now()->subWeeks($i)->endOfWeek();
            $weeklyLabels[] = "Wk " . $startOfWeek->format('W');
            $weeklyValues[] = $user->completions()
                ->whereBetween('completed_at', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
                ->count();
        }

        // 3. Monthly Progress (Current Year)
        $monthlyLabels = [];
        $monthlyValues = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthlyLabels[] = $month->format('M');
            $monthlyValues[] = $user->completions()
                ->whereMonth('completed_at', $month->month)
                ->whereYear('completed_at', $month->year)
                ->count();
        }

        // 4. Habit Completion Rates (Active Habits)
        $habits = $user->habits()->active()->get();
        $habitLabels = [];
        $habitRates = [];
        $habitStreaksCurrent = [];
        $habitStreaksLongest = [];

        foreach ($habits as $habit) {
            $habitLabels[] = $habit->title;
            
            // Calculate completion rate over the last 30 days
            $completionsCount = $habit->completions()
                ->where('completed_at', '>=', Carbon::now()->subDays(30)->toDateString())
                ->count();
            
            $targetPossible = $habit->frequency === 'daily' ? 30 : 4;
            $rate = $targetPossible > 0 ? round(($completionsCount / $targetPossible) * 100, 1) : 0;
            $habitRates[] = min(100, $rate);

            // Streak trend
            $streak = $habit->streak;
            $habitStreaksCurrent[] = $streak ? $streak->current_streak : 0;
            $habitStreaksLongest[] = $streak ? $streak->longest_streak : 0;
        }

        // 5. Calendar Heatmap (Last 30 Days completions count grouped by date)
        // Query HabitCompletion directly to avoid hasManyThrough adding extra SELECT columns
        // that conflict with MySQL's ONLY_FULL_GROUP_BY mode.
        $habitIds = $user->habits()->pluck('id');
        $heatmapData = \App\Models\HabitCompletion::whereIn('habit_id', $habitIds)
            ->where('completed_at', '>=', Carbon::now()->subDays(30)->toDateString())
            ->select('completed_at', DB::raw('count(*) as count'))
            ->groupBy('completed_at')
            ->get()
            ->pluck('count', 'completed_at')
            ->toArray();

        return [
            'daily' => [
                'labels' => $dailyLabels,
                'data' => $dailyValues,
            ],
            'weekly' => [
                'labels' => $weeklyLabels,
                'data' => $weeklyValues,
            ],
            'monthly' => [
                'labels' => $monthlyLabels,
                'data' => $monthlyValues,
            ],
            'habit_completion_rates' => [
                'labels' => $habitLabels,
                'data' => $habitRates,
            ],
            'habit_streaks' => [
                'labels' => $habitLabels,
                'current' => $habitStreaksCurrent,
                'longest' => $habitStreaksLongest,
            ],
            'heatmap' => $heatmapData,
        ];
    }
}
