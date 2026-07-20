<?php

namespace App\Services;

use App\Models\Habit;
use App\Models\HabitCompletion;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class TrackingService
{
    protected StreakService $streakService;

    public function __construct(StreakService $streakService)
    {
        $this->streakService = $streakService;
    }

    /**
     * Mark a habit as complete for a specific date.
     */
    public function complete(Habit $habit, string $date, ?string $notes = null): HabitCompletion
    {
        $completedDate = Carbon::parse($date)->toDateString();

        // Prevent duplicate completion for the same day
        $exists = $habit->completions()->where('completed_at', $completedDate)->exists();
        if ($exists) {
            throw new Exception("Habit has already been completed on this day.");
        }

        return DB::transaction(function () use ($habit, $completedDate, $notes) {
            $completion = $habit->completions()->create([
                'completed_at' => $completedDate,
                'notes' => $notes,
            ]);

            // Recalculate streak
            $this->streakService->recalculateStreak($habit);

            return $completion;
        });
    }

    /**
     * Mark a habit as incomplete for a specific date (delete completion).
     */
    public function incomplete(Habit $habit, string $date): void
    {
        $completedDate = Carbon::parse($date)->toDateString();

        DB::transaction(function () use ($habit, $completedDate) {
            $habit->completions()->where('completed_at', $completedDate)->delete();

            // Recalculate streak
            $this->streakService->recalculateStreak($habit);
        });
    }
}
