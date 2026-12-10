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

    // Show single company with its recruiters (404 if owned by another user)
    public function show($id)
    {
        $company = auth()->user()
            ->companies()
            ->with('recruiters.interactions')
            ->findOrFail($id);

        return view('companies.show', compact('company'));
    }

    // Show Edit Company form
    public function edit($id)
    {
        $company = auth()->user()->companies()->findOrFail($id);

        return view('companies.edit', compact('company'));
    }

    // Validate and update company
    public function update(Request $request, $id)
    {
        $company = auth()->user()->companies()->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'website' => ['nullable', 'url', 'max:255'],
            'notes' => ['nullable', 'string'],
        ], [
            'name.required' => 'Company name is required.',
            'website.url' => 'Enter a valid URL, for example https://infosys.com.',
        ]);

        $company->update($validated);

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'Company updated successfully.');
    }

    // Show Move to Trash confirmation page (No JS popup)
    public function confirmDelete($id)
    {
        $company = auth()->user()->companies()->findOrFail($id);

        return view('companies.delete', compact('company'));
    }

    // Soft-delete company (recruiters remain intact)
    public function destroy($id)
    {
        $company = auth()->user()->companies()->findOrFail($id);
        $company->delete();

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company moved to Trash.');
    }
}