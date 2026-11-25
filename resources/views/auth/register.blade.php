@extends('layouts.auth')

@section('title', 'Create your account — RecruiterHub')

@section('content')
    <h2 class="auth-form-title">Create your account</h2>
    <p class="auth-form-sub">Start managing recruiters in minutes</p>

    <form action="{{ route('register') }}" method="POST" novalidate>
        @csrf

        @php
            // Show "Passwords do not match." on Confirm password field to match Page 20 design
            $passwordError = $errors->first('password');
            $isMismatch = $passwordError === 'Passwords do not match.';
        @endphp

        <div class="form-group">
            <label for="name" class="form-label">Full name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                class="form-control @error('name') is-invalid @enderror"
            >
            @error('name')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
            >
            @error('email')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-control {{ ($errors->has('password') && !$isMismatch) ? 'is-invalid' : '' }}"
            >
            @if ($errors->has('password') && !$isMismatch)
                <div class="field-error">{{ $passwordError }}</div>
            @endif
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-control {{ $isMismatch ? 'is-invalid' : '' }}"
            >
            @if ($isMismatch)
                <div class="field-error">{{ $passwordError }}</div>
            @endif
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="height: 44px; margin-top: 6px;">
            Create account
        </button>
    </form>

    <p class="auth-switch">
        Already registered?
        <a href="{{ Route::has('login') ? route('login') : '#' }}">Sign in</a>
    </p>
@endsection