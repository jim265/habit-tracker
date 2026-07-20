@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="fw-bold h2 mb-1">My Habits</h1>
        <p class="text-muted">Create, manage, and view your routine goals.</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createHabitModal">
        <i class="bi bi-plus-lg me-1"></i> Add Habit
    </button>
</div>

<!-- Filters & Search -->
<div class="card p-3 mb-4">
    <form action="{{ route('habits.index') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label fw-semibold fs-8 text-muted">Search</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Search habits..." value="{{ request('search') }}">
            </div>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label fw-semibold fs-8 text-muted">Frequency</label>
            <select name="frequency" class="form-select">
                <option value="">All Frequencies</option>
                <option value="daily" {{ request('frequency') === 'daily' ? 'selected' : '' }}>Daily</option>
                <option value="weekly" {{ request('frequency') === 'weekly' ? 'selected' : '' }}>Weekly</option>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label fw-semibold fs-8 text-muted">Status</label>
            <select name="status" class="form-select">
                <option value="active" {{ request('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                <option value="trash" {{ request('status') === 'trash' ? 'selected' : '' }}>Trashed</option>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label fw-semibold fs-8 text-muted">Sort By</label>
            <select name="sort_by" class="form-select">
                <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>Date Created</option>
                <option value="title" {{ request('sort_by') === 'title' ? 'selected' : '' }}>Name</option>
                <option value="frequency" {{ request('sort_by') === 'frequency' ? 'selected' : '' }}>Frequency</option>
            </select>
        </div>

        <div class="col-6 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary w-100">Apply</button>
            <a href="{{ route('habits.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<!-- Habits Grid -->
<div class="row g-4">
    @if($habits->isEmpty())
        <div class="col-12">
            <div class="card p-5 text-center">
                <i class="bi bi-patch-question text-muted fs-1"></i>
                <h5 class="fw-bold mt-3">No habits found</h5>
                <p class="text-muted">Try adjusting your filters, search term, or create a new habit.</p>
            </div>
        </div>
    @else
        @foreach($habits as $habit)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                        <span class="badge bg-{{ $habit->color }}-subtle text-{{ $habit->color }} border px-2 py-1 fs-8">
                            {{ ucfirst($habit->frequency) }}
                        </span>
                        
                        <div class="dropdown">
                            <button class="btn btn-link text-muted p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm">
                                <li>
                                    <a class="dropdown-item" href="{{ route('habits.show', $habit) }}">
                                        <i class="bi bi-eye me-2"></i> View History
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('habits.edit', $habit) }}">
                                        <i class="bi bi-pencil me-2"></i> Edit
                                    </a>
                                </li>
                                @if($habit->status === 'active')
                                    <li>
                                        <form action="{{ route('habits.archive', $habit) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="dropdown-item">
                                                <i class="bi bi-archive me-2"></i> Archive
                                            </button>
                                        </form>
                                    </li>
                                @else
                                    <li>
                                        <form action="{{ route('habits.restore', $habit) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="dropdown-item">
                                                <i class="bi bi-archive-fill me-2 text-success"></i> Activate
                                            </button>
                                        </form>
                                    </li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('habits.destroy', $habit) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this habit?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-trash me-2"></i> Delete
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-{{ $habit->color }}-subtle text-{{ $habit->color }} rounded-circle p-2.5 me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                <i class="bi bi-{{ $habit->icon }} fs-5"></i>
                            </div>
                            <h5 class="fw-bold mb-0 text-truncate" style="max-width: 180px;">{{ $habit->title }}</h5>
                        </div>
                        
                        <p class="text-muted fs-7 line-clamp-2 mb-3 h-40" style="min-height: 40px;">
                            {{ $habit->description ?? 'No description provided.' }}
                        </p>

                        <div class="d-flex align-items-center justify-content-between border-top border-light-subtle pt-3">
                            <div>
                                <span class="fs-8 text-muted d-block">Streak</span>
                                <span class="fw-bold text-warning">
                                    <i class="bi bi-fire"></i> {{ $habit->streak ? $habit->streak->current_streak : 0 }} days
                                </span>
                            </div>
                            <div>
                                <span class="fs-8 text-muted d-block">Target Count</span>
                                <span class="fw-bold text-secondary">
                                    {{ $habit->target_count }}x / {{ $habit->frequency === 'daily' ? 'day' : 'week' }}
                                </span>
                            </div>
                            <div>
                                <span class="fs-8 text-muted d-block">Reminder</span>
                                <span class="fw-bold text-primary">
                                    <i class="bi bi-alarm"></i> {{ $habit->reminder_time ? \Carbon\Carbon::parse($habit->reminder_time)->format('g:i A') : 'None' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

<!-- Pagination -->
<div class="mt-4 d-flex justify-content-center">
    {{ $habits->links() }}
</div>

<!-- Create Habit Modal -->
<div class="modal fade" id="createHabitModal" tabindex="-1" aria-labelledby="createHabitModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('habits.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white border-0">
                    <h5 class="modal-title fw-bold" id="createHabitModalLabel">Create New Habit</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Habit Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g., Drink Water" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Optional details..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Color Theme</label>
                            <select name="color" class="form-select">
                                <option value="primary" class="text-primary">Blue</option>
                                <option value="success" class="text-success">Green</option>
                                <option value="danger" class="text-danger">Red</option>
                                <option value="warning" class="text-warning">Orange</option>
                                <option value="info" class="text-info">Cyan</option>
                                <option value="dark" class="text-dark">Black</option>
                                <option value="secondary" class="text-secondary">Gray</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Icon</label>
                            <select name="icon" class="form-select">
                                <option value="check-circle">Check Circle</option>
                                <option value="activity">Pulse</option>
                                <option value="book">Book</option>
                                <option value="cup-hot">Cup</option>
                                <option value="bicycle">Bicycle</option>
                                <option value="heart">Heart</option>
                                <option value="moon">Moon</option>
                                <option value="sun">Sun</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Frequency</label>
                            <select name="frequency" class="form-select">
                                <option value="daily">Daily</option>
                                <option value="weekly">Weekly</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Target Count</label>
                            <input type="number" name="target_count" class="form-control" min="1" max="100" value="1" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Reminder Time</label>
                        <input type="time" name="reminder_time" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Habit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
