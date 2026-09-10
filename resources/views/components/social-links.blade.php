@props(['size' => 'md'])

@php
    $social = config('portfolio.social', []);

    // Static class strings so Tailwind's scanner sees them.
    $tile = $size === 'sm' ? 'h-8 w-8' : 'h-9 w-9';
    $img  = $size === 'sm' ? 'h-4 w-4' : 'h-[1.15rem] w-[1.15rem]';
@endphp

@if (!empty($social))
    <div {{ $attributes->merge(['class' => 'flex items-center gap-2']) }}>
        @foreach ($social as $s)
            <a href="{{ $s['url'] }}"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="{{ $s['name'] }}"
               title="{{ $s['name'] }}"
               class="surface grid {{ $tile }} place-items-center rounded-xl transition-transform duration-200 hover:-translate-y-0.5">
                <img src="{{ asset($s['icon']) }}"
                     alt=""
                     class="{{ $img }} object-contain"
                     loading="lazy">
            </a>
        @endforeach
    </div>
@endif
