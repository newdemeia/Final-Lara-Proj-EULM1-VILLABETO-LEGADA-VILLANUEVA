@php
    $classes = [
        'pending' => 'bg-amber-100 text-amber-800',
        'approved' => 'bg-green-100 text-green-800',
        'rejected' => 'bg-red-100 text-red-800',
    ];
@endphp
<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $classes[$status] ?? 'bg-gray-100 text-gray-700' }}">
    {{ ucfirst($status) }}
</span>
