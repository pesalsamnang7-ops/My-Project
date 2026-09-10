@php
    $links = [
        'about'    => 'About',
        'work'     => 'Work',
        'skills'   => 'Skills',
        'journey'  => 'Journey',
        'contact'  => 'Contact',
    ];
    if (empty(config('portfolio.experience'))) {
        unset($links['journey']);
    }
@endphp

<header id="site-nav"
        class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
        data-nav>
    <div class="mx-auto max-w-6xl px-5">
        <nav id="nav-shell"
             class="mt-3 flex items-center justify-between rounded-2xl border border-transparent px-4 py-3 transition-all duration-300 sm:px-5">

            {{-- Wordmark --}}
            <a href="#home" class="group flex items-center gap-2.5" aria-label="Back to top">
                <span class="grid h-9 w-9 place-items-center rounded-xl text-[0.8rem] font-extrabold tracking-tight text-white transition-transform duration-300 group-hover:scale-105"
                      style="background: linear-gradient(135deg, var(--accent), #8b5cf6);">
                    {{ config('portfolio.initials') }}
                </span>
                <span class="hidden text-[0.95rem] font-bold tracking-tight sm:block">
                    {{ config('portfolio.name') }}
                </span>
            </a>

            {{-- Desktop links --}}
            <ul class="hidden items-center gap-1 md:flex">
                @foreach ($links as $id => $label)
                    <li>
                        <a href="#{{ $id }}"
                           data-nav-link="{{ $id }}"
                           class="relative rounded-lg px-3 py-2 text-[0.875rem] font-medium transition-colors duration-200"
                           style="color: var(--text-muted);">
                            {{ $label }}
                            <span class="nav-underline pointer-events-none absolute inset-x-3 bottom-1 h-[2px] scale-x-0 rounded-full transition-transform duration-300"
                                  style="background: var(--accent); transform-origin: left;"></span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="flex items-center gap-2">
                {{-- Theme toggle --}}
                <button id="theme-toggle"
                        type="button"
                        aria-label="Toggle dark mode"
                        class="surface relative grid h-9 w-9 place-items-center overflow-hidden rounded-xl transition-transform duration-200 hover:-translate-y-0.5">
                    {{-- Sun (shown in dark mode) --}}
                    <svg class="absolute h-[1.05rem] w-[1.05rem] rotate-90 scale-0 opacity-0 transition-all duration-500 dark:rotate-0 dark:scale-100 dark:opacity-100"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
                    </svg>
                    {{-- Moon (shown in light mode) --}}
                    <svg class="absolute h-[1.05rem] w-[1.05rem] rotate-0 scale-100 opacity-100 transition-all duration-500 dark:-rotate-90 dark:scale-0 dark:opacity-0"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                    </svg>
                </button>

                {{-- Desktop CTA --}}
                <a href="#contact" class="btn btn-primary hidden !px-4 !py-2 !text-[0.83rem] md:inline-flex">
                    Get in touch
                </a>

                {{-- Mobile menu button --}}
                <button id="menu-toggle"
                        type="button"
                        aria-label="Open menu"
                        aria-expanded="false"
                        class="surface grid h-9 w-9 place-items-center rounded-xl md:hidden">
                    <svg id="icon-open" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <path d="M3 6h18M3 12h18M3 18h18"/>
                    </svg>
                    <svg id="icon-close" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </nav>

        {{-- Mobile menu --}}
        <div id="mobile-menu"
             class="surface mt-2 grid max-h-0 gap-1 overflow-hidden rounded-2xl px-2 opacity-0 transition-all duration-300 md:hidden">
            <div class="py-2">
                @foreach ($links as $id => $label)
                    <a href="#{{ $id }}"
                       data-mobile-link
                       class="block rounded-xl px-4 py-3 text-sm font-medium transition-colors"
                       style="color: var(--text-muted);">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</header>
