@extends('layouts.app')

@section('title', 'Companies — RecruiterHub')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Companies</h1>
            <p class="page-subtitle">Group recruiters by the company they hire for</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('companies.create') }}" class="btn btn-primary">+ Add company</a>
        </div>
    </div>

    @if ($companies->isEmpty())
        <div class="empty-card">
            <div class="empty-icon-box">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="4" y="2" width="16" height="20" rx="2"></rect>
                    <path d="M9 22v-4h6v4"></path>
                    <path d="M8 6h.01M16 6h.01M8 10h.01M16 10h.01M8 14h.01M16 14h.01"></path>
                </svg>
            </div>
            <h2 style="font-size: 18px; font-weight: 700; margin-bottom: 6px;">No companies yet</h2>
            <p style="color: var(--text-muted); max-width: 360px; margin: 0 auto 20px;">
                Add your first company to group recruiters by the company they hire for.
            </p>
            <a href="{{ route('companies.create') }}" class="btn btn-primary">+ Add company</a>
        </div>
    @else
        @php
            $squareColors = [
                'company-square-indigo',
                'company-square-green',
                'company-square-amber',
                'company-square-pink',
                'company-square-blue',
                'company-square-coral',
            ];
            $avatarColors = [
                'avatar-indigo',
                'avatar-green',
                'avatar-amber',
                'avatar-pink',
                'avatar-blue',
            ];
        @endphp

        <div class="companies-grid">
            @foreach ($companies as $index => $company)
                @php
                    $squareClass = $squareColors[$index % count($squareColors)];
                    $firstLetter = strtoupper(substr($company->name, 0, 1));
                    $recruiterCount = $company->recruiters->count();

                    // Safe route links until Day 8 adds show, edit, and delete routes
                    $showUrl = Route::has('companies.show') ? route('companies.show', $company) : '#';
                    $editUrl = Route::has('companies.edit') ? route('companies.edit', $company) : '#';
                    $deleteUrl = Route::has('companies.delete') ? route('companies.delete', $company) : '#';
                @endphp

                <div class="company-card">
                    <div>
                        <div class="company-card-top">
                            <a href="{{ $showUrl }}" class="company-square {{ $squareClass }}">
                                {{ $firstLetter }}
                            </a>
                            <div class="company-card-actions">
                                <a href="{{ $editUrl }}" class="link-action">Edit</a>
                                <a href="{{ $deleteUrl }}" class="link-danger">Delete</a>
                            </div>
                        </div>

                        <a href="{{ $showUrl }}" class="company-card-name">{{ $company->name }}</a>
                        @if ($company->city)
                            <div class="company-card-city">{{ $company->city }}</div>
                        @endif
                    </div>

                    <div class="company-card-bottom">
                        <div class="avatar-stack">
                            @foreach ($company->recruiters->take(4) as $rIndex => $recruiter)
                                @php
                                    $rParts = preg_split('/\s+/', trim($recruiter->name));
                                    $rInitials = strtoupper(substr($rParts[0] ?? 'R', 0, 1) . substr($rParts[1] ?? '', 0, 1));
                                    $rAvatarClass = $avatarColors[$rIndex % count($avatarColors)];
                                @endphp
                                <span class="avatar avatar-sm {{ $rAvatarClass }}" title="{{ $recruiter->name }}">
                                    {{ $rInitials }}
                                </span>
                            @endforeach
                        </div>

                        <span class="count-badge">
                            {{ $recruiterCount }} {{ \Illuminate\Support\Str::plural('recruiter', $recruiterCount) }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection