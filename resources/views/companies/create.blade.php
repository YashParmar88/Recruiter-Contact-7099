@extends('layouts.app')

@section('title', 'Add company — RecruiterHub')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Add company</h1>
            <p class="page-subtitle">Create a company to group its recruiters</p>
        </div>
    </div>

    <div class="card form-card-narrow">
        <form action="{{ route('companies.store') }}" method="POST" novalidate>
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Company name</label>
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

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="city" class="form-label">City</label>
                    <input
                        type="text"
                        id="city"
                        name="city"
                        value="{{ old('city') }}"
                        class="form-control @error('city') is-invalid @enderror"
                    >
                    @error('city')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="website" class="form-label">Website</label>
                    <input
                        type="url"
                        id="website"
                        name="website"
                        value="{{ old('website') }}"
                        class="form-control @error('website') is-invalid @enderror"
                    >
                    @error('website')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="notes" class="form-label">Notes</label>
                <textarea
                    id="notes"
                    name="notes"
                    class="form-control @error('notes') is-invalid @enderror"
                >{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save company</button>
                <a href="{{ route('companies.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection