@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('habits.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
        <i class="bi bi-arrow-left"></i> Back to Habits
    </a>
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <div class="bg-{{ $habit->color }}-subtle text-{{ $habit->color }} rounded-circle p-2.5 me-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                <i class="bi bi-{{ $habit->icon }} fs-3"></i>
            </div>
            <div>
                <h1 class="fw-bold h2 mb-1">{{ $habit->title }}</h1>
                <p class="text-muted mb-0">Frequency: <span class="badge bg-secondary">{{ ucfirst($habit->frequency) }}</span></p>
            </div>
        </div>
        <div>
            <a href="{{ route('habits.edit', $habit) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i> Edit Habit
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Stats Column -->
    <div class="col-md-4">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold mb-3">Habit Details</h5>
            <p class="text-muted fs-7 mb-4">{{ $habit->description ?? 'No description provided.' }}</p>

            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                    <span class="text-muted"><i class="bi bi-fire me-1 text-warning"></i> Current Streak</span>
                    <span class="fw-bold text-warning">{{ $habit->streak ? $habit->streak->current_streak : 0 }} days</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                    <span class="text-muted"><i class="bi bi-trophy me-1 text-danger"></i> Longest Streak</span>
                    <span class="fw-bold text-danger">{{ $habit->streak ? $habit->streak->longest_streak : 0 }} days</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                    <span class="text-muted"><i class="bi bi-calendar-check me-1 text-success"></i> Target</span>
                    <span class="fw-bold text-secondary">{{ $habit->target_count }} times / {{ $habit->frequency }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                    <span class="text-muted"><i class="bi bi-alarm me-1 text-primary"></i> Reminder Time</span>
                    <span class="fw-bold text-primary">{{ $habit->reminder_time ? \Carbon\Carbon::parse($habit->reminder_time)->format('g:i A') : 'None' }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2.5">
                    <span class="text-muted"><i class="bi bi-info-circle me-1"></i> Status</span>
                    <span class="badge bg-{{ $habit->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($habit->status) }}</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- History Column -->
    <div class="col-md-8">
        <div class="card p-4">
            <h5 class="fw-bold mb-4">Completions History</h5>

            @if($completions->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x text-muted fs-1"></i>
                    <p class="mt-3 mb-0">No completion logs recorded yet.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Checked At</th>
                                <th>Notes</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($completions as $completion)
                                <tr>
                                    <td>
                                        <span class="fw-bold">{{ $completion->completed_at->format('F d, Y') }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted fs-7">{{ $completion->created_at->format('g:i A') }}</span>
                                    </td>
                                    <td>
                                        @if($completion->notes)
                                            <span class="text-secondary fs-7 italic">"{{ $completion->notes }}"</span>
                                        @else
                                            <span class="text-muted fs-8">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('habits.incomplete', $habit) }}" method="POST" onsubmit="return confirm('Remove this completion log?');">
                                            @csrf
                                            <input type="hidden" name="date" value="{{ $completion->completed_at->toDateString() }}">
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $completions->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
