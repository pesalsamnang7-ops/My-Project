@php
    $groups = config('portfolio.skills');
    $icons = [
        'M5 2h14a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1zM12 18h.01',
        'M4 5h16v11H4zM2 20h20M9 9l2 2-2 2M13 13h3',
        'M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z',
    ];
@endphp

<section id="skills" class="relative py-24 sm:py-28">
    <div class="mx-auto max-w-6xl px-5">

        <div class="max-w-2xl" data-reveal>
            <span class="eyebrow">Toolkit</span>
            <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">
                What I work with
            </h2>
            <p class="muted mt-4 text-[1.02rem] leading-relaxed">
                The tools I reach for day to day — chosen for shipping quickly without leaving a mess behind.
            </p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ($groups as $group => $items)
                <div class="surface card-lift rounded-2xl p-6"
                     data-reveal style="--reveal-delay: {{ $loop->index * 110 }}ms">

                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 shrink-0" style="color: var(--accent-text);"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $icons[$loop->index % count($icons)] }}"/>
                        </svg>
                        <h3 class="text-[0.98rem] font-bold tracking-tight">{{ $group }}</h3>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ($items as $item)
                            <span class="chip">{{ $item }}</span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Spoken languages --}}
        @if (!empty(config('portfolio.languages')))
            <div class="surface mt-6 rounded-2xl p-6" data-reveal style="--reveal-delay: 200ms">
                <div class="flex items-center gap-2.5">
                    <svg class="h-5 w-5 shrink-0" style="color: var(--accent-text);"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 0 20 15.3 15.3 0 0 1 0-20z"/>
                    </svg>
                    <h3 class="text-[0.98rem] font-bold tracking-tight">Languages</h3>
                </div>

                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    @foreach (config('portfolio.languages') as $lang)
                        <div class="rounded-xl px-4 py-3" style="background: var(--bg-sunken);">
                            <p class="text-[0.95rem] font-bold">{{ $lang['name'] }}</p>
                            <p class="faint mt-0.5 text-[0.82rem]">{{ $lang['level'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
