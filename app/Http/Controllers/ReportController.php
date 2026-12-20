<?php

namespace App\Http\Controllers;

use App\Models\Recruiter;

class ReportController extends Controller
{
    // Calculate Source Effectiveness metrics for the logged-in user
    public function sourceEffectiveness()
    {
        $recruiters = auth()->user()
            ->recruiters()
            ->with('interactions')
            ->get();

        $rows = collect(Recruiter::SOURCES)->map(function ($source) use ($recruiters) {
            $group = $recruiters->where('source', $source);
            $contacts = $group->count();

            // Replied recruiter = has at least one interaction with got_reply = true
            $replies = $group->filter(function ($recruiter) {
                return $recruiter->interactions->contains('got_reply', true);
            })->count();

            // Interviewed recruiter = has at least one interaction of type Interview
            $interviews = $group->filter(function ($recruiter) {
                return $recruiter->interactions->contains('type', 'Interview');
            })->count();

            $replyRate = $contacts > 0 ? (int) round(($replies / $contacts) * 100) : 0;
            $interviewRate = $contacts > 0 ? (int) round(($interviews / $contacts) * 100) : 0;

            return [
                'source' => $source,
                'contacts' => $contacts,
                'replies' => $replies,
                'interviews' => $interviews,
                'reply_rate' => $replyRate,
                'interview_rate' => $interviewRate,
                'low_data' => $contacts < 3,
            ];
        });

        // Sort by most interviews first, tie-breaker: higher reply rate, then contacts
        $rows = $rows->sort(function ($a, $b) {
            if ($a['interviews'] !== $b['interviews']) {
                return $b['interviews'] <=> $a['interviews'];
            }
            if ($a['reply_rate'] !== $b['reply_rate']) {
                return $b['reply_rate'] <=> $a['reply_rate'];
            }

            return $b['contacts'] <=> $a['contacts'];
        })->values();

        // Best source among sources with at least 1 contact
        $bestSource = $rows->firstWhere('contacts', '>', 0);

        $totalContacts = $recruiters->count();
        $activeSourceCount = $rows->where('contacts', '>', 0)->count();
        $totalReplies = $rows->sum('replies');
        $totalInterviews = $rows->sum('interviews');

        $overallReplyRate = $totalContacts > 0 ? (int) round(($totalReplies / $totalContacts) * 100) : 0;
        $overallInterviewRate = $totalContacts > 0 ? (int) round(($totalInterviews / $totalContacts) * 100) : 0;

        return view('reports.source', compact(
            'rows',
            'bestSource',
            'totalContacts',
            'activeSourceCount',
            'totalReplies',
            'totalInterviews',
            'overallReplyRate',
            'overallInterviewRate'
        ));
    }
}