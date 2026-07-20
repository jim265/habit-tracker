@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold h2 mb-1"><i class="bi bi-cpu me-1 text-primary"></i> AI Habits Coach</h1>
    <p class="text-muted">Analyze your consistency patterns and get personalized, data-backed routines advice.</p>
</div>

<div class="row g-4">
    <!-- Action Column -->
    <div class="col-md-4">
        <div class="card p-4 text-center">
            <div class="bg-primary-subtle text-primary rounded-circle p-3 mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                <i class="bi bi-robot fs-2"></i>
            </div>
            <h5 class="fw-bold">Ready to analyze?</h5>
            <p class="text-muted fs-7">Our local engine will review your completion frequencies, streaks, and target history to formulate coaching recommendations.</p>

            <form action="{{ route('ai_coach.analyze') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="btn btn-primary w-100 py-2.5">
                    <i class="bi bi-magic me-1"></i> Analyze My Habits
                </button>
            </form>
        </div>
    </div>

    <!-- Suggestions Column -->
    <div class="col-md-8">
        @if(isset($suggestions))
            <div class="card p-4 mb-4 border-start border-primary border-4">
                <h5 class="fw-bold text-primary"><i class="bi bi-chat-square-quote me-1"></i> Executive Summary</h5>
                <p class="lead fs-6 mb-0 mt-2 text-dark">{{ $suggestions['summary'] }}</p>
            </div>

            <!-- Consistent Habits -->
            <div class="card p-4 mb-4">
                <h5 class="fw-bold mb-3 text-success"><i class="bi bi-check-circle-fill me-1"></i> Habits of Strength (Consistency &ge; 75%)</h5>
                @if(count($suggestions['consistent_habits']) === 0)
                    <p class="text-muted mb-0 fs-7">No habits currently meet the 75% consistency threshold. Establish a routine and track daily to build momentum.</p>
                @else
                    <div class="row g-3">
                        @foreach($suggestions['consistent_habits'] as $item)
                            <div class="col-md-6">
                                <div class="p-3 rounded border border-success-subtle bg-success bg-opacity-5">
                                    <h6 class="fw-bold mb-1">{{ $item['title'] }}</h6>
                                    <span class="badge bg-success mb-2">{{ $item['rate'] }}% Consistent</span>
                                    <p class="fs-8 text-secondary mb-0">{{ $item['message'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Missed Habits -->
            <div class="card p-4 mb-4">
                <h5 class="fw-bold mb-3 text-warning"><i class="bi bi-exclamation-triangle-fill me-1"></i> Areas of Improvement (Consistency &lt; 75%)</h5>
                @if(count($suggestions['missed_habits']) === 0)
                    <p class="text-muted mb-0 fs-7">Amazing! None of your habits fall below the 75% threshold. You are highly consistent!</p>
                @else
                    <div class="row g-3">
                        @foreach($suggestions['missed_habits'] as $item)
                            <div class="col-md-6">
                                <div class="p-3 rounded border border-warning-subtle bg-warning bg-opacity-5">
                                    <h6 class="fw-bold mb-1">{{ $item['title'] }}</h6>
                                    <span class="badge bg-warning text-dark mb-2">{{ $item['rate'] }}% Consistent</span>
                                    <p class="fs-8 text-secondary mb-0">{{ $item['message'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Best Time & Streak Improvement Suggestions -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card p-4 h-100">
                        <h5 class="fw-bold mb-3 text-primary"><i class="bi bi-clock me-1"></i> Timing Strategy</h5>
                        <ul class="list-unstyled mb-0">
                            @foreach($suggestions['time_suggestions'] as $item)
                                <li class="mb-3">
                                    <h6 class="fw-bold mb-1 fs-7">{{ $item['title'] }}</h6>
                                    <p class="fs-8 text-muted mb-0">{{ $item['message'] }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-4 h-100">
                        <h5 class="fw-bold mb-3 text-danger"><i class="bi bi-fire me-1"></i> Streak Guardians</h5>
                        @if(count($suggestions['streak_tips']) === 0)
                            <p class="text-muted fs-7">No active streak tips. Keep recording check-ins to unlock recommendations.</p>
                        @else
                            <ul class="list-unstyled mb-0">
                                @foreach($suggestions['streak_tips'] as $tip)
                                    <li class="d-flex align-items-start mb-3">
                                        <i class="bi bi-arrow-right-short text-danger fs-5 me-1"></i>
                                        <span class="fs-8 text-secondary">{{ $tip }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Motivation Quotes/Tips -->
            <div class="card p-4">
                <h5 class="fw-bold mb-3 text-info"><i class="bi bi-chat-left-heart-fill me-1 text-info"></i> Coach's Mental Frameworks</h5>
                <div class="row g-3">
                    @foreach($suggestions['motivation_tips'] as $tip)
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded h-100">
                                <i class="bi bi-quote text-info fs-4"></i>
                                <p class="fs-8 text-secondary mt-1 mb-0">{{ $tip }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        @else
            <!-- Placeholder before run -->
            <div class="card p-5 text-center bg-light border-0">
                <i class="bi bi-clipboard-pulse text-muted fs-1 mb-3"></i>
                <h5 class="fw-bold">No Analysis Performed</h5>
                <p class="text-muted max-w-400 mx-auto">Click the "Analyze My Habits" button on the left to evaluate your tracking data and review coaching recommendations.</p>
            </div>
        @endif
    </div>
</div>
@endsection
