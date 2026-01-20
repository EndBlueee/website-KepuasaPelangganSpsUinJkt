<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pasca Feedback')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex flex-col min-h-screen font-sans antialiased">
    @php
    $layoutStyle = $__env->yieldContent('layout-style', 'static');
    @endphp

    <header class="bg-[#9A3324] header-fade-bottom px-8 md:px-11 py-5 h-[150px] md:h-[180px] relative z-20">
        <img src="{{ asset('images/sps.webp') }}" alt="Logo" class="w-48 md:w-60 drop-shadow-lg">
    </header>

    <main class="-mt-[150px] md:-mt-[180px]">
        @yield('content')
    </main>

    <style>
        [x-cloak] {
            display: none !important
        }

        ;
    </style>
</body>

</html>