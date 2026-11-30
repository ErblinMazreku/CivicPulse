@props([
    'target',
    'hideAt' => 'md',
])

<button
    class="inline-flex size-10 items-center justify-center rounded-xl border border-[#dce4da] bg-white text-[#355b4c] transition hover:bg-[#f3f6f1] {{ $hideAt === 'lg' ? 'lg:hidden' : 'md:hidden' }}"
    type="button"
    data-nav-toggle="{{ $target }}"
    data-hide-at="{{ $hideAt }}"
    data-open-label="{{ __('ui.open_navigation') }}"
    data-close-label="{{ __('ui.close_navigation') }}"
    aria-controls="{{ $target }}"
    aria-expanded="false"
    aria-label="{{ __('ui.open_navigation') }}"
>
    <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
    </svg>
</button>
