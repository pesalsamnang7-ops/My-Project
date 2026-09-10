@php
    $c = config('portfolio.contact');
@endphp

<section id="home" class="relative overflow-hidden pt-32 pb-14 sm:pt-40 sm:pb-16">

    {{-- Ambient background --}}
    <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
        <div class="absolute inset-0 grid-bg"></div>
        <div class="animate-drift absolute -top-24 -left-24 h-[26rem] w-[26rem] rounded-full opacity-[0.22] blur-[90px]"
             style="background: var(--accent);"></div>
        <div class="animate-drift-slow absolute -top-10 right-0 h-[22rem] w-[22rem] rounded-full opacity-[0.16] blur-[90px]"
             style="background: #8b5cf6;"></div>
    </div>

    <div class="mx-auto grid max-w-6xl items-center gap-14 px-5 lg:grid-cols-[1.15fr_0.85fr] lg:gap-16">

        {{-- Left: copy --}}
        <div>
            @if (config('portfolio.available'))
                <div class="animate-rise surface mb-6 inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-[0.78rem] font-medium"
                     style="--rise-delay: 0ms;">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                    </span>
                    <span class="muted">Available for new projects</span>
                </div>
            @endif

            <h1 class="animate-rise text-[2.6rem] font-extrabold leading-[1.08] tracking-tight sm:text-[3.4rem] lg:text-[3.75rem]"
                style="--rise-delay: 90ms;">
                Hi, I'm {{ config('portfolio.first_name') ?? explode(' ', config('portfolio.name'))[0] }}.
                <span class="block bg-clip-text text-transparent"
                      style="background-image: linear-gradient(120deg, var(--accent), #8b5cf6 60%, #ec4899);">
                    I build mobile apps.
                </span>
            </h1>

            {{-- Typed role line --}}
            <p class="animate-rise mt-5 font-mono text-[0.95rem] sm:text-base" style="--rise-delay: 180ms; color: var(--accent-text);">
                <span id="typed" class="caret" data-phrases="{{ json_encode(config('portfolio.typed', [config('portfolio.role')])) }}"></span>
            </p>

            <p class="animate-rise muted mt-5 max-w-xl text-[1.03rem] leading-relaxed"
               style="--rise-delay: 260ms;">
                {{ config('portfolio.tagline') }}
            </p>

            <div class="animate-rise mt-8 flex flex-wrap items-center gap-3" style="--rise-delay: 340ms;">
                <a href="#work" class="btn btn-primary">
                    View my work
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>

                @if ($c['resume'])
                    <a href="{{ asset($c['resume']) }}" class="btn btn-ghost" download>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>
                        </svg>
                        Download CV
                    </a>
                @else
                    <a href="#contact" class="btn btn-ghost">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16v16H4z"/><path d="m4 7 8 6 8-6"/>
                        </svg>
                        Contact me
                    </a>
                @endif
            </div>

            {{-- Social row --}}
            @if (!empty(config('portfolio.social')))
                <div class="animate-rise mt-7 flex items-center gap-3" style="--rise-delay: 420ms;">
                    <span class="faint text-xs font-medium uppercase tracking-wider">Find me</span>
                    <span class="h-px w-6" style="background: var(--border);"></span>
                    <x-social-links />
                </div>
            @endif
        </div>

        {{-- Right: portrait --}}
        <div class="animate-rise relative mx-auto w-full max-w-[19rem] lg:max-w-none" style="--rise-delay: 240ms;">
            <div class="group relative">
                {{-- Glow --}}
                <div class="absolute -inset-3 rounded-[2rem] opacity-40 blur-2xl transition-opacity duration-500 group-hover:opacity-70"
                     style="background: linear-gradient(140deg, var(--accent), #8b5cf6);" aria-hidden="true"></div>

                <div class="surface card-lift relative overflow-hidden rounded-[1.75rem] p-2">
                    <div class="relative aspect-[4/5] overflow-hidden rounded-[1.35rem]"
                         style="background: linear-gradient(160deg, var(--accent), #8b5cf6);">

                        {{-- Fallback monogram, shown if the photo is missing --}}
                        <div class="absolute inset-0 grid place-items-center">
                            <span class="text-6xl font-extrabold tracking-tight text-white/90">
                                {{ config('portfolio.initials') }}
                            </span>
                        </div>

                        <img src="{{ asset(config('portfolio.photo')) }}"
                             alt="Portrait of {{ config('portfolio.name') }}"
                             class="relative h-full w-full object-cover object-top transition-transform duration-700 group-hover:scale-[1.04]"
                             onerror="this.style.display='none'"
                             loading="eager">
                    </div>
                </div>

                {{-- Floating badge --}}
                <div class="surface absolute -bottom-4 -left-4 hidden items-center gap-2.5 rounded-2xl px-4 py-3 sm:flex"
                     style="box-shadow: var(--shadow-lg);">
                    <svg class="h-5 w-5 shrink-0" style="color: var(--accent-text);"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="5" y="2" width="14" height="20" rx="2.5"/><path d="M12 18h.01"/>
                    </svg>
                    <div class="leading-tight">
                        <p class="text-[0.8rem] font-bold">Published on</p>
                        <p class="faint text-[0.72rem]">App Store &amp; Google Play</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats strip --}}
    @if (!empty(config('portfolio.stats')))
        <div class="mx-auto mt-20 max-w-6xl px-5">
            <div class="surface grid grid-cols-2 gap-px overflow-hidden rounded-2xl sm:grid-cols-4"
                 style="background: var(--border);" data-reveal>
                @foreach (config('portfolio.stats') as $i => $stat)
                    <div class="px-5 py-7 text-center" style="background: var(--bg-elev);">
                        <p class="text-3xl font-extrabold tracking-tight"
                           data-count="{{ preg_replace('/\D/', '', $stat['value']) ?: 0 }}"
                           data-suffix="{{ preg_replace('/[\d]/', '', $stat['value']) }}">
                            {{ $stat['value'] }}
                        </p>
                        <p class="faint mt-1.5 text-[0.78rem] font-medium uppercase tracking-wider">
                            {{ $stat['label'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Scroll cue --}}
    <div class="mt-10 flex justify-center" aria-hidden="true">
        <div class="flex h-9 w-[22px] justify-center rounded-full border pt-2"
             style="border-color: var(--border);">
            <span class="animate-cue h-1.5 w-1.5 rounded-full" style="background: var(--accent);"></span>
        </div>
    </div>
</section>
