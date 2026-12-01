<button
    class="inline-flex size-10 items-center justify-center rounded-xl border border-[#dce4da] bg-white text-[#355b4c] transition hover:bg-[#f3f6f1] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4c8069]"
    type="button"
    data-theme-toggle
    data-dark-label="{{ __('ui.theme.switch_to_dark') }}"
    data-light-label="{{ __('ui.theme.switch_to_light') }}"
    aria-label="{{ __('ui.theme.switch_to_dark') }}"
    aria-pressed="false"
    title="{{ __('ui.theme.switch_to_dark') }}"
>
    <svg class="size-5" data-theme-icon="moon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M20.2 15.2A8.4 8.4 0 0 1 8.8 3.8 8.5 8.5 0 1 0 20.2 15.2Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
    <svg class="hidden size-5" data-theme-icon="sun" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.7" />
        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
    </svg>
</button>
