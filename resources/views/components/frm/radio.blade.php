@props(['name', 'value' => null, 'label' => null])

<label class="flex items-center gap-2 cursor-pointer group">
    <input
        {{ $attributes->merge([
            'wire:model.blur' => $name,
            'id' => $name . '-' . $value,
            'name' => $name,
            'type' => 'radio',
            'value' => $value,
        ]) }}
        @class([
            'size-4 border rounded-full transition duration-150 cursor-pointer appearance-none',
            'border-slate-300 bg-white checked:bg-staghorn-600 checked:border-staghorn-600',
            'focus:ring-2 focus:ring-staghorn-600 focus:ring-offset-2 outline-hidden',
            'border-red-500' => $errors->has($name),
        ])
        @error($name)
        aria-invalid="true"
        aria-describedby="{{ $name }}-error"
        @enderror
    >

    @if($label || $slot->isNotEmpty())
        <span class="text-sm text-slate-700 font-medium">
            {{ $label ?? $slot }}
        </span>
    @endif
</label>
