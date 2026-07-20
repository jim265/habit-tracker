<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Exception;

class TrackingController extends Controller
{
    protected TrackingService $trackingService;

    public function __construct(TrackingService $trackingService)
    {
        $this->trackingService = $trackingService;
    }

    /**
     * Mark a habit as complete for a given date.
     */
    public function complete(Request $request, Habit $habit)
    {
        Gate::authorize('update', $habit);

        $request->validate([
            'date' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->trackingService->complete(
                $habit, 
                $request->input('date'), 
                $request->input('notes')
            );

            return redirect()->back()->with('success', 'Habit marked as completed!');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Mark a habit as incomplete for a given date.
     */
    public function incomplete(Request $request, Habit $habit)
    {
        Gate::authorize('update', $habit);

        $request->validate([
            'date' => ['required', 'date', 'before_or_equal:today'],
        ]);

        try {
            $this->trackingService->incomplete($habit, $request->input('date'));

            return redirect()->back()->with('success', 'Habit marked as incomplete.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
