@php $tone = $tone ?? 'green'; @endphp
@if (! empty($href))
    <a href="{{ $href }}" class="text-decoration-none text-reset d-block h-100">
@endif
<div class="card stat-card h-100 tone-{{ $tone }}">
    <div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon"><i class="bi bi-{{ $icon }}"></i></div>
        <div>
            <div class="stat-value">{{ $value }}</div>
            <div class="stat-label">{{ $label }}</div>
        </div>
    </div>
</div>
@if (! empty($href))
    </a>
@endif
