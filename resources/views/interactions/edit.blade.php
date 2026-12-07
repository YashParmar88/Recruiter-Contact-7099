@extends('layouts.app')

@section('title', 'Edit interaction — RecruiterHub')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit interaction</h1>
            <p class="page-subtitle">Update the conversation with {{ $interaction->recruiter->name }}</p>
        </div>
    </div>

    <div class="card form-card-narrow">
        <form action="{{ route('interactions.update', $interaction) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            @php
                // Preserve unchecked state if validation fails after unchecking
                $isReplyChecked = $errors->any() ? (bool) old('got_reply') : $interaction->got_reply;
            @endphp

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
                            {{ (string) old('recruiter_id', $interaction->recruiter_id) === (string) $recruiter->id ? 'selected' : '' }}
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
                            id="edit_type_{{ $loop->index }}"
                            name="type"
                            value="{{ $type }}"
                            class="chip-input"
                            {{ old('type', $interaction->type) === $type ? 'checked' : '' }}
                        >
                        <label for="edit_type_{{ $loop->index }}" class="chip-label">{{ $type }}</label>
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
                    value="{{ old('interaction_date', $interaction->interaction_date->format('Y-m-d')) }}"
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
                >{{ old('summary', $interaction->summary) }}</textarea>
                @error('summary')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <label class="checkbox-row">
                <input
                    type="checkbox"
                    name="got_reply"
                    value="1"
                    {{ $isReplyChecked ? 'checked' : '' }}
                >
                <span>Recruiter replied</span>
            </label>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update interaction</button>
                <a href="{{ route('interactions.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection