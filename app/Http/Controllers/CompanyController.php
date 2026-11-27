<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompanyController extends Controller
{
    // List all companies of the logged-in user
    public function index()
    {
        $companies = auth()->user()
            ->companies()
            ->with('recruiters')
            ->latest()
            ->get();

        return view('companies.index', compact('companies'));
    }

    // Show Add Company form
    public function create()
    {
        return view('companies.create');
    }

    // Validate and store a new company
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'website' => ['nullable', 'url', 'max:255'],
            'notes' => ['nullable', 'string'],
        ], [
            'name.required' => 'Company name is required.',
            'website.url' => 'Enter a valid URL, for example https://infosys.com.',
        ]);

        // Automatically attach logged-in user_id
        auth()->user()->companies()->create($validated);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company added successfully.');
    }
}