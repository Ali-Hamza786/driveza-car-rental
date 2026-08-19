@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('vendor/bladewind/css/bladewind-ui.min.css') }}" rel="stylesheet" />
    <script src="{{ asset('vendor/bladewind/js/helpers.js') }}"></script>

    <title>{{ filled($title ?? null) ? "$title - ". config('app.name', 'Laravel') : config('app.name', 'Laravel') }}</title>


    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased dark:bg-neutral-800 bg-gray-100">

    @include('layouts.components.header')

    {{-- =========================
        MAIN CONTENT
        $slot STARTS HERE
    ========================== --}}
    <main>
        {{ $slot }}
    </main>

    @include('layouts.components.footer')
</body>

</html>
