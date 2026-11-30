<?php

namespace App\Http\Controllers;

use App\Models\Recruiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

class RecruiterController extends Controller
{
    // Show Add Recruiter form
    public function create(Request $request)
    {
        $companies = auth()->user()
            ->companies()
            ->orderBy('name')
            ->get();

        // Pre-select company if opened from a company page (?company=ID)
        $selectedCompanyId = $request->query('company');

        return view('recruiters.create', compact('companies', 'selectedCompanyId'));
    }

    // Validate and store a new recruiter
    public function store(Request $request)
    {
        $userId = auth()->id();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/',
                'max:150',
                Rule::unique('recruiters', 'email')->where(function ($query) use ($userId) {
                    return $query->where('user_id', $userId)->whereNull('deleted_at');
                }),
            ],
            'phone' => ['nullable', 'digits:10'],
            'designation' => ['nullable', 'string', 'max:100'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'company_id' => [
                'nullable',
                Rule::exists('companies', 'id')->where(function ($query) use ($userId) {
                    return $query->where('user_id', $userId)->whereNull('deleted_at');
                }),
            ],
            'source' => ['required', Rule::in(Recruiter::SOURCES)],
            'status' => ['required', Rule::in(Recruiter::STATUSES)],
            'notes' => ['nullable', 'string'],
        ], [
            'name.required' => 'Full name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Enter a valid email address.',
            'email.regex' => 'Enter a valid email address.',
            'email.unique' => 'You already added a recruiter with this email.',
            'phone.digits' => 'Phone must be exactly 10 digits.',
            'linkedin_url.url' => 'Enter a valid URL, for example https://linkedin.com/in/username.',
        ]);

        auth()->user()->recruiters()->create($validated);

        $target = Route::has('recruiters.index') ? route('recruiters.index') : route('dashboard');

        return redirect($target)->with('success', 'Recruiter added successfully.');
    }
}