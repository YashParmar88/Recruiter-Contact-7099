<?php

namespace App\Http\Controllers;

use App\Models\Recruiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

class RecruiterController extends Controller
{
    // List recruiters with status tabs, search, source & freshness filters, and pagination
    public function index(Request $request)
    {
        $user = auth()->user();

        // Status tab counts
        $counts = [
            'all' => $user->recruiters()->count(),
            'Active' => $user->recruiters()->where('status', 'Active')->count(),
            'New' => $user->recruiters()->where('status', 'New')->count(),
            'Cold' => $user->recruiters()->where('status', 'Cold')->count(),
        ];

        $query = $user->recruiters()->with(['company', 'interactions'])->latest();

        // Filter by status tab
        if ($request->filled('status') && in_array($request->status, Recruiter::STATUSES)) {
            $query->where('status', $request->status);
        }

        // Filter by source dropdown
        if ($request->filled('source') && in_array($request->source, Recruiter::SOURCES)) {
            $query->where('source', $request->source);
        }

        // Filter by calculated Freshness (Recently Contacted / Needs Follow-up / Inactive)
        if ($request->filled('freshness')) {
            $sevenDaysAgo = now()->subDays(7)->toDateString();
            $thirtyDaysAgo = now()->subDays(30)->toDateString();

            if ($request->freshness === 'Recently Contacted') {
                $query->whereHas('interactions', function ($iq) use ($sevenDaysAgo) {
                    $iq->where('interaction_date', '>=', $sevenDaysAgo);
                });
            } elseif ($request->freshness === 'Needs Follow-up') {
                $query->whereHas('interactions', function ($iq) use ($thirtyDaysAgo) {
                    $iq->where('interaction_date', '>=', $thirtyDaysAgo);
                })->whereDoesntHave('interactions', function ($iq) use ($sevenDaysAgo) {
                    $iq->where('interaction_date', '>=', $sevenDaysAgo);
                });
            } elseif ($request->freshness === 'Inactive') {
                $query->whereDoesntHave('interactions', function ($iq) use ($thirtyDaysAgo) {
                    $iq->where('interaction_date', '>=', $thirtyDaysAgo);
                });
            }
        }

        // Search by recruiter name or company name
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('company', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // 5 recruiters per page (matches Page 4)
        $recruiters = $query->paginate(5)->withQueryString();

        return view('recruiters.index', compact('recruiters', 'counts'));
    }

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

    // Show single recruiter profile (404 if owned by another user)
    public function show($id)
    {
        $recruiter = auth()->user()
            ->recruiters()
            ->with([
                'company',
                'interactions' => function ($query) {
                    $query->orderByDesc('interaction_date')->orderByDesc('id');
                },
            ])
            ->findOrFail($id);

        return view('recruiters.show', compact('recruiter'));
    }

    // Show Edit Recruiter form
    public function edit($id)
    {
        $recruiter = auth()->user()->recruiters()->findOrFail($id);
        $companies = auth()->user()->companies()->orderBy('name')->get();

        return view('recruiters.edit', compact('recruiter', 'companies'));
    }

    // Validate and update recruiter
    public function update(Request $request, $id)
    {
        $recruiter = auth()->user()->recruiters()->findOrFail($id);
        $userId = auth()->id();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/',
                'max:150',
                Rule::unique('recruiters', 'email')
                    ->ignore($recruiter->id)
                    ->where(function ($query) use ($userId) {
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

        $recruiter->update($validated);

        return redirect()
            ->route('recruiters.show', $recruiter)
            ->with('success', 'Recruiter updated successfully.');
    }

    // Show Move to Trash confirmation page (No JS popup)
    public function confirmDelete($id)
    {
        $recruiter = auth()->user()->recruiters()->findOrFail($id);

        return view('recruiters.delete', compact('recruiter'));
    }

    // Soft-delete recruiter
    public function destroy($id)
    {
        $recruiter = auth()->user()->recruiters()->findOrFail($id);
        $recruiter->delete();

        return redirect()
            ->route('recruiters.index')
            ->with('success', 'Recruiter moved to Trash.');
    }
}