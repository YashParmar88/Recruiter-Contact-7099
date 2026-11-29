@extends('layouts.app')

@section('title', $company->name . ' — RecruiterHub')

@section('content')
    @php
        $firstLetter = strtoupper(substr($company->name, 0, 1));
        $recruiterCount = $company->recruiters->count();
        $addRecruiterUrl = Route::has('recruiters.create')
            ? route('recruiters.create', ['company' => $company->id])
            : '#';
        $avatarColors = [
            'avatar-indigo',
            'avatar-green',
            'avatar-amber',
            'avatar-pink',
            'avatar-blue',
        ];
    @endphp

    <!-- Company Header Card (Matches Page 11) -->
    <div class="card" style="display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 20px; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 16px;">
            <span class="company-square company-square-indigo" style="width: 52px; height: 52px; font-size: 20px; border-radius: 14px;">
                {{ $firstLetter }}
            </span>
            <div>
                <h1 style="font-size: 22px; font-weight: 700; color: var(--text-main); line-height: 1.2;">
                    {{ $company->name }}
                </h1>
                <p style="font-size: 13.5px; color: var(--text-muted); margin-top: 3px;">
                    {{ $company->city ? $company->city . ', ' : '' }}{{ $recruiterCount }} {{ \Illuminate\Support\Str::plural('recruiter', $recruiterCount) }}
                </p>
            </div>
        </div>

        <div class="header-actions">
            <a href="{{ route('companies.edit', $company) }}" class="btn btn-secondary">Edit</a>
            <a href="{{ $addRecruiterUrl }}" class="btn btn-primary">+ Add recruiter</a>
        </div>
    </div>

    <!-- Recruiters Table at this Company -->
    @if ($company->recruiters->isEmpty())
        <div class="empty-card">
            <div class="empty-icon-box">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                </svg>
            </div>
            <h2 style="font-size: 18px; font-weight: 700; margin-bottom: 6px;">No recruiters at {{ $company->name }} yet</h2>
            <p style="color: var(--text-muted); max-width: 380px; margin: 0 auto 20px;">
                Add a recruiter for this company to start tracking conversations and interviews.
            </p>
            <a href="{{ $addRecruiterUrl }}" class="btn btn-primary">+ Add recruiter</a>
        </div>
    @else
        <div class="table-card">
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Recruiter</th>
                            <th>Source</th>
                            <th>Status</th>
                            <th>Freshness</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($company->recruiters as $index => $recruiter)
                            @php
                                $parts = preg_split('/\s+/', trim($recruiter->name));
                                $initials = strtoupper(substr($parts[0] ?? 'R', 0, 1) . substr($parts[1] ?? '', 0, 1));
                                $avatarClass = $avatarColors[$index % count($avatarColors)];

                                $statusClass = match ($recruiter->status) {
                                    'Active' => 'pill-blue',
                                    'New' => 'pill-purple',
                                    default => 'pill-grey',
                                };

                                $viewUrl = Route::has('recruiters.show') ? route('recruiters.show', $recruiter) : '#';
                                $editRecruiterUrl = Route::has('recruiters.edit') ? route('recruiters.edit', $recruiter) : '#';
                            @endphp
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <span class="avatar {{ $avatarClass }}">{{ $initials }}</span>
                                        <span style="font-weight: 600;">{{ $recruiter->name }}</span>
                                    </div>
                                </td>
                                <td><span class="source-tag">{{ $recruiter->source }}</span></td>
                                <td><span class="pill {{ $statusClass }}"><span class="pill-dot"></span>{{ $recruiter->status }}</span></td>
                                <td>
                                    {{-- Freshness indicator badge will be upgraded on Day 15 --}}
                                    <span class="pill pill-grey"><span class="pill-dot"></span>Inactive</span>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 14px; justify-content: flex-end;">
                                        <a href="{{ $viewUrl }}" class="link-action">View</a>
                                        <a href="{{ $editRecruiterUrl }}" class="link-action">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection