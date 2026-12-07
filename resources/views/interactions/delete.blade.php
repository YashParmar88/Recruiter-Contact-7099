@extends('layouts.app')

@section('title', 'Move interaction to Trash? — RecruiterHub')

@section('content')
    <!-- Centered Confirmation Card (Matches Page 18, No JavaScript) -->
    <div class="confirm-card">
        <div style="width: 48px; height: 48px; border-radius: 12px; background-color: var(--danger-soft); color: var(--danger); display: inline-flex; align-items: center; justify-content: center;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"></path>
                <line x1="10" y1="11" x2="10" y2="17"></line>
                <line x1="14" y1="11" x2="14" y2="17"></line>
            </svg>
        </div>

        <h1 style="font-size: 20px; font-weight: 700; color: var(--text-main); margin: 16px 0 8px;">
            Move this interaction to Trash?
        </h1>

        <p style="font-size: 14px; color: var(--text-muted); line-height: 1.5; margin-bottom: 24px;">
            The {{ $interaction->type }} note from {{ $interaction->interaction_date->format('j M') }} with {{ $interaction->recruiter->name }} will be hidden. You can restore it from Trash any time.
        </p>

        <div style="display: flex; align-items: center; justify-content: center; gap: 10px;">
            <a href="{{ route('interactions.index') }}" class="btn btn-secondary">Cancel</a>

            <form action="{{ route('interactions.destroy', $interaction) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Move to trash</button>
            </form>
        </div>
    </div>
@endsection