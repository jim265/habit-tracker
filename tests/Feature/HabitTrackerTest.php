<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Habit;
use App\Services\TrackingService;
use App\Services\StreakService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HabitTrackerTest extends TestCase
{
    use RefreshDatabase;

    protected TrackingService $trackingService;
    protected StreakService $streakService;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->streakService = new StreakService();
        $this->trackingService = new TrackingService($this->streakService);
    }

    /** @test */
    public function a_user_can_complete_a_habit_and_it_records_successfully()
    {
        $user = User::factory()->create();
        $habit = $user->habits()->create([
            'title' => 'Read Books',
            'frequency' => 'daily',
            'target_count' => 1,
            'color' => 'primary',
            'icon' => 'book',
        ]);

        $today = Carbon::today()->toDateString();
        
        $completion = $this->trackingService->complete($habit, $today, 'Finished chapter 1');

        $this->assertDatabaseHas('habit_completions', [
            'habit_id' => $habit->id,
            'notes' => 'Finished chapter 1',
        ]);

        // Check that streak is updated
        $this->assertDatabaseHas('user_streaks', [
            'habit_id' => $habit->id,
            'current_streak' => 1,
            'longest_streak' => 1,
        ]);
    }

    /** @test */
    public function duplicate_completions_for_the_same_day_are_prevented()
    {
        $user = User::factory()->create();
        $habit = $user->habits()->create([
            'title' => 'Drink Water',
            'frequency' => 'daily',
            'target_count' => 1,
        ]);

        $today = Carbon::today()->toDateString();

        // First completion succeeds
        $this->trackingService->complete($habit, $today);

        // Second completion throws exception
        $this->expectException(\Exception::class);
        $this->trackingService->complete($habit, $today);
    }

    /** @test */
    public function streaks_are_recalculated_properly_when_consecutive_days_are_tracked()
    {
        $user = User::factory()->create();
        $habit = $user->habits()->create([
            'title' => 'Meditate',
            'frequency' => 'daily',
            'target_count' => 1,
        ]);

        $yesterday = Carbon::yesterday()->toDateString();
        $today = Carbon::today()->toDateString();

        // Complete yesterday
        $this->trackingService->complete($habit, $yesterday);
        
        // Complete today
        $this->trackingService->complete($habit, $today);

        $this->assertDatabaseHas('user_streaks', [
            'habit_id' => $habit->id,
            'current_streak' => 2,
            'longest_streak' => 2,
        ]);
    }
}
