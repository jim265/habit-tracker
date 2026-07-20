@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold h2 mb-1">Analytics & Insights</h1>
    <p class="text-muted">Analyze your consistency, streaks, and monthly habits progress.</p>
</div>

<!-- Calendar Heatmap Card -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-grid-3x3-gap me-1 text-primary"></i> 30-Day Activity Heatmap</h5>
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                @php
                    $today = \Carbon\Carbon::today();
                @endphp
                <div class="d-flex flex-wrap gap-1">
                    @for ($i = 29; $i >= 0; $i--)
                        @php
                            $dateStr = \Carbon\Carbon::today()->subDays($i)->toDateString();
                            $count = $chartData['heatmap'][$dateStr] ?? 0;
                            
                            // Determine color opacity/shading based on completions count
                            $bgClass = 'bg-light border';
                            if ($count > 0) {
                                if ($count === 1) $bgClass = 'bg-success bg-opacity-25 border-success border-opacity-25';
                                elseif ($count === 2) $bgClass = 'bg-success bg-opacity-50 border-success border-opacity-50';
                                else $bgClass = 'bg-success text-white';
                            }
                        @endphp
                        <div class="rounded d-flex align-items-center justify-content-center fw-bold fs-9 {{ $bgClass }}" 
                             style="width: 32px; height: 32px;" 
                             title="{{ \Carbon\Carbon::parse($dateStr)->format('M d, Y') }}: {{ $count }} completions"
                             data-bs-toggle="tooltip">
                            {{ \Carbon\Carbon::parse($dateStr)->day }}
                        </div>
                    @endfor
                </div>
                <div class="d-flex gap-3 align-items-center mt-3 mt-lg-0">
                    <span class="fs-8 text-muted"><span class="d-inline-block rounded bg-light border me-1" style="width:12px; height:12px;"></span> No activity</span>
                    <span class="fs-8 text-muted"><span class="d-inline-block rounded bg-success bg-opacity-25 border-success me-1" style="width:12px; height:12px;"></span> 1 Done</span>
                    <span class="fs-8 text-muted"><span class="d-inline-block rounded bg-success bg-opacity-75 border-success me-1" style="width:12px; height:12px;"></span> 2 Done</span>
                    <span class="fs-8 text-muted"><span class="d-inline-block rounded bg-success me-1" style="width:12px; height:12px;"></span> 3+ Done</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Daily Progress Line Chart -->
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3">Daily Completions (Past 15 Days)</h5>
            <div style="position: relative; height: 260px;">
                <canvas id="dailyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Habit Completion Rate Card -->
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3">Consistency Rate per Habit (%)</h5>
            <div style="position: relative; height: 260px;">
                <canvas id="rateChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Streak Comparison Chart -->
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3">Streak Comparison: Current vs Longest</h5>
            <div style="position: relative; height: 260px;">
                <canvas id="streakChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Monthly progress bar chart -->
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3">Monthly Completion Overview</h5>
            <div style="position: relative; height: 260px;">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Include Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Init tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })

        // Chart 1: Daily Progress
        const ctxDaily = document.getElementById('dailyChart').getContext('2d');
        new Chart(ctxDaily, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartData['daily']['labels']) !!},
                datasets: [{
                    label: 'Completions',
                    data: {!! json_encode($chartData['daily']['data']) !!},
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    tension: 0.3,
                    fill: true,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        // Chart 2: Completion Rates per Habit
        const ctxRate = document.getElementById('rateChart').getContext('2d');
        new Chart(ctxRate, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartData['habit_completion_rates']['labels']) !!},
                datasets: [{
                    label: 'Consistency Rate (%)',
                    data: {!! json_encode($chartData['habit_completion_rates']['data']) !!},
                    backgroundColor: '#10b981',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                scales: {
                    x: { max: 100, beginAtZero: true }
                }
            }
        });

        // Chart 3: Streaks Comparison
        const ctxStreak = document.getElementById('streakChart').getContext('2d');
        new Chart(ctxStreak, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartData['habit_streaks']['labels']) !!},
                datasets: [
                    {
                        label: 'Current Streak',
                        data: {!! json_encode($chartData['habit_streaks']['current']) !!},
                        backgroundColor: '#f59e0b',
                        borderRadius: 4
                    },
                    {
                        label: 'Longest Streak',
                        data: {!! json_encode($chartData['habit_streaks']['longest']) !!},
                        backgroundColor: '#ef4444',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        // Chart 4: Monthly Progress
        const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
        new Chart(ctxMonthly, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartData['monthly']['labels']) !!},
                datasets: [{
                    label: 'Monthly Completions',
                    data: {!! json_encode($chartData['monthly']['data']) !!},
                    backgroundColor: '#8b5cf6',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    });
</script>
@endsection
