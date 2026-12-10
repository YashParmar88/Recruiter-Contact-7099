@php
    $freshnessLabel = $recruiter->freshness;

    $freshnessClass = match ($freshnessLabel) {
        'Recently Contacted' => 'pill-green',
        'Needs Follow-up' => 'pill-amber',
        default => 'pill-grey',
    };
@endphp

<span class="pill {{ $freshnessClass }}">
    <span class="pill-dot"></span>{{ $freshnessLabel }}
</span>