@props(['name', 'label' => null])

<label
    {{ $attributes->merge(['for' => $name]) }}
    class="block px-3 mb-1"
>
    <span class="font-medium text-slate-700 text-sm capitalize">
        {{ $label ?? $name }}
    </span>
</label>
