<?php

namespace App\Services;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class HabitService
{
    /**
     * Create a new habit for a user.
     */
    public function create(User $user, array $data): Habit
    {
        return $user->habits()->create($data);
    }

    /**
     * Update an existing habit.
     */
    public function update(Habit $habit, array $data): Habit
    {
        $habit->update($data);
        return $habit;
    }

    /**
     * Delete (soft-delete) a habit.
     */
    public function delete(Habit $habit): void
    {
        $habit->delete();
    }

    /**
     * Archive a habit.
     */
    public function archive(Habit $habit): Habit
    {
        $habit->update(['status' => 'archived']);
        return $habit;
    }

    /**
     * Restore an archived habit.
     */
    public function restore(Habit $habit): Habit
    {
        $habit->update(['status' => 'active']);
        return $habit;
    }

    /**
     * Get paginated habits for a user with filters and sorting.
     */
    public function getFilteredHabits(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = $user->habits()->with('streak');

        // Search by title or description
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by frequency (daily/weekly)
        if (!empty($filters['frequency'])) {
            $query->where('frequency', $filters['frequency']);
        }

        // Filter by status (active/archived/deleted)
        if (!empty($filters['status'])) {
            if ($filters['status'] === 'archived') {
                $query->where('status', 'archived');
            } elseif ($filters['status'] === 'trash') {
                $query->onlyTrashed();
            } else {
                $query->where('status', 'active');
            }
        } else {
            // Default to active
            $query->where('status', 'active');
        }

        // Sort habits
        $sortField = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['order'] ?? 'desc';

        $validSortFields = ['title', 'created_at', 'status', 'frequency'];
        if (in_array($sortField, $validSortFields)) {
            $query->orderBy($sortField, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($filters['per_page'] ?? 10)->withQueryString();
    }
}
