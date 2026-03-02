@props(['name'])

<div>
    <input
        {{ $attributes->merge([
            'wire:model.blur' => $name,
            'id' => $name,
            'name' => $name,
            'type' => 'text',
            'class' => \Illuminate\Support\Arr::toCssClasses([
                'w-full px-3 py-1 bg-white border rounded-lg text-sm transition duration-150',
                'focus:border-staghorn-600 focus:ring-1 focus:ring-staghorn-600 outline-hidden',
                'border-slate-300' => $errors->missing($name),
                'border-2 border-red-500' => $errors->has($name),
            ])
        ]) }}
        @error($name)
        aria-invalid="true"
        aria-describedby="{{ $name }}-error"
        @enderror
    >

    @error($name)
    <p class="text-red-500 text-sm mt-1" id="{{ $name }}-error" aria-live="assertive">
        {{ $message }}
    </p>
    @enderror
</div>
