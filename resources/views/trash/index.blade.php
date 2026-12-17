@extends('layouts.app')

@section('title', 'Trash — RecruiterHub')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Trash</h1>
            <p class="page-subtitle">Restore deleted records, or remove them for good</p>
        </div>
    </div>

    <!-- Trash Tabs (Matches Page 14, 23, 24) -->
    <div class="tab-pills" style="margin-bottom: 18px;">
        <a href="{{ route('trash.index', ['tab' => 'recruiters']) }}" class="tab-pill {{ $tab === 'recruiters' ? 'active' : '' }}">
            Recruiters {{ $counts['recruiters'] }}
        </a>
        <a href="{{ route('trash.index', ['tab' => 'companies']) }}" class="tab-pill {{ $tab === 'companies' ? 'active' : '' }}">
            Companies {{ $counts['companies'] }}
        </a>
        <a href="{{ route('trash.index', ['tab' => 'interactions']) }}" class="tab-pill {{ $tab === 'interactions' ? 'active' : '' }}">
            Interactions {{ $counts['interactions'] }}
        </a>
    </div>

    @php
        $avatarColors = ['avatar-indigo', 'avatar-green', 'avatar-amber', 'avatar-pink', 'avatar-blue'];
        $squareColors = [
            'company-square-amber',
            'company-square-indigo',
            'company-square-green',
            'company-square-pink',
            'company-square-blue',
        ];
    @endphp

    <div class="table-card">
        <div class="table-scroll">
            @if ($tab === 'recruiters')
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Recruiter</th>
                            <th>Deleted</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $index => $recruiter)
                            @php
                                $parts = preg_split('/\s+/', trim($recruiter->name));
                                $initials = strtoupper(substr($parts[0] ?? 'R', 0, 1) . substr($parts[1] ?? '', 0, 1));
                                $avatarClass = $avatarColors[$index % count($avatarColors)];
                            @endphp
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <span class="avatar {{ $avatarClass }}">{{ $initials }}</span>
                                        <div>
                                            <div style="font-weight: 600;">{{ $recruiter->name }}</div>
                                            <div style="font-size: 12.5px; color: var(--text-muted);">
                                                {{ $recruiter->company ? $recruiter->company->name : 'No company' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td style="color: var(--text-muted);">
                                    Deleted {{ $recruiter->deleted_at->format('j M') }}
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 16px; justify-content: flex-end;">
                                        <form action="{{ route('trash.restore', ['type' => 'recruiters', 'id' => $recruiter->id]) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary btn-sm">Restore</button>
                                        </form>

                                        <form action="{{ route('trash.forceDelete', ['type' => 'recruiters', 'id' => $recruiter->id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-danger">Delete forever</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 40px 20px; color: var(--text-muted);">
                                    No deleted recruiters in Trash.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @elseif ($tab === 'companies')
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Deleted</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $index => $company)
                            @php
                                $firstLetter = strtoupper(substr($company->name, 0, 1));
                                $squareClass = $squareColors[$index % count($squareColors)];
                            @endphp
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <span class="company-square {{ $squareClass }}" style="width: 36px; height: 36px; font-size: 14px; border-radius: 10px;">
                                            {{ $firstLetter }}
                                        </span>
                                        <div>
                                            <div style="font-weight: 600;">{{ $company->name }}</div>
                                            @if ($company->city)
                                                <div style="font-size: 12.5px; color: var(--text-muted);">{{ $company->city }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td style="color: var(--text-muted);">
                                    Deleted {{ $company->deleted_at->format('j M') }}
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 16px; justify-content: flex-end;">
                                        <form action="{{ route('trash.restore', ['type' => 'companies', 'id' => $company->id]) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary btn-sm">Restore</button>
                                        </form>

                                        <form action="{{ route('trash.forceDelete', ['type' => 'companies', 'id' => $company->id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-danger">Delete forever</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 40px 20px; color: var(--text-muted);">
                                    No deleted companies in Trash.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @else
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Interaction</th>
                            <th>Deleted</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $index => $interaction)
                            @php
                                $recruiterName = $interaction->recruiter ? $interaction->recruiter->name : 'Deleted recruiter';
                                $shortCode = strtoupper(substr($interaction->type, 0, 1)) . 'w';
                                $avatarClass = $avatarColors[($index + 1) % count($avatarColors)];
                            @endphp
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <span class="avatar {{ $avatarClass }}">{{ $shortCode }}</span>
                                        <div>
                                            <div style="font-weight: 600;">
                                                {{ $interaction->type }} with {{ $recruiterName }}
                                            </div>
                                            <div style="font-size: 12.5px; color: var(--text-muted);">
                                                {{ $interaction->type }} on {{ $interaction->interaction_date->format('j M') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td style="color: var(--text-muted);">
                                    Deleted {{ $interaction->deleted_at->format('j M') }}
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 16px; justify-content: flex-end;">
                                        <form action="{{ route('trash.restore', ['type' => 'interactions', 'id' => $interaction->id]) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary btn-sm">Restore</button>
                                        </form>

                                        <form action="{{ route('trash.forceDelete', ['type' => 'interactions', 'id' => $interaction->id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-danger">Delete forever</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 40px 20px; color: var(--text-muted);">
                                    No deleted interactions in Trash.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection