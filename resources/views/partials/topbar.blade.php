@php
    $currentUser = auth()->user();
    $userName = $currentUser ? $currentUser->name : 'Yash Parmar';
    $parts = preg_split('/\s+/', trim($userName));
    $initials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? '', 0, 1));

    $searchAction = Route::has('recruiters.index') ? route('recruiters.index') : '#';
    $dashboardUrl = Route::has('dashboard') ? route('dashboard') : url('/design-test');
    $recruitersUrl = Route::has('recruiters.index') ? route('recruiters.index') : '#';
    $companiesUrl = Route::has('companies.index') ? route('companies.index') : '#';
    $interactionsUrl = Route::has('interactions.index') ? route('interactions.index') : '#';
    $sourceUrl = Route::has('reports.source') ? route('reports.source') : '#';
    $trashUrl = Route::has('trash.index') ? route('trash.index') : '#';
@endphp

<header class="topbar">
    <!-- Global Search Form (No JS, plain GET submit) -->
    <form action="{{ $searchAction }}" method="GET" class="topbar-search">
        <span class="topbar-search-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
        </span>
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            class="topbar-search-input"
            placeholder="Search recruiters, companies"
        >
    </form>

    <!-- User Initials Avatar -->
    <span class="avatar avatar-indigo">{{ $initials }}</span>
</header>

<!-- Mobile Horizontal Navigation (visible only on <= 768px) -->
<nav class="mobile-nav">
    <a href="{{ $dashboardUrl }}" class="mobile-nav-pill {{ request()->is('dashboard', 'design-test') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ $recruitersUrl }}" class="mobile-nav-pill {{ request()->is('recruiters*') ? 'active' : '' }}">Recruiters</a>
    <a href="{{ $companiesUrl }}" class="mobile-nav-pill {{ request()->is('companies*') ? 'active' : '' }}">Companies</a>
    <a href="{{ $interactionsUrl }}" class="mobile-nav-pill {{ request()->is('interactions*') ? 'active' : '' }}">Interactions</a>
    <a href="{{ $sourceUrl }}" class="mobile-nav-pill {{ request()->is('reports*') ? 'active' : '' }}">Source Report</a>
    <a href="{{ $trashUrl }}" class="mobile-nav-pill {{ request()->is('trash*') ? 'active' : '' }}">Trash</a>
</nav>