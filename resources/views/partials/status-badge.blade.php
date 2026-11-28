@php
    $badgeClass = match ($status) {
        'paid', 'confirmed' => 'success',
        'overdue', 'rejected' => 'danger',
        'pending' => 'warning',
        default => 'secondary',
    };
@endphp
<span class="badge text-bg-{{ $badgeClass }}">{{ ucfirst($status) }}</span>
