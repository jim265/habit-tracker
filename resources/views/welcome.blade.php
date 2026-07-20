<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>HabitLoop - Level Up Your Life</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #f8fafc;
                color: #0f172a;
            }
            .hero-section {
                padding: 120px 0 80px 0;
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
                color: #fff;
            }
            .feature-card {
                border: none;
                border-radius: 16px;
                box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
                transition: transform 0.2s;
            }
            .feature-card:hover {
                transform: translateY(-5px);
            }
        </style>
    </head>
    <body>
        <!-- Header -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top py-3">
            <div class="container">
                <a class="navbar-brand fw-bold text-primary" href="#">
                    <i class="bi bi-fire text-warning me-1"></i> HabitLoop
                </a>
                <div class="ms-auto">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary px-4">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <header class="hero-section text-center text-lg-start">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <h1 class="display-4 fw-extrabold text-white mb-3" style="font-weight: 800;">
                            Build habits that <span class="text-primary">stick</span>.
                        </h1>
                        <p class="lead text-secondary mb-4">
                            Track daily routine goals, build streaks, view comprehensive analytics, and get personalized insights from our smart AI Coach.
                        </p>
                        <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                            <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 py-2.5">Get Started Free</a>
                            <a href="#features" class="btn btn-outline-light btn-lg px-4 py-2.5">Learn More</a>
                        </div>
                    </div>
                    <div class="col-lg-6 text-center">
                        <i class="bi bi-calendar2-check text-primary" style="font-size: 15rem;"></i>
                    </div>
                </div>
            </div>
        </header>

        <!-- Features Grid -->
        <section id="features" class="py-5">
            <div class="container py-5">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Everything you need to succeed</h2>
                    <p class="text-muted">A production-ready habit builder designed for maximum consistency.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card feature-card p-4 h-100">
                            <i class="bi bi-lightning-fill text-warning fs-1 mb-3"></i>
                            <h4 class="fw-bold">Streak Calculation</h4>
                            <p class="text-muted fs-7">Automatically compute daily and weekly streaks. Keep the chain alive and build momentum.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card feature-card p-4 h-100">
                            <i class="bi bi-graph-up-arrow text-success fs-1 mb-3"></i>
                            <h4 class="fw-bold">Analytics & Charts</h4>
                            <p class="text-muted fs-7">Beautifully visualised charts with Chart.js showing daily, weekly, and monthly rates.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card feature-card p-4 h-100">
                            <i class="bi bi-cpu-fill text-info fs-1 mb-3"></i>
                            <h4 class="fw-bold">AI Coach</h4>
                            <p class="text-muted fs-7">Let our algorithm review your completion records and generate tips to keep you motivated.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-dark text-secondary text-center py-4 border-top border-secondary border-opacity-10">
            <p class="mb-0 fs-8">&copy; {{ date('Y') }} HabitLoop. Built with Laravel 12 & Bootstrap 5.</p>
        </footer>

        <!-- Bootstrap JS Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
