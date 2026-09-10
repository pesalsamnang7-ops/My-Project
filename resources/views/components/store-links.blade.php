@props(['links' => [], 'compact' => false])

@php
    $has = collect($links)->filter()->isNotEmpty();
    $pad = $compact ? '!px-3 !py-2 !text-[0.78rem]' : '';
@endphp

<div class="flex flex-wrap items-center gap-2.5">
    @if ($links['playstore'] ?? null)
        <a href="{{ $links['playstore'] }}" target="_blank" rel="noopener" class="btn btn-ghost {{ $pad }}">
            <svg class="h-[1.05rem] w-[1.05rem]" viewBox="0 0 24 24" fill="currentColor">
                <path d="M3.6 1.8a1.5 1.5 0 0 0-.5 1.15v18.1c0 .47.19.88.5 1.15l10.1-10.2L3.6 1.8zm11.2 9.1 2.9-2.93-9.6-5.45c-.5-.28-.99-.2-1.32.05l8.02 8.33zm0 2.2-8.02 8.33c.33.26.82.33 1.32.05l9.6-5.45-2.9-2.93zm4.06-3.85-2.3 1.3 2.46 2.48c.9-.53 1.48-1.03 1.48-1.53s-.58-1-1.48-1.53l-.16-.09-.01-.63z"/>
            </svg>
            Google Play
        </a>
    @endif

    @if ($links['appstore'] ?? null)
        <a href="{{ $links['appstore'] }}" target="_blank" rel="noopener" class="btn btn-ghost {{ $pad }}">
            <svg class="h-[1.05rem] w-[1.05rem]" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17.05 12.54c-.03-2.62 2.14-3.88 2.24-3.94-1.22-1.79-3.12-2.03-3.8-2.06-1.62-.16-3.16.95-3.98.95-.82 0-2.08-.93-3.42-.9-1.76.02-3.38 1.02-4.29 2.6-1.83 3.17-.47 7.86 1.31 10.43.87 1.26 1.9 2.67 3.26 2.62 1.31-.05 1.8-.85 3.39-.85 1.58 0 2.03.85 3.41.82 1.41-.02 2.3-1.28 3.16-2.55 1-1.46 1.41-2.88 1.43-2.95-.03-.01-2.74-1.05-2.77-4.17zM14.5 4.6c.72-.88 1.21-2.1 1.08-3.32-1.04.04-2.3.7-3.05 1.57-.67.77-1.26 2-1.1 3.19 1.16.09 2.35-.59 3.07-1.44z"/>
            </svg>
            App Store
        </a>
    @endif

    @if ($links['website'] ?? null)
        <a href="{{ $links['website'] }}" target="_blank" rel="noopener" class="btn btn-ghost {{ $pad }}">
            <svg class="h-[1.05rem] w-[1.05rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 0 20 15.3 15.3 0 0 1 0-20z"/>
            </svg>
            Website
        </a>
    @endif

    @unless ($has)
        <span class="chip !cursor-default hover:!translate-y-0 hover:!border-[color:var(--border)] hover:!text-[color:var(--text-faint)]"
              style="color: var(--text-faint);">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>
            </svg>
            Store link coming soon
        </span>
    @endunless
</div>
