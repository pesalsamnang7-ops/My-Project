<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? config('portfolio.name') . ' — ' . config('portfolio.role') }}</title>
    <meta name="description" content="{{ config('portfolio.tagline') }}">
    <meta name="author" content="{{ config('portfolio.name') }}">

    {{-- Social preview --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ config('portfolio.name') }} — {{ config('portfolio.role') }}">
    <meta property="og:description" content="{{ config('portfolio.tagline') }}">
    <meta property="og:image" content="{{ asset(config('portfolio.photo')) }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>👨‍💻</text></svg>">

    {{--
        Applied before first paint so the page never flashes the wrong theme.
        Order: saved choice -> OS preference.
    --}}
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('theme');
                var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (saved === 'dark' || (!saved && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) { /* private mode -- fall back to light */ }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">

    {{-- Reading progress --}}
    <div class="fixed inset-x-0 top-0 z-[60] h-[3px]">
        <div id="progress-bar" class="h-full w-full" style="background: linear-gradient(90deg, var(--accent), #8b5cf6);"></div>
    </div>

    <a href="#main"
       class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[70] focus:rounded-lg focus:px-4 focus:py-2 focus:font-semibold"
       style="background: var(--accent); color:#fff;">
        Skip to content
    </a>

    @include('partials.nav')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Back to top --}}
    <button id="to-top"
            type="button"
            aria-label="Back to top"
            class="surface fixed bottom-6 right-6 z-50 grid h-11 w-11 translate-y-3 place-items-center rounded-full opacity-0 transition-all duration-300 hover:-translate-y-0.5">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 19V5M5 12l7-7 7 7"/>
        </svg>
    </button>

</body>
</html>
