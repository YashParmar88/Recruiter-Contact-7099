<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TrashController extends Controller
{
    // Show Trash page with tab counts (Day 17: Recruiters tab; Day 18 adds Companies & Interactions)
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'recruiters');
        if (! in_array($tab, ['recruiters', 'companies', 'interactions'])) {
            $tab = 'recruiters';
        }

        $user = auth()->user();

        $counts = [
            'recruiters' => $user->recruiters()->onlyTrashed()->count(),
            'companies' => $user->companies()->onlyTrashed()->count(),
            'interactions' => $user->interactions()->onlyTrashed()->count(),
        ];

        $items = collect();

        if ($tab === 'recruiters') {
            $items = $user->recruiters()
                ->onlyTrashed()
                ->with('company')
                ->orderByDesc('deleted_at')
                ->get();
        }

        return view('trash.index', compact('tab', 'counts', 'items'));
    }

    // Restore a soft-deleted record
    public function restore(string $type, $id)
    {
        $user = auth()->user();

        if ($type === 'recruiters') {
            $recruiter = $user->recruiters()->onlyTrashed()->findOrFail($id);
            $recruiter->restore();

            return redirect()
                ->route('trash.index', ['tab' => 'recruiters'])
                ->with('success', 'Recruiter restored successfully.');
        }

        abort(404);
    }

    // Permanently delete a record from MySQL
    public function forceDelete(string $type, $id)
    {
        $user = auth()->user();

        if ($type === 'recruiters') {
            $recruiter = $user->recruiters()->onlyTrashed()->findOrFail($id);
            $recruiter->forceDelete();

            return redirect()
                ->route('trash.index', ['tab' => 'recruiters'])
                ->with('success', 'Recruiter permanently deleted.');
        }

        abort(404);
    }
}