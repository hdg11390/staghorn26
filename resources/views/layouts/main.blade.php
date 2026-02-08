<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? "Staghorn Reg'd"}}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/icon1.png') }}" />
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&family=Lato:wght@300;400;700;900&family=Merriweather:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link
        rel="stylesheet"
        href="https://unpkg.com/swiper/swiper-bundle.min.css"
    />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-staghorn-50">
<div class="mx-auto bg-white border rounded shadow max-w-7xl border-staghorn-100">
    <x-nav.navigation/>

    <div class="font-lato antialiased text-gray-900">
        {{ $slot }}
    </div>
    <div class="pb-4 mt-4">
        <x-hrule/>
    </div>
    <x-footer />
</div>
@livewireScripts

<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script src="{{ asset('js/swiper.js') }}"></script>
</body>
</html>
