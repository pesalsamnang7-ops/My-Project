@php
    $highlights = [
        [
            'title' => 'Flutter, end to end',
            'body'  => 'Build the screens, wire up the APIs, test with the team, then push the release to both stores.',
            'icon'  => 'M12 2 2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5',
        ],
        [
            'title' => 'Shipped, not shelved',
            'body'  => 'My work runs on real devices — delivery apps handling live orders and school apps used daily by students and parents.',
            'icon'  => 'M22 11.08V12a10 10 0 1 1-5.93-9.14M22 4 12 14.01l-3-3',
        ],
        [
            'title' => 'Comfortable in a team',
            'body'  => 'I can drop into an existing codebase, follow the conventions already there, and add what is needed without breaking what works.',
            'icon'  => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75',
        ],
    ];
@endphp

<section id="about" class="relative py-24 sm:py-28">
    <div class="mx-auto max-w-6xl px-5">

        <div class="grid gap-14 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20">

            {{-- Left: heading --}}
            <div data-reveal>
                <span class="eyebrow">About me</span>
                <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">
                    A developer who likes<br class="hidden sm:block"> finishing things.
                </h2>

                <div class="mt-8 space-y-3">
                    @if (config('portfolio.company'))
                        <div class="surface rounded-2xl p-5">
                            <div class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0" style="color: var(--accent-text);"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h.01M15 9h.01M9 13h.01M15 13h.01M9 17h.01M15 17h.01"/>
                                </svg>
                                <div class="leading-tight">
                                    <p class="faint text-[0.72rem] font-semibold uppercase tracking-wider">Currently at</p>
                                    <p class="text-[0.92rem] font-semibold">{{ config('portfolio.company') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="surface rounded-2xl p-5">
                        <div class="flex items-center gap-3">
                            <svg class="h-5 w-5 shrink-0" style="color: var(--accent-text);"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
                            </svg>
                            <div class="leading-tight">
                                <p class="faint text-[0.72rem] font-semibold uppercase tracking-wider">Based in</p>
                                <p class="text-[0.92rem] font-semibold">{{ config('portfolio.location') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: prose + highlights --}}
            <div>
                <div class="space-y-5">
                    @foreach (config('portfolio.about') as $i => $para)
                        <p class="muted text-[1.02rem] leading-relaxed"
                           data-reveal style="--reveal-delay: {{ $i * 90 }}ms">
                            {{ $para }}
                        </p>
                    @endforeach
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-3">
                    @foreach ($highlights as $i => $h)
                        <div class="surface card-lift rounded-2xl p-5"
                             data-reveal style="--reveal-delay: {{ 120 + $i * 100 }}ms">
                            <svg class="h-6 w-6" style="color: var(--accent-text);"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="{{ $h['icon'] }}"/>
                            </svg>
                            <h3 class="mt-4 text-[0.95rem] font-bold">{{ $h['title'] }}</h3>
                            <p class="muted mt-1.5 text-[0.85rem] leading-relaxed">{{ $h['body'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
