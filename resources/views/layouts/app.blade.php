<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'ASHR Group - Driving Innovation Across Industries')</title>
    <meta name="description" content="@yield('description', 'ASHR Group is a diversified company with businesses in automotive, interior design, ceramics, and industrial manufacturing. Delivering trusted solutions that improve lifestyles and strengthen communities.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,500,600,700,800,900" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link rel="stylesheet" href="/base.css" media="print" onload="this.media='all'">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Remix Icon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" rel="stylesheet">

    @stack('styles')
</head>

<body class="font-inter bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 text-gray-900 overflow-x-hidden">
    @include('layouts.nav')
    <div class="pt-24 md:pt-32">
        <!-- Page Content -->
        <main>
            @yield('content')
        </main>
    </div>

    @include('layouts.footer')

    <x-whatsapp-button />

    @stack('scripts')
</body>

</html>
