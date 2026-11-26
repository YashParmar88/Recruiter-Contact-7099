@extends('layouts.auth')

@section('title', 'Welcome back — RecruiterHub')

@section('content')
    <h2 class="auth-form-title">Welcome back</h2>
    <p class="auth-form-sub">Sign in to continue</p>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" novalidate>
        @csrf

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
                class="form-control @error('password') is-invalid @enderror"
            >
            @error('password')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="height: 44px; margin-top: 6px;">
            Sign in
        </button>
    </form>

    <p class="auth-switch">
        New here?
        <a href="{{ route('register') }}">Create account</a>
    </p>
@endsection