@php
    $experience = config('portfolio.experience', []);
    $education  = config('portfolio.education', []);

    $columns = array_values(array_filter([
        !empty($experience) ? ['label' => 'Experience', 'items' => $experience] : null,
        !empty($education)  ? ['label' => 'Education',  'items' => $education]  : null,
    ]));
@endphp

@if (count($columns))
<section id="journey" class="relative py-24 sm:py-28" style="background: var(--bg-sunken);">
    <div class="mx-auto max-w-6xl px-5">

        <div class="max-w-2xl" data-reveal>
            <span class="eyebrow">Journey</span>
            <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">
                Where I've been building
            </h2>
        </div>

        <div class="mt-12 grid gap-12 {{ count($columns) > 1 ? 'lg:grid-cols-2 lg:gap-16' : '' }}">
            @foreach ($columns as $col)
                <div data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms">

                    <h3 class="faint mb-7 text-[0.75rem] font-bold uppercase tracking-[0.14em]">
                        {{ $col['label'] }}
                    </h3>

                    <div class="relative">
                        {{-- Timeline spine --}}
                        <div class="absolute left-[0.4375rem] top-2 bottom-2 w-px sm:left-[0.5625rem]"
                             style="background: linear-gradient(180deg, var(--accent), transparent);"
                             aria-hidden="true"></div>

                        <div class="space-y-9">
                            @foreach ($col['items'] as $item)
                                <div class="relative pl-8 sm:pl-10">

                                    {{-- Node --}}
                                    <span class="absolute left-0 top-1.5 grid h-[0.9rem] w-[0.9rem] place-items-center rounded-full sm:h-[1.15rem] sm:w-[1.15rem]"
                                          style="background: var(--bg-elev); border: 2px solid var(--accent);"
                                          aria-hidden="true">
                                        <span class="h-1.5 w-1.5 rounded-full" style="background: var(--accent);"></span>
                                    </span>

                                    <p class="font-mono text-[0.78rem] font-medium" style="color: var(--accent-text);">
                                        {{ $item['period'] }}
                                    </p>
                                    <h4 class="mt-1.5 text-lg font-extrabold tracking-tight">{{ $item['title'] }}</h4>
                                    <p class="faint mt-0.5 text-[0.85rem] font-semibold">{{ $item['org'] }}</p>
                                    <p class="muted mt-2.5 text-[0.92rem] leading-relaxed">{{ $item['detail'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
