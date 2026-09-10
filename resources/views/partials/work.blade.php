@php
    $all       = collect(config('portfolio.projects'));
    $featured  = $all->where('kind', 'owned')->where('featured', true)->values();
    $alsoBuilt = $all->where('kind', 'owned')->where('featured', false)->values();
    $team      = $all->where('kind', 'team')->values();
    $company   = config('portfolio.company');
@endphp

<section id="work" class="relative py-24 sm:py-28" style="background: var(--bg-sunken);">
    <div class="mx-auto max-w-6xl px-5">

        {{-- ---------------- Apps I built ---------------- --}}
        <div class="max-w-2xl" data-reveal>
            <span class="eyebrow">Selected work</span>
            <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">
                Apps I built and shipped
            </h2>
            <p class="muted mt-4 text-[1.02rem] leading-relaxed">
                Applications I developed{{ $company ? ' at ' . $company : '' }} and took through to release
                on Google Play and the App Store.
            </p>
        </div>

        <div class="mt-12 space-y-8">
            @foreach ($featured as $i => $p)
                @php
                    // Alternate which side the logo sits on. Static class strings
                    // so Tailwind's scanner picks them up.
                    $flip     = $i % 2 === 1;
                    $gridCols = $flip ? 'md:grid-cols-[1fr_minmax(0,22rem)]' : 'md:grid-cols-[minmax(0,22rem)_1fr]';
                    $logoOrd  = $flip ? 'md:order-2' : 'md:order-1';
                    $bodyOrd  = $flip ? 'md:order-1' : 'md:order-2';
                @endphp

                <article class="surface card-lift group relative overflow-hidden rounded-3xl"
                         data-reveal style="--reveal-delay: {{ $i * 120 }}ms">

                    {{-- accent wash --}}
                    <div class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-500 group-hover:opacity-100"
                         style="background: radial-gradient(120% 100% at 0% 0%, {{ $p['accent'] }}1f, transparent 60%);"
                         aria-hidden="true"></div>

                    <div class="relative grid gap-0 {{ $gridCols }}">

                        {{-- Logo panel --}}
                        <div class="flex items-center justify-center p-10 md:p-12 {{ $logoOrd }}"
                             style="background: linear-gradient(150deg, {{ $p['accent'] }}22, {{ $p['accent'] }}0a);">
                            <div class="relative">
                                <div class="absolute -inset-6 rounded-full opacity-30 blur-3xl transition-opacity duration-500 group-hover:opacity-60"
                                     style="background: {{ $p['accent'] }};" aria-hidden="true"></div>
                                <div class="relative grid h-36 w-36 place-items-center overflow-hidden rounded-3xl bg-white shadow-lg transition-transform duration-500 group-hover:scale-[1.04] sm:h-40 sm:w-40">
                                    <span class="absolute text-3xl font-extrabold tracking-tight" style="color: {{ $p['accent'] }};">
                                        {{ $p['short'] }}
                                    </span>
                                    @if ($p['logo'] ?? null)
                                        <img src="{{ asset($p['logo']) }}"
                                             alt="{{ $p['name'] }} logo"
                                             class="relative h-full w-full object-contain p-3"
                                             onerror="this.style.display='none'"
                                             loading="lazy">
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="p-7 sm:p-9 {{ $bodyOrd }}">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="inline-flex items-center gap-1.5 text-[0.72rem] font-bold uppercase tracking-wider"
                                      style="color: var(--accent-text);">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 6 9 17l-5-5"/>
                                    </svg>
                                    Built by me
                                </span>
                                <span class="faint text-[0.78rem]">·</span>
                                <span class="faint text-[0.78rem] font-medium">{{ $p['category'] }}</span>
                                <span class="faint text-[0.78rem]">·</span>
                                <span class="faint text-[0.78rem] font-medium">{{ $p['year'] }}</span>
                            </div>

                            <h3 class="mt-3.5 text-2xl font-extrabold tracking-tight">{{ $p['name'] }}</h3>

                            <p class="muted mt-3 text-[0.95rem] leading-relaxed">{{ $p['summary'] }}</p>

                            <ul class="mt-5 space-y-2">
                                @foreach ($p['work'] as $item)
                                    <li class="flex gap-2.5 text-[0.88rem] leading-relaxed">
                                        <svg class="mt-[0.3rem] h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                             stroke="var(--accent)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 6 9 17l-5-5"/>
                                        </svg>
                                        <span class="muted">{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="mt-6 flex flex-wrap gap-2">
                                @foreach ($p['stack'] as $tech)
                                    <span class="chip !cursor-default">{{ $tech }}</span>
                                @endforeach
                            </div>

                            <div class="mt-6 border-t pt-6" style="border-color: var(--border-soft);">
                                <x-store-links :links="$p['links']" />
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Smaller builds --}}
        @if ($alsoBuilt->isNotEmpty())
            <div class="mt-10 grid gap-6 md:grid-cols-2">
                @foreach ($alsoBuilt as $i => $p)
                    <div class="h-full" data-reveal style="--reveal-delay: {{ $i * 120 }}ms">
                        <x-project-card :project="$p" />
                    </div>
                @endforeach
            </div>
        @endif

        {{-- ---------------- Team contributions ---------------- --}}
        @if ($team->isNotEmpty())
            <div class="mt-24 max-w-2xl" data-reveal>
                <span class="eyebrow">Collaboration</span>
                <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">
                    Built with the team
                </h2>
                <p class="muted mt-4 text-[1.02rem] leading-relaxed">
                    School management apps already in production, where I worked alongside the team to add
                    new features, fix bugs and improve what was there.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2">
                @foreach ($team as $i => $p)
                    <div class="h-full" data-reveal style="--reveal-delay: {{ $i * 120 }}ms">
                        <x-project-card :project="$p" />
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
