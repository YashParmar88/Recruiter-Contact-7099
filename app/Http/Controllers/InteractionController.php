<?php

namespace App\Http\Controllers;

use App\Models\Interaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InteractionController extends Controller
{
    // List all interactions (hide interactions of trashed recruiters) + quick log form
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = $user->interactions()
            ->whereHas('recruiter')
            ->with('recruiter')
            ->orderByDesc('interaction_date')
            ->orderByDesc('id');

        if ($request->filled('type') && in_array($request->type, Interaction::TYPES)) {
            $query->where('type', $request->type);
        }

        $interactions = $query->get();
        $recruiters = $user->recruiters()->orderBy('name')->get();
        $selectedRecruiterId = $request->query('recruiter');

        return view('interactions.index', compact('interactions', 'recruiters', 'selectedRecruiterId'));
    }

    // Show standalone Log Interaction page (e.g. /interactions/create?recruiter=ID)
    public function create(Request $request)
    {
        $recruiters = auth()->user()
            ->recruiters()
            ->orderBy('name')
            ->get();

        $selectedRecruiterId = $request->query('recruiter');

        return view('interactions.create', compact('recruiters', 'selectedRecruiterId'));
    }

    // Validate and store a new interaction
    public function store(Request $request)
    {
        $userId = auth()->id();

        $validated = $request->validate([
            'recruiter_id' => [
                'required',
                Rule::exists('recruiters', 'id')->where(function ($query) use ($userId) {
                    return $query->where('user_id', $userId)->whereNull('deleted_at');
                }),
            ],
            'type' => ['required', Rule::in(Interaction::TYPES)],
            'interaction_date' => ['required', 'date', 'before_or_equal:today'],
            'summary' => ['required', 'string', 'max:1000'],
        ], [
            'recruiter_id.required' => 'Please select a recruiter.',
            'interaction_date.required' => 'Date is required.',
            'interaction_date.before_or_equal' => 'Date cannot be in the future.',
            'summary.required' => 'Summary is required.',
        ]);

        auth()->user()->interactions()->create([
            'recruiter_id' => $validated['recruiter_id'],
            'type' => $validated['type'],
            'interaction_date' => $validated['interaction_date'],
            'summary' => $validated['summary'],
            'got_reply' => $request->boolean('got_reply'),
        ]);

        if ($request->input('redirect_to') === 'recruiter') {
            return redirect()
                ->route('recruiters.show', $validated['recruiter_id'])
                ->with('success', 'Interaction logged successfully.');
        }

        return redirect()
            ->route('interactions.index')
            ->with('success', 'Interaction logged successfully.');
    }
}