<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHabitRequest;
use App\Http\Requests\UpdateHabitRequest;
use App\Models\Habit;
use App\Services\HabitService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class HabitController extends Controller
{
    protected HabitService $habitService;

    public function __construct(HabitService $habitService)
    {
        $this->habitService = $habitService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'frequency', 'status', 'sort_by', 'order']);
        $habits = $this->habitService->getFilteredHabits($request->user(), $filters);

        return view('habits.index', compact('habits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('habits.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHabitRequest $request)
    {
        $this->habitService->create($request->user(), $request->validated());

        return redirect()->route('habits.index')
            ->with('success', 'Habit created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Habit $habit)
    {
        Gate::authorize('view', $habit);

        // Fetch history (last 30 completions)
        $completions = $habit->completions()->orderBy('completed_at', 'desc')->paginate(10);

        return view('habits.show', compact('habit', 'completions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Habit $habit)
    {
        Gate::authorize('update', $habit);

        return view('habits.edit', compact('habit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateHabitRequest $request, Habit $habit)
    {
        Gate::authorize('update', $habit);

        $this->habitService->update($habit, $request->validated());

        return redirect()->route('habits.index')
            ->with('success', 'Habit updated successfully.');
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(Habit $habit)
    {
        Gate::authorize('delete', $habit);

        $this->habitService->delete($habit);

        return redirect()->route('habits.index')
            ->with('success', 'Habit moved to trash.');
    }

    /**
     * Archive the specified habit.
     */
    public function archive(Habit $habit)
    {
        Gate::authorize('update', $habit);

        $this->habitService->archive($habit);

        return redirect()->route('habits.index')
            ->with('success', 'Habit archived successfully.');
    }

    /**
     * Restore the specified habit from archive.
     */
    public function restore(Habit $habit)
    {
        Gate::authorize('update', $habit);

        $this->habitService->restore($habit);

        return redirect()->route('habits.index')
            ->with('success', 'Habit restored successfully.');
    }
}
