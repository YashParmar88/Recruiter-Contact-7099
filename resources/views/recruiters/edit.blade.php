
@extends('layouts.app')

@section('title', 'Edit recruiter — RecruiterHub')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit recruiter</h1>
            <p class="page-subtitle">Update the details of {{ $recruiter->name }}</p>
        </div>
    </div>

    <form action="{{ route('recruiters.update', $recruiter) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="split-form-grid">
            <!-- Left Main Column -->
            <div class="split-form-main">
                <!-- Card 1: Basic Information -->
                <div class="card">
                    <h2 class="card-title">Basic information</h2>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="name" class="form-label">Full name</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $recruiter->name) }}"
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
                                value="{{ old('email', $recruiter->email) }}"
                                class="form-control @error('email') is-invalid @enderror"
                            >
                            @error('email')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="phone" class="form-label">Phone</label>
                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="{{ old('phone', $recruiter->phone) }}"
                                class="form-control @error('phone') is-invalid @enderror"
                            >
                            @error('phone')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="designation" class="form-label">Designation</label>
                            <input
                                type="text"
                                id="designation"
                                name="designation"
                                value="{{ old('designation', $recruiter->designation) }}"
                                class="form-control @error('designation') is-invalid @enderror"
                            >
                            @error('designation')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="linkedin_url" class="form-label">LinkedIn URL</label>
                            <input
                                type="url"
                                id="linkedin_url"
                                name="linkedin_url"
                                value="{{ old('linkedin_url', $recruiter->linkedin_url) }}"
                                class="form-control @error('linkedin_url') is-invalid @enderror"
                            >
                            @error('linkedin_url')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="city" class="form-label">City</label>
                            <input
                                type="text"
                                id="city"
                                name="city"
                                value="{{ old('city', $recruiter->city) }}"
                                class="form-control @error('city') is-invalid @enderror"
                            >
                            @error('city')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Card 2: Company, Source and Status -->
                <div class="card">
                    <h2 class="card-title">Company, source and status</h2>

                    <div class="form-group">
                        <label for="company_id" class="form-label">Company</label>
                        <select
                            id="company_id"
                            name="company_id"
                            class="form-control @error('company_id') is-invalid @enderror"
                        >
                            <option value="">No company</option>
                            @foreach ($companies as $company)
                                <option
                                    value="{{ $company->id }}"
                                    {{ (string) old('company_id', $recruiter->company_id) === (string) $company->id ? 'selected' : '' }}
                                >
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('company_id')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Where did you find this recruiter?</label>
                        <div class="chip-group">
                            @foreach (\App\Models\Recruiter::SOURCES as $source)
                                <input
                                    type="radio"
                                    id="source_{{ $loop->index }}"
                                    name="source"
                                    value="{{ $source }}"
                                    class="chip-input"
                                    {{ old('source', $recruiter->source) === $source ? 'checked' : '' }}
                                >
                                <label for="source_{{ $loop->index }}" class="chip-label">{{ $source }}</label>
                            @endforeach
                        </div>
                        @error('source')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <div class="chip-group">
                            @foreach (\App\Models\Recruiter::STATUSES as $status)
                                <input
                                    type="radio"
                                    id="status_{{ $loop->index }}"
                                    name="status"
                                    value="{{ $status }}"
                                    class="chip-input"
                                    {{ old('status', $recruiter->status) === $status ? 'checked' : '' }}
                                >
                                <label for="status_{{ $loop->index }}" class="chip-label">{{ $status }}</label>
                            @endforeach
                        </div>
                        @error('status')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea
                            id="notes"
                            name="notes"
                            class="form-control @error('notes') is-invalid @enderror"
                        >{{ old('notes', $recruiter->notes) }}</textarea>
                        @error('notes')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Right Tips Sidebar Card -->
            <div class="card">
                <h2 class="card-title" style="margin-bottom: 8px;">Tips</h2>
                <p class="tips-text">
                    Choose the source carefully. It powers your Source Report.
                </p>

                <button type="submit" class="btn btn-primary btn-block">Update recruiter</button>
                <a
                    href="{{ route('recruiters.show', $recruiter) }}"
                    class="btn btn-secondary btn-block"
                    style="margin-top: 10px;"
                >
                    Cancel
                </a>
            </div>
        </div>
    </form>
@endsection