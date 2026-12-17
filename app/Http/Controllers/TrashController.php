<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TrashController extends Controller
{
    // Show Trash page for Recruiters, Companies, and Interactions tabs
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

        if ($tab === 'companies') {
            $items = $user->companies()
                ->onlyTrashed()
                ->orderByDesc('deleted_at')
                ->get();
        } elseif ($tab === 'interactions') {
            $items = $user->interactions()
                ->onlyTrashed()
                ->with(['recruiter' => function ($query) {
                    $query->withTrashed();
                }])
                ->orderByDesc('deleted_at')
                ->get();
        } else {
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

        if ($type === 'companies') {
            $company = $user->companies()->onlyTrashed()->findOrFail($id);
            $company->restore();

            return redirect()
                ->route('trash.index', ['tab' => 'companies'])
                ->with('success', 'Company restored successfully.');
        }

        if ($type === 'interactions') {
            $interaction = $user->interactions()->onlyTrashed()->findOrFail($id);
            $interaction->restore();

            return redirect()
                ->route('trash.index', ['tab' => 'interactions'])
                ->with('success', 'Interaction restored successfully.');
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

        if ($type === 'companies') {
            $company = $user->companies()->onlyTrashed()->findOrFail($id);
            $company->forceDelete();

            return redirect()
                ->route('trash.index', ['tab' => 'companies'])
                ->with('success', 'Company permanently deleted.');
        }

        if ($type === 'interactions') {
            $interaction = $user->interactions()->onlyTrashed()->findOrFail($id);
            $interaction->forceDelete();

            return redirect()
                ->route('trash.index', ['tab' => 'interactions'])
                ->with('success', 'Interaction permanently deleted.');
        }

        abort(404);
    }
}