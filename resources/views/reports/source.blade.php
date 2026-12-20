@extends('layouts.app')

@section('title', 'Source Effectiveness — RecruiterHub')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Source Effectiveness</h1>
            <p class="page-subtitle">Which source gives you the most replies and interviews</p>
        </div>
    </div>

    <!-- Best Source Gradient Banner (Matches Page 13) -->
    <div class="best-source-banner">
        <div>
            <div class="best-source-eyebrow">Best source</div>
            @if ($bestSource)
                <div class="best-source-name">{{ $bestSource['source'] }}</div>
                <div class="best-source-sub">
                    {{ $bestSource['interviews'] }} {{ \Illuminate\Support\Str::plural('interview', $bestSource['interviews']) }}
                    from {{ $bestSource['contacts'] }} {{ \Illuminate\Support\Str::plural('contact', $bestSource['contacts']) }},
                    {{ $bestSource['reply_rate'] }}% reply rate
                </div>
            @else
                <div class="best-source-name">No data yet</div>
                <div class="best-source-sub">
                    Add recruiters and log interactions to see which source brings you interviews.
                </div>
            @endif
        </div>

        <span class="best-source-star">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
            </svg>
        </span>
    </div>

    <!-- 3 Summary Stat Cards (Matches Page 13) -->
    <div class="stats-grid-3">
        <div class="stat-card">
            <span class="stat-icon stat-icon-purple">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </span>
            <div>
                <div class="stat-label">Contacts tracked</div>
                <div class="stat-value">{{ $totalContacts }}</div>
                <div class="stat-sub">{{ $activeSourceCount }} {{ \Illuminate\Support\Str::plural('source', $activeSourceCount) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon stat-icon-green">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                </svg>
            </span>
            <div>
                <div class="stat-label">Total replies</div>
                <div class="stat-value">{{ $totalReplies }}</div>
                <div class="stat-sub">{{ $overallReplyRate }}% overall</div>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon stat-icon-pink">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                </svg>
            </span>
            <div>
                <div class="stat-label">Interviews</div>
                <div class="stat-value">{{ $totalInterviews }}</div>
                <div class="stat-sub">{{ $overallInterviewRate }}% of contacts</div>
            </div>
        </div>
    </div>

    <!-- Source Breakdown Table with Funnel Bars (Matches Page 13) -->
    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Source</th>
                        <th>Contacts</th>
                        <th>Replies</th>
                        <th>Interviews</th>
                        <th>Funnel</th>
                        <th>Reply rate</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td style="font-weight: 600;">{{ $row['source'] }}</td>
                            <td>{{ $row['contacts'] }}</td>
                            <td>{{ $row['replies'] }}</td>
                            <td>{{ $row['interviews'] }}</td>
                            <td style="width: 240px;">
                                <div class="funnel-track">
                                    <div class="funnel-replies" style="width: {{ $row['reply_rate'] }}%;"></div>
                                    <div class="funnel-interviews" style="width: {{ $row['interview_rate'] }}%;"></div>
                                </div>
                            </td>
                            <td>
                                <span>{{ $row['reply_rate'] }}%</span>
                                @if ($row['low_data'])
                                    <span class="pill pill-grey" style="margin-left: 8px;">
                                        <span class="pill-dot"></span>Low data
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <p class="report-note">
        Dark bar shows interviews, light bar shows replies, out of all contacts from that source. Sources with fewer than 3 contacts show low data.
    </p>
@endsection