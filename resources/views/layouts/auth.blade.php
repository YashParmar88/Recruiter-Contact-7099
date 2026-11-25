<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RecruiterHub')</title>

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Single Master CSS File -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="auth-shell">
        <!-- Left Purple Gradient Hero Panel (Matches Page 1 & 2) -->
        <section class="auth-hero">
            <div class="auth-brand">
                <span class="auth-brand-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </span>
                <span class="auth-brand-name">RecruiterHub</span>
            </div>

            <div class="auth-hero-center">
                <h1 class="auth-hero-title">Know who to follow up with.</h1>
                <p class="auth-hero-sub">
                    Keep every recruiter, conversation and follow-up in one place, and see which source brings you interviews.
                </p>

                <div class="auth-preview-list">
                    <div class="auth-preview-card">
                        <div class="auth-preview-left">
                            <span class="avatar" style="background-color:#D1FAE5; color:#065F46;">AM</span>
                            <div>
                                <div class="auth-preview-name">Aarav Mehta</div>
                                <div class="auth-preview-company">Infosys</div>
                            </div>
                        </div>
                        <span class="pill pill-green"><span class="pill-dot"></span>Recently Contacted</span>
                    </div>

                    <div class="auth-preview-card">
                        <div class="auth-preview-left">
                            <span class="avatar" style="background-color:#FEF3C7; color:#92400E;">NS</span>
                            <div>
                                <div class="auth-preview-name">Neha Shah</div>
                                <div class="auth-preview-company">TCS</div>
                            </div>
                        </div>
                        <span class="pill pill-amber"><span class="pill-dot"></span>Needs Follow-up</span>
                    </div>
                </div>
            </div>

            <div class="auth-hero-footer">
                Your data stays private to your account.
            </div>
        </section>

        <!-- Right White Form Panel -->
        <section class="auth-form-panel">
            <div class="auth-form-box">
                @yield('content')
            </div>
        </section>
    </div>
</body>
</html>