@extends('layouts.app')

@section('title', 'Dashboard — RecruiterHub')

@section('content')
    @php
        $firstName = explode(' ', trim(auth()->user()->name))[0];
        $avatarColors = ['avatar-indigo', 'avatar-green', 'avatar-amber', 'avatar-pink', 'avatar-blue'];
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Welcome back, {{ $firstName }}</h1>
            <p class="page-subtitle">Here is how your recruiter network looks today</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('recruiters.create') }}" class="btn btn-primary">+ Add recruiter</a>
        </div>
    </div>

    <!-- Top 4 Stat Cards (Matches Page 3) -->
    <div class="stats-grid-4">
        <div class="stat-card">
            <span class="stat-icon stat-icon-purple">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </span>
            <div>
                <div class="stat-label">Total recruiters</div>
                <div class="stat-value">{{ $totalRecruiters }}</div>
                <div class="stat-sub">{{ $totalCompanies }} {{ \Illuminate\Support\Str::plural('company', $totalCompanies) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon stat-icon-green">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </span>
            <div>
                <div class="stat-label">Active</div>
                <div class="stat-value">{{ $activeCount }}</div>
                <div class="stat-sub">{{ $activePercent }}% of all</div>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon stat-icon-amber">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </span>
            <div>
                <div class="stat-label">Need follow-up</div>
                <div class="stat-value">{{ $needsFollowUpCount }}</div>
                <div class="stat-sub">Act today</div>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon stat-icon-pink">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                </svg>
            </span>
            <div>
                <div class="stat-label">Interviews</div>
                <div class="stat-value">{{ $interviewedCount }}</div>
                <div class="stat-sub">{{ $interviewPercent }}% of contacts</div>
            </div>
        </div>
    </div>

    <!-- Bottom 3 Analytics Cards (Matches Page 3) -->
    <div class="dashboard-grid">
        <!-- Card 1: By Status -->
        <div class="card">
            <h2 class="card-title">By status</h2>

            <div class="status-bar-item">
                <div class="status-bar-head">
                    <span class="status-bar-label">Active</span>
                    <span class="status-bar-count">{{ $activeCount }}</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill fill-active" style="width: {{ $activePercent }}%;"></div>
                </div>
            </div>

            <div class="status-bar-item">
                <div class="status-bar-head">
                    <span class="status-bar-label">New</span>
                    <span class="status-bar-count">{{ $newCount }}</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill fill-new" style="width: {{ $newPercent }}%;"></div>
                </div>
            </div>

            <div class="status-bar-item">
                <div class="status-bar-head">
                    <span class="status-bar-label">Cold</span>
                    <span class="status-bar-count">{{ $coldCount }}</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill fill-cold" style="width: {{ $coldPercent }}%;"></div>
                </div>
            </div>
        </div>

        <!-- Card 2: Follow up today -->
        <div class="card">
            <div class="card-head-row">
                <h2 class="card-title" style="margin-bottom: 0;">Follow up today</h2>
                <a href="{{ route('recruiters.index', ['freshness' => 'Needs Follow-up']) }}" class="view-all-link">View all</a>
            </div>

            @forelse ($followUpList as $index => $recruiter)
                @php
                    $parts = preg_split('/\s+/', trim($recruiter->name));
                    $initials = strtoupper(substr($parts[0] ?? 'R', 0, 1) . substr($parts[1] ?? '', 0, 1));
                    $avatarClass = $avatarColors[$index % count($avatarColors)];
                @endphp

                <div class="followup-row">
                    <div class="followup-left">
                        <span class="avatar {{ $avatarClass }}">{{ $initials }}</span>
                        <div style="min-width: 0;">
                            <a href="{{ route('recruiters.show', $recruiter) }}" style="font-weight: 600; color: var(--text-main); display: block;">
                                {{ $recruiter->name }}
                            </a>
                            <span style="font-size: 12.5px; color: var(--text-muted);">
                                {{ $recruiter->company ? $recruiter->company->name : 'No company' }}
                            </span>
                        </div>
                    </div>

                    <div class="followup-right">
                        @include('partials.freshness-badge', ['recruiter' => $recruiter])
                        <a href="{{ route('interactions.create', ['recruiter' => $recruiter->id]) }}" class="link-action">Log</a>
                    </div>
                </div>
            @empty
                <p style="color: var(--text-muted); font-size: 14px; padding: 20px 0;">
                    No pending follow-ups right now. Great job staying in touch!
                </p>
            @endforelse
        </div>

        <!-- Card 3: Freshness Summary -->
        <div class="card">
            <h2 class="card-title">Freshness</h2>

            <div class="stacked-bar">
                <div class="stacked-green" style="width: {{ $recentPct }}%;"></div>
                <div class="stacked-amber" style="width: {{ $followUpPct }}%;"></div>
                <div class="stacked-grey" style="width: {{ $inactivePct }}%;"></div>
            </div>

            <div class="legend-list">
                <div class="legend-item">
                    <span class="legend-dot" style="background-color: var(--green-dot);"></span>
                    <span>Recently Contacted {{ $recentCount }}</span>
                </div>
                <div class="legend-item">
                    <span class="legend-dot" style="background-color: var(--amber-dot);"></span>
                    <span>Needs Follow-up {{ $needsFollowUpCount }}</span>
                </div>
                <div class="legend-item">
                    <span class="legend-dot" style="background-color: #D0D5DD;"></span>
                    <span>Inactive {{ $inactiveCount }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection