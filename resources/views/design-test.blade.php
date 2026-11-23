@extends('layouts.app')

@section('title', 'Design Test — RecruiterHub')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Welcome back, Yash</h1>
            <p class="page-subtitle">Here is how your recruiter network looks today</p>
        </div>
        <div class="header-actions">
            <a href="#" class="btn btn-primary">+ Add recruiter</a>
        </div>
    </div>

    <div class="alert alert-success">
        Design system test: Flash message is working properly.
    </div>

    <!-- Stat Cards Row (Matches Dashboard Page 3) -->
    <div class="stats-grid-4">
        <div class="stat-card">
            <span class="stat-icon stat-icon-purple">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                </svg>
            </span>
            <div>
                <div class="stat-label">Total recruiters</div>
                <div class="stat-value">24</div>
                <div class="stat-sub">6 companies</div>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon stat-icon-green">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </span>
            <div>
                <div class="stat-label">Active</div>
                <div class="stat-value">11</div>
                <div class="stat-sub">46% of all</div>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon stat-icon-amber">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </span>
            <div>
                <div class="stat-label">Need follow-up</div>
                <div class="stat-value">6</div>
                <div class="stat-sub">Act today</div>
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
                <div class="stat-value">7</div>
                <div class="stat-sub">29% of contacts</div>
            </div>
        </div>
    </div>

    <!-- Sample Table + Pills (Matches Page 4) -->
    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Recruiter</th>
                        <th>Source</th>
                        <th>Status</th>
                        <th>Freshness</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:12px;">
                                <span class="avatar avatar-indigo">AM</span>
                                <div>
                                    <div style="font-weight:600;">Aarav Mehta</div>
                                    <div style="font-size:12.5px; color:#667085;">Infosys</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="source-tag">Placement Cell</span></td>
                        <td><span class="pill pill-blue"><span class="pill-dot"></span>Active</span></td>
                        <td><span class="pill pill-green"><span class="pill-dot"></span>Recently Contacted</span></td>
                        <td><a href="#" class="link-action">View</a></td>
                    </tr>
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:12px;">
                                <span class="avatar avatar-green">NS</span>
                                <div>
                                    <div style="font-weight:600;">Rajpal Yadav</div>
                                    <div style="font-size:12.5px; color:#667085;">TCS</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="source-tag">LinkedIn</span></td>
                        <td><span class="pill pill-purple"><span class="pill-dot"></span>New</span></td>
                        <td><span class="pill pill-amber"><span class="pill-dot"></span>Needs Follow-up</span></td>
                        <td><a href="#" class="link-action">View</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection