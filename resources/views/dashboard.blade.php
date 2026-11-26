@extends('layouts.app')

@section('title', 'Dashboard — RecruiterHub')

@section('content')
    @php
        // Show logged-in user's first name in greeting
        $firstName = explode(' ', trim(auth()->user()->name))[0];
        $addRecruiterUrl = Route::has('recruiters.create') ? route('recruiters.create') : '#';
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Welcome back, {{ $firstName }}</h1>
            <p class="page-subtitle">Here is how your recruiter network looks today</p>
        </div>
        <div class="header-actions">
            <a href="{{ $addRecruiterUrl }}" class="btn btn-primary">+ Add recruiter</a>
        </div>
    </div>

    <!-- Temporary Dashboard Placeholder (Full analytics cards will be built on Day 16) -->
    <div class="card">
        <h2 class="card-title">Your account is ready!</h2>
        <p style="color: var(--text-muted); margin-bottom: 12px;">
            You are logged in as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }}).
        </p>
        <p style="color: var(--text-muted);">
            Your data is completely private to your account. Next, we will build <strong>Companies</strong>, <strong>Recruiters</strong>, and <strong>Interactions</strong>, and then bring full live stats to this Dashboard on Day 16.
        </p>
    </div>
@endsection