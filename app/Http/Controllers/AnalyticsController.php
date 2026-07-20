<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    protected AnalyticsService $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    /**
     * Display the analytics charts and heatmap.
     */
    public function index(Request $request)
    {
        $chartData = $this->analyticsService->getAnalyticsData($request->user());

        return view('analytics', compact('chartData'));
    }
}
