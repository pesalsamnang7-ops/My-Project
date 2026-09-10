@props(['project'])

@php
    $p = $project;
    $badge = $p['role'] ?? 'Built by me';
@endphp

<article class="surface card-lift group relative flex h-full flex-col overflow-hidden rounded-3xl p-7">

    <div class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-500 group-hover:opacity-100"
         style="background: radial-gradient(110% 90% at 100% 0%, {{ $p['accent'] }}1a, transparent 60%);"
         aria-hidden="true"></div>

    <div class="relative">
        <div class="flex items-start justify-between gap-4">
            {{-- Logo tile, or a monogram when there is no logo file --}}
            {{-- White tile for every project, so logo and monogram cards match --}}
            <div class="relative grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-2xl bg-white shadow-md transition-transform duration-500 group-hover:scale-105">
                <span class="absolute text-base font-extrabold" style="color: {{ $p['accent'] }};">
                    {{ $p['short'] }}
                </span>
                @if ($p['logo'] ?? null)
                    <img src="{{ asset($p['logo']) }}"
                         alt="{{ $p['name'] }} logo"
                         class="relative h-full w-full object-contain p-1.5"
                         onerror="this.style.display='none'"
                         loading="lazy">
                @endif
            </div>

            <span class="text-[0.7rem] font-bold uppercase tracking-wider"
                  style="color: var(--accent-text);">
                {{ $badge }}
            </span>
        </div>

        <h3 class="mt-5 text-lg font-extrabold leading-snug tracking-tight">{{ $p['name'] }}</h3>
        <p class="faint mt-1 text-[0.78rem] font-medium">{{ $p['category'] }} · {{ $p['year'] }}</p>

        <p class="muted mt-3.5 text-[0.9rem] leading-relaxed">{{ $p['summary'] }}</p>

        <ul class="mt-4 space-y-2">
            @foreach ($p['work'] as $item)
                <li class="flex gap-2.5 text-[0.85rem] leading-relaxed">
                    <svg class="mt-[0.28rem] h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                         stroke="var(--accent)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                    <span class="muted">{{ $item }}</span>
                </li>
            @endforeach
        </ul>

        <div class="mt-5 flex flex-wrap gap-2">
            @foreach ($p['stack'] as $tech)
                <span class="chip !cursor-default">{{ $tech }}</span>
            @endforeach
        </div>

        @if (collect($p['links'] ?? [])->filter()->isNotEmpty())
            <div class="mt-5 border-t pt-5" style="border-color: var(--border-soft);">
                <x-store-links :links="$p['links']" compact />
            </div>
        @endif
    </div>
</article>
