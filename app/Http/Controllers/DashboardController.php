<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    // Show Dashboard with live stats, status bars, freshness bar, and follow-up list
    public function index()
    {
        $user = auth()->user();

        // Load user's recruiters with company & non-deleted interactions
        $recruiters = $user->recruiters()
            ->with(['company', 'interactions'])
            ->get();

        $totalRecruiters = $recruiters->count();
        $totalCompanies = $user->companies()->count();

        // Status counts & percentages
        $activeCount = $recruiters->where('status', 'Active')->count();
        $newCount = $recruiters->where('status', 'New')->count();
        $coldCount = $recruiters->where('status', 'Cold')->count();

        $activePercent = $totalRecruiters > 0 ? round(($activeCount / $totalRecruiters) * 100) : 0;
        $newPercent = $totalRecruiters > 0 ? round(($newCount / $totalRecruiters) * 100) : 0;
        $coldPercent = $totalRecruiters > 0 ? round(($coldCount / $totalRecruiters) * 100) : 0;

        // Interviewed recruiters = has at least one Interview interaction
        $interviewedCount = $recruiters->filter(function ($recruiter) {
            return $recruiter->interactions->contains('type', 'Interview');
        })->count();
        $interviewPercent = $totalRecruiters > 0 ? round(($interviewedCount / $totalRecruiters) * 100) : 0;

        // Freshness counts & stacked bar widths
        $recentCount = $recruiters->where('freshness', 'Recently Contacted')->count();
        $needsFollowUpCount = $recruiters->where('freshness', 'Needs Follow-up')->count();
        $inactiveCount = $recruiters->where('freshness', 'Inactive')->count();

        $recentPct = $totalRecruiters > 0 ? round(($recentCount / $totalRecruiters) * 100, 2) : 0;
        $followUpPct = $totalRecruiters > 0 ? round(($needsFollowUpCount / $totalRecruiters) * 100, 2) : 0;
        $inactivePct = $totalRecruiters > 0 ? round(($inactiveCount / $totalRecruiters) * 100, 2) : 0;

        // Follow-up list: Needs Follow-up first, then Inactive, max 5
        $followUpList = $recruiters->where('freshness', 'Needs Follow-up')->values()
            ->concat($recruiters->where('freshness', 'Inactive')->values())
            ->take(5);

        return view('dashboard', compact(
            'totalRecruiters',
            'totalCompanies',
            'activeCount',
            'newCount',
            'coldCount',
            'activePercent',
            'newPercent',
            'coldPercent',
            'interviewedCount',
            'interviewPercent',
            'recentCount',
            'needsFollowUpCount',
            'inactiveCount',
            'recentPct',
            'followUpPct',
            'inactivePct',
            'followUpList'
        ));
    }
}