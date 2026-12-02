@extends('layouts.app')

@section('title', 'Recruiters — RecruiterHub')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Recruiters</h1>
            <p class="page-subtitle">
                {{ $counts['all'] === 0 ? 'You have not added anyone yet' : 'Everyone you have spoken to, in one list' }}
            </p>
        </div>
        <div class="header-actions">
            <a href="{{ route('recruiters.create') }}" class="btn btn-primary">+ Add recruiter</a>
        </div>
    </div>

    @if ($counts['all'] === 0)
        <!-- Empty State (Matches Page 25) -->
        <div class="empty-card">
            <div class="empty-icon-box">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <h2 style="font-size: 18px; font-weight: 700; margin-bottom: 6px;">No recruiters yet</h2>
            <p style="color: var(--text-muted); max-width: 380px; margin: 0 auto 20px;">
                Add your first recruiter to track follow-ups and see which source brings you interviews.
            </p>
            <a href="{{ route('recruiters.create') }}" class="btn btn-primary">+ Add recruiter</a>
        </div>
    @else
        <!-- Status Filter Tabs (Matches Page 4) -->
        @php
            $activeStatus = request('status');
            $baseQuery = request()->only(['search', 'source', 'freshness']);
        @endphp

        <div class="tab-pills">
            <a href="{{ route('recruiters.index', $baseQuery) }}" class="tab-pill {{ !$activeStatus ? 'active' : '' }}">
                All {{ $counts['all'] }}
            </a>
            <a href="{{ route('recruiters.index', array_merge($baseQuery, ['status' => 'Active'])) }}" class="tab-pill {{ $activeStatus === 'Active' ? 'active' : '' }}">
                Active {{ $counts['Active'] }}
            </a>
            <a href="{{ route('recruiters.index', array_merge($baseQuery, ['status' => 'New'])) }}" class="tab-pill {{ $activeStatus === 'New' ? 'active' : '' }}">
                New {{ $counts['New'] }}
            </a>
            <a href="{{ route('recruiters.index', array_merge($baseQuery, ['status' => 'Cold'])) }}" class="tab-pill {{ $activeStatus === 'Cold' ? 'active' : '' }}">
                Cold {{ $counts['Cold'] }}
            </a>
        </div>

        <!-- Search & Filter Bar (No JS — uses Filter submit button) -->
        <form method="GET" action="{{ route('recruiters.index') }}" class="filter-bar">
            @if ($activeStatus)
                <input type="hidden" name="status" value="{{ $activeStatus }}">
            @endif

            <div class="filter-search-wrap">
                <span class="filter-search-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="filter-search-input"
                    placeholder="Search by name or company"
                >
            </div>

            <select name="source" class="filter-select">
                <option value="">Source: All</option>
                @foreach (\App\Models\Recruiter::SOURCES as $source)
                    <option value="{{ $source }}" {{ request('source') === $source ? 'selected' : '' }}>
                        {{ $source }}
                    </option>
                @endforeach
            </select>

            <select name="freshness" class="filter-select">
                <option value="">Freshness: All</option>
                <option value="Recently Contacted" {{ request('freshness') === 'Recently Contacted' ? 'selected' : '' }}>Recently Contacted</option>
                <option value="Needs Follow-up" {{ request('freshness') === 'Needs Follow-up' ? 'selected' : '' }}>Needs Follow-up</option>
                <option value="Inactive" {{ request('freshness') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>

            <button type="submit" class="btn btn-secondary">Filter</button>

            @if (request()->hasAny(['search', 'source', 'freshness', 'status']))
                <a href="{{ route('recruiters.index') }}" class="link-action" style="padding: 0 4px;">Reset</a>
            @endif
        </form>

        <!-- Freshness Rule Line -->
        <p class="freshness-rule-line">
            <strong>Freshness rule:</strong> Recently Contacted is within 7 days, Needs Follow-up is 8 to 30 days, Inactive is over 30 days or never contacted.
        </p>

        <!-- Recruiters Table Card -->
        @php
            $avatarColors = ['avatar-indigo', 'avatar-green', 'avatar-amber', 'avatar-pink', 'avatar-blue'];
        @endphp

        <div class="table-card">
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Recruiter</th>
                            <th>Source</th>
                            <th>Status</th>
                            <th class="col-hide-mobile">Freshness</th>
                            <th class="col-hide-mobile">Last contact</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recruiters as $index => $recruiter)
                            @php
                                $parts = preg_split('/\s+/', trim($recruiter->name));
                                $initials = strtoupper(substr($parts[0] ?? 'R', 0, 1) . substr($parts[1] ?? '', 0, 1));
                                $avatarClass = $avatarColors[$index % count($avatarColors)];

                                $statusClass = match ($recruiter->status) {
                                    'Active' => 'pill-blue',
                                    'New' => 'pill-purple',
                                    default => 'pill-grey',
                                };

                                // Safe route links until Days 11-12 add show, edit, and delete routes
                                $viewUrl = Route::has('recruiters.show') ? route('recruiters.show', $recruiter) : '#';
                                $editUrl = Route::has('recruiters.edit') ? route('recruiters.edit', $recruiter) : '#';
                                $deleteUrl = Route::has('recruiters.delete') ? route('recruiters.delete', $recruiter) : '#';
                            @endphp
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <span class="avatar {{ $avatarClass }}">{{ $initials }}</span>
                                        <div>
                                            <a href="{{ $viewUrl }}" style="font-weight: 600; color: var(--text-main);">
                                                {{ $recruiter->name }}
                                            </a>
                                            <div style="font-size: 12.5px; color: var(--text-muted);">
                                                {{ $recruiter->company ? $recruiter->company->name : 'No company' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="source-tag">{{ $recruiter->source }}</span></td>
                                <td><span class="pill {{ $statusClass }}"><span class="pill-dot"></span>{{ $recruiter->status }}</span></td>
                                <td class="col-hide-mobile">
                                    {{-- Dynamic freshness badge will be added on Day 15 --}}
                                    <span class="pill pill-grey"><span class="pill-dot"></span>Inactive</span>
                                </td>
                                <td class="col-hide-mobile" style="color: var(--text-muted);">
                                    Never
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px; justify-content: flex-end;">
                                        <a href="{{ $viewUrl }}" class="link-action">View</a>
                                        <a href="{{ $editUrl }}" class="link-action">Edit</a>
                                        <a href="{{ $deleteUrl }}" class="link-danger">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 36px 20px; color: var(--text-muted);">
                                    No recruiters match your search or filters.
                                    <a href="{{ route('recruiters.index') }}" class="link-action" style="margin-left: 6px;">Clear filters</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $recruiters->links('partials.pagination') }}
        </div>
    @endif
@endsection