<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected AnalyticsService $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    /**
     * Display the main user dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Fetch dashboard metrics
        $metrics = $this->analyticsService->getDashboardMetrics($user);

        // Fetch active habits and attach whether they are completed today
        $today = Carbon::today()->toDateString();
        $habits = $user->habits()
            ->active()
            ->with(['completions' => function ($query) use ($today) {
                $query->where('completed_at', $today);
            }, 'streak'])
            ->get()
            ->map(function ($habit) {
                $habit->completed_today = $habit->completions->isNotEmpty();
                return $habit;
            });

        return view('dashboard', compact('metrics', 'habits'));
    }
}
