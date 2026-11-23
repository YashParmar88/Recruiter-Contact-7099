@php
    // Safe fallback values for Day 4 test page before Auth is added on Day 6
    $currentUser = auth()->user();
    $userName = $currentUser ? $currentUser->name : 'Yash Parmar';
    $userEmail = $currentUser ? $currentUser->email : 'yash@example.com';

    // Build 2-letter user initials (e.g. "Yash Parmar" -> "YP")
    $parts = preg_split('/\s+/', trim($userName));
    $initials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? '', 0, 1));

    // Sidebar counts (real counts when logged in, sample counts on Day 4 test page)
    $recruiterCount = $currentUser ? $currentUser->recruiters()->count() : 24;
    $trashCount = $currentUser
        ? ($currentUser->recruiters()->onlyTrashed()->count()
            + $currentUser->companies()->onlyTrashed()->count()
            + $currentUser->interactions()->onlyTrashed()->count())
        : 5;

    // Safe route helper until later days register all routes
    $dashboardUrl = Route::has('dashboard') ? route('dashboard') : url('/design-test');
    $recruitersUrl = Route::has('recruiters.index') ? route('recruiters.index') : '#';
    $companiesUrl = Route::has('companies.index') ? route('companies.index') : '#';
    $interactionsUrl = Route::has('interactions.index') ? route('interactions.index') : '#';
    $sourceUrl = Route::has('reports.source') ? route('reports.source') : '#';
    $trashUrl = Route::has('trash.index') ? route('trash.index') : '#';
    $logoutUrl = Route::has('logout') ? route('logout') : '#';
@endphp

<aside class="sidebar">
    <div class="sidebar-top">
        <!-- App Logo -->
        <a href="{{ $dashboardUrl }}" class="brand-link">
            <span class="brand-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </span>
            <span class="brand-name">RecruiterHub</span>
        </a>

        <!-- Main Navigation -->
        <nav class="nav-list">
            <a href="{{ $dashboardUrl }}" class="nav-item {{ request()->is('dashboard', 'design-test') ? 'active' : '' }}">
                <span class="nav-item-left">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                    </svg>
                    <span>Dashboard</span>
                </span>
            </a>

            <a href="{{ $recruitersUrl }}" class="nav-item {{ request()->is('recruiters*') ? 'active' : '' }}">
                <span class="nav-item-left">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span>Recruiters</span>
                </span>
                <span class="nav-count">{{ $recruiterCount }}</span>
            </a>

            <a href="{{ $companiesUrl }}" class="nav-item {{ request()->is('companies*') ? 'active' : '' }}">
                <span class="nav-item-left">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="4" y="2" width="16" height="20" rx="2"></rect>
                        <path d="M9 22v-4h6v4"></path>
                        <path d="M8 6h.01M16 6h.01M8 10h.01M16 10h.01M8 14h.01M16 14h.01"></path>
                    </svg>
                    <span>Companies</span>
                </span>
            </a>

            <a href="{{ $interactionsUrl }}" class="nav-item {{ request()->is('interactions*') ? 'active' : '' }}">
                <span class="nav-item-left">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                    </svg>
                    <span>Interactions</span>
                </span>
            </a>
        </nav>

        <!-- Insights Section -->
        <div class="nav-section-label">Insights</div>
        <nav class="nav-list">
            <a href="{{ $sourceUrl }}" class="nav-item {{ request()->is('reports*') ? 'active' : '' }}">
                <span class="nav-item-left">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3v18h18"></path>
                        <path d="M18 17V9M13 17V5M8 17v-3"></path>
                    </svg>
                    <span>Source Report</span>
                </span>
            </a>
        </nav>

        <!-- Manage Section -->
        <div class="nav-section-label">Manage</div>
        <nav class="nav-list">
            <a href="{{ $trashUrl }}" class="nav-item {{ request()->is('trash*') ? 'active' : '' }}">
                <span class="nav-item-left">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"></path>
                    </svg>
                    <span>Trash</span>
                </span>
                <span class="nav-count">{{ $trashCount }}</span>
            </a>
        </nav>
    </div>

    <!-- Bottom User Card + Logout -->
    <div class="sidebar-bottom">
        <div class="user-mini-card">
            <span class="avatar avatar-indigo">{{ $initials }}</span>
            <div class="user-mini-info">
                <div class="user-mini-name">{{ $userName }}</div>
                <div class="user-mini-email">{{ $userEmail }}</div>
            </div>
        </div>

        <form action="{{ $logoutUrl }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                <span>Log out</span>
            </button>
        </form>
    </div>
</aside>