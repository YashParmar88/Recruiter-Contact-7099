@extends('layouts.app')

@section('title', $recruiter->name . ' — RecruiterHub')

@section('content')
    @php
        $parts = preg_split('/\s+/', trim($recruiter->name));
        $initials = strtoupper(substr($parts[0] ?? 'R', 0, 1) . substr($parts[1] ?? '', 0, 1));

        $statusClass = match ($recruiter->status) {
            'Active' => 'pill-blue',
            'New' => 'pill-purple',
            default => 'pill-grey',
        };

        // Safe route links until later days add delete & interactions routes
        $logUrl = Route::has('interactions.create')
            ? route('interactions.create', ['recruiter' => $recruiter->id])
            : '#';
        $deleteUrl = Route::has('recruiters.delete')
            ? route('recruiters.delete', $recruiter)
            : '#';
    @endphp

    <!-- Top Profile Card (Matches Page 5) -->
    <div class="card" style="margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 18px;">
            <span class="avatar avatar-lg avatar-green">{{ $initials }}</span>

            <div>
                <h1 style="font-size: 22px; font-weight: 700; color: var(--text-main); line-height: 1.2;">
                    {{ $recruiter->name }}
                </h1>

                <p style="font-size: 14px; color: var(--text-muted); margin-top: 3px;">
                    @if ($recruiter->designation)
                        {{ $recruiter->designation }}
                    @endif
                    @if ($recruiter->company)
                        {{ $recruiter->designation ? 'at ' : '' }}<a href="{{ route('companies.show', $recruiter->company) }}" class="link-action" style="font-weight: 500;">{{ $recruiter->company->name }}</a>
                    @elseif (!$recruiter->designation)
                        No company
                    @endif
                    @if ($recruiter->city)
                        , {{ $recruiter->city }}
                    @endif
                </p>

                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: 10px;">
                    <span class="pill {{ $statusClass }}"><span class="pill-dot"></span>{{ $recruiter->status }}</span>
                    {{-- Freshness badge will be upgraded on Day 15 --}}
                   @include('partials.freshness-badge', ['recruiter' => $recruiter])
                    <span class="source-tag">{{ $recruiter->source }}</span>
                </div>
            </div>
        </div>

        <div class="header-actions">
            <a href="{{ route('recruiters.edit', $recruiter) }}" class="btn btn-secondary">Edit</a>
            <a href="{{ $logUrl }}" class="btn btn-primary">+ Log interaction</a>
        </div>
    </div>

    <!-- Bottom 2-Column Detail Grid (Matches Page 5) -->
    <div class="detail-grid">
      
    
   <!-- Left Column: Real Month-Grouped Interaction Timeline (Matches Page 5) -->
        <div class="card">
            <h2 class="card-title">Interaction timeline</h2>

            @php
                $groupedInteractions = $recruiter->interactions->groupBy(function ($item) {
                    return strtoupper($item->interaction_date->format('F'));
                });
            @endphp

            @forelse ($groupedInteractions as $month => $items)
                <div class="timeline-month">{{ $month }}</div>

                @foreach ($items as $interaction)
                    @php
                        $iconClass = match ($interaction->type) {
                            'Interview' => 'type-icon-interview',
                            'Email' => 'type-icon-email',
                            'Call' => 'type-icon-call',
                            'Message' => 'type-icon-message',
                            default => 'type-icon-meeting',
                        };
                    @endphp

                    <div class="timeline-item">
                        <span class="interaction-icon {{ $iconClass }}">
                            @if ($interaction->type === 'Interview')
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                </svg>
                            @elseif ($interaction->type === 'Email')
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                </svg>
                            @elseif ($interaction->type === 'Call')
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                            @elseif ($interaction->type === 'Message')
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                            @else
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            @endif
                        </span>

                        <div>
                            <div>
                                <span class="timeline-type">{{ $interaction->type }}</span>
                                <span class="timeline-date">{{ $interaction->interaction_date->format('j M') }}</span>
                            </div>
                            <p class="interaction-summary">{{ $interaction->summary }}</p>
                        </div>
                    </div>
                @endforeach
            @empty
                <p style="color: var(--text-muted); font-size: 14px; line-height: 1.6;">
                    No interactions logged yet. Click <strong>+ Log interaction</strong> to record your first conversation with {{ $recruiter->name }}.
                </p>
            @endforelse
        </div>

        <!-- Right Column: Contact + Notes + Move to trash -->
        <div class="detail-side">
            <div class="card">
                <h2 class="card-title" style="margin-bottom: 10px;">Contact</h2>

                <div class="contact-list">
                    <div class="contact-row">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                        </svg>
                        <span>{{ $recruiter->email }}</span>
                    </div>

                    <div class="contact-row">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                        <span>{{ $recruiter->phone ?: 'No phone added' }}</span>
                    </div>

                    @if ($recruiter->linkedin_url)
                        <div class="contact-row">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                            </svg>
                            <a href="{{ $recruiter->linkedin_url }}" target="_blank" rel="noopener" class="link-action">
                                LinkedIn profile
                            </a>
                        </div>
                    @endif

                    <div class="contact-row">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span>Last contact {{ $recruiter->last_contact_label }}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2 class="card-title" style="margin-bottom: 8px;">Notes</h2>
                <p style="font-size: 13.5px; color: var(--text-body); line-height: 1.6;">
                    {{ $recruiter->notes ?: 'No notes added yet.' }}
                </p>
            </div>

            <a href="{{ $deleteUrl }}" class="link-danger" style="padding-left: 4px; display: inline-block;">
                Move to trash
            </a>
        </div>
    </div>
@endsection