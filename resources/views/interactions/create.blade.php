@extends('layouts.app')

@section('title', 'Log interaction — RecruiterHub')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Log interaction</h1>
            <p class="page-subtitle">Record a conversation with a recruiter</p>
        </div>
    </div>

    <div class="card form-card-narrow">
        <form action="{{ route('interactions.store') }}" method="POST" novalidate>
            @csrf

            @if ($selectedRecruiterId)
                <input type="hidden" name="redirect_to" value="recruiter">
            @endif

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
                            id="type_{{ $loop->index }}"
                            name="type"
                            value="{{ $type }}"
                            class="chip-input"
                            {{ old('type', 'Call') === $type ? 'checked' : '' }}
                        >
                        <label for="type_{{ $loop->index }}" class="chip-label">{{ $type }}</label>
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

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save interaction</button>
                <a href="{{ route('interactions.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection