@php
    $c = config('portfolio.contact');

    // Social entries flagged with 'card' => true also appear here.
    $socialCards = collect(config('portfolio.social', []))
        ->where('card', true)
        ->map(fn ($s) => [
            'label' => $s['name'],
            'value' => $s['handle'] ?? $s['name'],
            'href'  => $s['url'],
            'image' => $s['icon'],
        ])
        ->all();

    $methods = array_values(array_filter(array_merge([
        $c['email'] ? [
            'label' => 'Email',
            'value' => $c['email'],
            'href'  => 'mailto:' . $c['email'],
            'icon'  => 'M4 4h16v16H4z|m4 7 8 6 8-6',
        ] : null,
        $c['phone'] ? [
            'label' => 'Phone',
            'value' => $c['phone'],
            'href'  => 'tel:' . preg_replace('/[^\d+]/', '', $c['phone']),
            'icon'  => 'M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z',
        ] : null,
    ], $socialCards)));
@endphp

<section id="contact" class="relative overflow-hidden py-24 sm:py-28">

    <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
        <div class="animate-drift-slow absolute bottom-0 left-1/2 h-[24rem] w-[34rem] -translate-x-1/2 rounded-full opacity-[0.18] blur-[100px]"
             style="background: linear-gradient(90deg, var(--accent), #8b5cf6);"></div>
    </div>

    <div class="mx-auto max-w-6xl px-5">
        <div class="surface relative overflow-hidden rounded-3xl px-7 py-14 text-center sm:px-12 sm:py-16"
             data-reveal style="box-shadow: var(--shadow-lg);">

            <div class="pointer-events-none absolute inset-0 grid-bg opacity-70" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-2xl">
                <span class="eyebrow justify-center before:hidden">Get in touch</span>

                <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight sm:text-[2.6rem]">
                    Have an app idea?
                    <span class="block bg-clip-text text-transparent"
                          style="background-image: linear-gradient(120deg, var(--accent), #8b5cf6 60%, #ec4899);">
                        Let's build it.
                    </span>
                </h2>

                <p class="muted mx-auto mt-5 max-w-lg text-[1.02rem] leading-relaxed">
                    Whether you need an app built from scratch or an extra pair of hands on one you already have —
                    I'd be glad to hear about it.
                </p>

                @if ($c['email'])
                    <div class="mt-9 flex flex-wrap justify-center gap-3">
                        <a href="mailto:{{ $c['email'] }}" class="btn btn-primary !px-6 !py-3.5">
                            <svg class="h-[1.05rem] w-[1.05rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16v16H4z"/><path d="m4 7 8 6 8-6"/>
                            </svg>
                            Send me an email
                        </a>

                        <button type="button"
                                class="btn btn-ghost !px-6 !py-3.5"
                                data-copy="{{ $c['email'] }}">
                            <svg class="h-[1.05rem] w-[1.05rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                            </svg>
                            <span data-copy-label>Copy address</span>
                        </button>
                    </div>
                @endif
            </div>

            {{-- Contact methods: outside the prose column so the cards get full width --}}
            @if (count($methods))
                @php
                    // Static strings so Tailwind's scanner can see the classes.
                    $n     = min(count($methods), 3);
                    $cols  = [1 => 'sm:grid-cols-1', 2 => 'sm:grid-cols-2', 3 => 'sm:grid-cols-3'][$n];
                    // Keep one or two cards from stretching the full width.
                    $width = [1 => 'max-w-sm', 2 => 'max-w-2xl', 3 => 'max-w-4xl'][$n];
                @endphp
                <div class="relative mx-auto mt-12 grid gap-3 {{ $cols }} {{ $width }}">
                        @foreach ($methods as $m)
                            <a href="{{ $m['href'] }}"
                               @if (! str_starts_with($m['href'], 'mailto:') && ! str_starts_with($m['href'], 'tel:')) target="_blank" rel="noopener noreferrer" @endif
                               class="surface card-lift flex items-center gap-3 rounded-2xl px-5 py-4 text-left">
                                <span class="grid shrink-0 place-items-center" style="color: var(--accent-text);">
                                    @if ($m['image'] ?? null)
                                        <img src="{{ asset($m['image']) }}" alt=""
                                             class="h-5 w-5 object-contain" loading="lazy">
                                    @else
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                            @foreach (explode('|', $m['icon']) as $d)
                                                <path d="{{ $d }}"/>
                                            @endforeach
                                        </svg>
                                    @endif
                                </span>
                                <span class="min-w-0 leading-tight">
                                    <span class="faint block text-[0.72rem] font-semibold uppercase tracking-wider">{{ $m['label'] }}</span>
                                    <span class="block truncate text-[0.88rem] font-semibold">{{ $m['value'] }}</span>
                                </span>
                            </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
