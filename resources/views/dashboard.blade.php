@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h1 class="fw-bold h2 mb-1">{{ $metrics['greeting'] }}, {{ Auth::user()->name }}!</h1>
                <p class="text-muted">Here is your habit tracking overview for today.</p>
            </div>
            <div>
                <span class="badge bg-light text-dark border p-2">
                    <i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::now()->format('F d, Y') }}
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase fs-7 fw-semibold">Total Habits</span>
                    <h3 class="fw-bold mb-0 mt-1">{{ $metrics['total_habits'] }}</h3>
                </div>
                <div class="bg-primary-subtle text-primary rounded p-3">
                    <i class="bi bi-journal-text fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase fs-7 fw-semibold">Completed Today</span>
                    <h3 class="fw-bold mb-0 mt-1 text-success">{{ $metrics['completed_today'] }}</h3>
                </div>
                <div class="bg-success-subtle text-success rounded p-3">
                    <i class="bi bi-check2-circle fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase fs-7 fw-semibold">Active Streak</span>
                    <h3 class="fw-bold mb-0 mt-1 text-warning">
                        {{ $metrics['current_streak'] }} <span class="fs-6 fw-normal text-muted">days</span>
                    </h3>
                </div>
                <div class="bg-warning-subtle text-warning rounded p-3">
                    <i class="bi bi-fire fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase fs-7 fw-semibold">Longest Streak</span>
                    <h3 class="fw-bold mb-0 mt-1 text-danger">
                        {{ $metrics['longest_streak'] }} <span class="fs-6 fw-normal text-muted">days</span>
                    </h3>
                </div>
                <div class="bg-danger-subtle text-danger rounded p-3">
                    <i class="bi bi-trophy fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Progress Bar -->
    <div class="col-md-12">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Overall Completion Consistency (Last 30 Days)</h5>
            <div class="progress" style="height: 24px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: {{ $metrics['completion_percentage'] }}%;" aria-valuenow="{{ $metrics['completion_percentage'] }}" aria-valuemin="0" aria-valuemax="100">{{ $metrics['completion_percentage'] }}%</div>
            </div>
            <p class="text-muted fs-7 mt-2 mb-0">Note: Calculated based on your completions relative to your total active daily habits.</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Daily Habit Checklist -->
    <div class="col-lg-8">
        <div class="card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bold mb-0">Today's Habits Checklist</h5>
                <a href="{{ route('habits.index') }}" class="btn btn-outline-primary btn-sm">Manage Habits</a>
            </div>

            @if($habits->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-journal-check text-muted fs-1"></i>
                    <p class="mt-3 mb-0">You don't have any active habits. <a href="{{ route('habits.index') }}">Create one now!</a></p>
                </div>
            @else
                <div class="list-group list-group-flush">
                    @foreach($habits as $habit)
                        <div class="list-group-item d-flex align-items-center justify-content-between py-3 border-bottom border-light-subtle">
                            <div class="d-flex align-items-center">
                                <div class="bg-{{ $habit->color }}-subtle text-{{ $habit->color }} rounded-circle p-2.5 me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                    <i class="bi bi-{{ $habit->icon }} fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 {{ $habit->completed_today ? 'text-decoration-line-through text-muted' : '' }}">
                                        {{ $habit->title }}
                                    </h6>
                                    <div class="d-flex gap-2 align-items-center mt-1">
                                        <span class="badge bg-light text-secondary border fs-8">
                                            {{ ucfirst($habit->frequency) }}
                                        </span>
                                        @if($habit->streak && $habit->streak->current_streak > 0)
                                            <span class="text-warning fs-8 fw-semibold">
                                                <i class="bi bi-fire"></i> {{ $habit->streak->current_streak }} day streak
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center gap-2">
                                @if($habit->completed_today)
                                    <!-- Mark Incomplete -->
                                    <form action="{{ route('habits.incomplete', $habit) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="date" value="{{ \Carbon\Carbon::today()->toDateString() }}">
                                        <button type="submit" class="btn btn-success rounded-pill px-3 py-1.5 btn-sm">
                                            <i class="bi bi-check-lg me-1"></i> Done
                                        </button>
                                    </form>
                                @else
                                    <!-- Mark Complete Simple -->
                                    <form action="{{ route('habits.complete', $habit) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="date" value="{{ \Carbon\Carbon::today()->toDateString() }}">
                                        <button type="submit" class="btn btn-outline-secondary rounded-pill px-3 py-1.5 btn-sm">
                                            Mark Done
                                        </button>
                                    </form>
                                    <!-- Mark Complete with Notes Button -->
                                    <button class="btn btn-outline-primary btn-sm rounded-circle" type="button" data-bs-toggle="collapse" data-bs-target="#notes-{{ $habit->id }}" aria-expanded="false" aria-controls="notes-{{ $habit->id }}">
                                        <i class="bi bi-chat-left-text"></i>
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Collapse for Notes (Only shown if not completed) -->
                        @if(!$habit->completed_today)
                            <div class="collapse mt-2" id="notes-{{ $habit->id }}">
                                <div class="card card-body bg-light border-0 py-2.5">
                                    <form action="{{ route('habits.complete', $habit) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="date" value="{{ \Carbon\Carbon::today()->toDateString() }}">
                                        <div class="input-group input-group-sm">
                                            <input type="text" name="notes" class="form-control" placeholder="Add optional completion notes..." aria-label="Completion notes">
                                            <button class="btn btn-primary" type="submit">Submit & Complete</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="col-lg-4">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-4">Recent Activities</h5>
            
            @if(empty($metrics['recent_activities']) || count($metrics['recent_activities']) === 0)
                <div class="text-center py-5">
                    <i class="bi bi-clock-history text-muted fs-1"></i>
                    <p class="mt-3 mb-0">No recent completions recorded yet.</p>
                </div>
            @else
                <div class="timeline position-relative">
                    @foreach($metrics['recent_activities'] as $activity)
                        @if($activity->habit)
                            <div class="d-flex mb-3 align-items-start">
                                <div class="badge bg-{{ $activity->habit->color }} rounded-circle p-2 me-3">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">{{ $activity->habit->title }}</h6>
                                    <p class="text-muted fs-8 mb-1">
                                        {{ $activity->completed_at->diffForHumans() }}
                                    </p>
                                    @if($activity->notes)
                                        <div class="card p-2 bg-light border-0 fs-8 text-secondary">
                                            <i class="bi bi-quote mb-1"></i> "{{ $activity->notes }}"
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
