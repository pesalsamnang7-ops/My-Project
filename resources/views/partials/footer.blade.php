@php
    $c = config('portfolio.contact');
@endphp

<footer class="border-t py-10" style="border-color: var(--border); background: var(--bg-elev);">
    <div class="mx-auto flex max-w-6xl flex-col items-center gap-6 px-5 sm:flex-row sm:justify-between">

        <div class="flex items-center gap-2.5">
            <span class="grid h-8 w-8 place-items-center rounded-lg text-[0.72rem] font-extrabold text-white"
                  style="background: linear-gradient(135deg, var(--accent), #8b5cf6);">
                {{ config('portfolio.initials') }}
            </span>
            <div class="leading-tight">
                <p class="text-[0.88rem] font-bold">{{ config('portfolio.name') }}</p>
                <p class="faint text-[0.75rem]">{{ config('portfolio.role') }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <x-social-links size="sm" />

            @if ($c['email'])
                <a href="mailto:{{ $c['email'] }}" aria-label="Email" title="Email"
                   class="surface grid h-8 w-8 place-items-center rounded-xl transition-transform duration-200 hover:-translate-y-0.5"
                   style="color: var(--text-muted);">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16v16H4z"/><path d="m4 7 8 6 8-6"/>
                    </svg>
                </a>
            @endif
        </div>

        <p class="faint text-center text-[0.8rem]">
            &copy; {{ date('Y') }} {{ config('portfolio.name') }}. All rights reserved.
        </p>
    </div>
</footer>
