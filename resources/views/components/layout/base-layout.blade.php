<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Muhammad Nidzom Imtiyaz — Software Engineer' }}</title>
    <meta name="description" content="Portfolio Muhammad Nidzom Imtiyaz — Information Systems Student & Software Engineer">

    <meta property="og:title" content="Muhammad Nidzom Imtiyaz | Portfolio">
    <meta property="og:description" content="Portfolio Muhammad Nidzom Imtiyaz">
    <meta property="og:image" content="/assets/2.png">
    <meta property="og:url" content="https://nidzom-dev.my.id">
    <meta property="og:type" content="website">

    <link rel="icon" href="/assets/N.png" type="image/x-icon">

    <!-- Prevent dark mode FOUC -->
    <script>
        (function() {
            const stored = localStorage.getItem('theme');
            if (stored === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <!-- Fonts: Plus Jakarta Sans, Instrument Serif, JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
</head>

<body class="font-sans antialiased bg-[#FAFAF7] text-[#141413] dark:bg-[#0D0E0D] dark:text-[#F4F4F0] transition-colors duration-300 min-h-screen flex flex-col">

    {{ $slot }}

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        window.va = window.va || function() {
            (window.vaq = window.vaq || []).push(arguments);
        };
    </script>
    <script defer src="/_vercel/insights/script.js"></script>
    <script defer src="/_vercel/speed-insights/script.js"></script>
</body>

</html>
