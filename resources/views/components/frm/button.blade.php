@props(['type' => 'submit', 'variant' => 'primary'])

@php
    $variants = [
        'primary' => 'bg-staghorn-600 text-white hover:bg-staghorn-700 active:bg-staghorn-800 focus:ring-staghorn-500',
        'secondary' => 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50 active:bg-slate-100 focus:ring-staghorn-500',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 active:bg-red-800 focus:ring-red-500',
    ];

    $classes = 'inline-flex items-center px-4 py-2 border border-transparent rounded-lg font-semibold text-sm uppercase tracking-widest focus:outline-hidden focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-25 ' . ($variants[$variant] ?? $variants['primary']);
@endphp

<button {{ $attributes->merge(['type' => $type, 'class' => $classes]) }}>
    {{ $slot }}
</button>
