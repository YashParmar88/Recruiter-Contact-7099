@extends('layouts.app')

@section('title', 'Interactions — RecruiterHub')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Interactions</h1>
            <p class="page-subtitle">Every conversation in one place</p>
        </div>
    </div>

    <div class="interactions-grid">
        <!-- Left Column: Type Tabs + Interactions List (Matches Page 12) -->
        <div class="card">
            @php
                $activeType = request('type');
            @endphp

            <div class="tab-pills" style="margin-bottom: 18px;">
                <a href="{{ route('interactions.index') }}" class="tab-pill {{ !$activeType ? 'active' : '' }}">All</a>
                @foreach (\App\Models\Interaction::TYPES as $type)
                    <a
                        href="{{ route('interactions.index', ['type' => $type]) }}"
                        class="tab-pill {{ $activeType === $type ? 'active' : '' }}"
                    >
                        {{ $type }}
                    </a>
                @endforeach
            </div>

            @forelse ($interactions as $interaction)
                @php
                    $iconClass = match ($interaction->type) {
                        'Interview' => 'type-icon-interview',
                        'Email' => 'type-icon-email',
                        'Call' => 'type-icon-call',
                        'Message' => 'type-icon-message',
                        default => 'type-icon-meeting',
                    };

                    $editUrl = Route::has('interactions.edit') ? route('interactions.edit', $interaction) : '#';
                    $deleteUrl = Route::has('interactions.delete') ? route('interactions.delete', $interaction) : '#';
                @endphp

                <div class="interaction-row">
                    <div class="interaction-left">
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
                            <div class="interaction-meta">
                                <a href="{{ route('recruiters.show', $interaction->recruiter) }}" class="interaction-recruiter-link">
                                    {{ $interaction->recruiter->name }}
                                </a>
                                <span>{{ $interaction->type }} on {{ $interaction->interaction_date->format('j M') }}</span>
                            </div>
                            <p class="interaction-summary">{{ $interaction->summary }}</p>
                        </div>
                    </div>

                    <div class="interaction-right">
                        @if ($interaction->got_reply)
                            <span class="pill pill-green"><span class="pill-dot"></span>Replied</span>
                        @else
                            <span class="pill pill-grey"><span class="pill-dot"></span>No reply</span>
                        @endif

                        <a href="{{ $editUrl }}" class="link-action">Edit</a>
                        <a href="{{ $deleteUrl }}" class="link-danger">Delete</a>
                    </div>
                </div>
         @empty
                <div style="text-align: center; padding: 44px 16px;">
                    <div class="empty-icon-box">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </div>
                    <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 6px;">No interactions yet</h3>
                    <p style="color: var(--text-muted); font-size: 13.5px;">
                        Use the form on the right to log your first call, email, or interview.
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Right Column: Quick Log Interaction Form (Matches Page 12 & 22) -->
        <div class="card">
            <h2 class="card-title">Log interaction</h2>

            <form action="{{ route('interactions.store') }}" method="POST" novalidate>
                @csrf

                <div class="form-group">
                    <label for="recruiter_id" class="form-label">Recruiter</label>
                    <select
                        id="recruiter_id"
                        name="recruiter_id"
                        class="form-control @error('recruiter_id') is-invalid @enderror"
                    >
                        <option value="">Select a recruiter</option>
                        @foreach ($recruiters as $recruiter)
                            <option
                                value="{{ $recruiter->id }}"
                                {{ (string) old('recruiter_id', $selectedRecruiterId) === (string) $recruiter->id ? 'selected' : '' }}
                            >
                                {{ $recruiter->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('recruiter_id')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Type</label>
                    <div class="chip-group">
                        @foreach (\App\Models\Interaction::TYPES as $type)
                            <input
                                type="radio"
                                id="quick_type_{{ $loop->index }}"
                                name="type"
                                value="{{ $type }}"
                                class="chip-input"
                                {{ old('type', 'Call') === $type ? 'checked' : '' }}
                            >
                            <label for="quick_type_{{ $loop->index }}" class="chip-label">{{ $type }}</label>
                        @endforeach
                    </div>
                    @error('type')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="interaction_date" class="form-label">Date</label>
                    <input
                        type="date"
                        id="interaction_date"
                        name="interaction_date"
                        value="{{ old('interaction_date', now()->toDateString()) }}"
                        max="{{ now()->toDateString() }}"
                        class="form-control @error('interaction_date') is-invalid @enderror"
                    >
                    @error('interaction_date')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="summary" class="form-label">Summary</label>
                    <textarea
                        id="summary"
                        name="summary"
                        class="form-control @error('summary') is-invalid @enderror"
                    >{{ old('summary') }}</textarea>
                    @error('summary')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <label class="checkbox-row">
                    <input
                        type="checkbox"
                        name="got_reply"
                        value="1"
                        {{ old('got_reply') ? 'checked' : '' }}
                    >
                    <span>Recruiter replied</span>
                </label>

                <button type="submit" class="btn btn-primary btn-block">Save interaction</button>
            </form>
        </div>
    </div>
@endsection