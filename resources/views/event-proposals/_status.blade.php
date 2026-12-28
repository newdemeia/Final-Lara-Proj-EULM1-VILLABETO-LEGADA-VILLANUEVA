@php
    $statusStyles = [
        'pending' => 'bg-amber-100 text-amber-800 ring-amber-600/20',
        'approved' => 'bg-green-100 text-green-800 ring-green-600/20',
        'rejected' => 'bg-red-100 text-red-800 ring-red-600/20',
    ];

    $normalizedStatus = strtolower((string) ($status ?? 'pending'));
    $badgeStyle = $statusStyles[$normalizedStatus] ?? 'bg-gray-100 text-gray-700 ring-gray-500/20';
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset {{ $badgeStyle }}">
    {{ str_replace('_', ' ', $normalizedStatus) }}
</span>
