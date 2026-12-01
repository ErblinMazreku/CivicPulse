<div class="cp-navigation-progress" data-navigation-progress aria-hidden="true"></div>
<div class="cp-initial-loader" data-initial-loader hidden role="status" aria-live="polite" aria-atomic="true">
    <div class="cp-initial-loader-content">
        <span class="cp-initial-loader-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="M4 13.5 9.5 19 20 6" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M12 4.5a7.5 7.5 0 1 0 7.5 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
            </svg>
        </span>
        <span class="cp-initial-loader-spinner" aria-hidden="true"></span>
        <span class="cp-initial-loader-title">{{ __('ui.loading.title') }}</span>
        <span class="cp-initial-loader-description">{{ __('ui.loading.description') }}</span>
    </div>
</div>
<div
    class="cp-toast-stack"
    data-toast-container
    data-dismiss-label="{{ __('ui.dismiss_notification') }}"
    role="region"
    aria-label="{{ __('ui.notifications') }}"
>
    @if (session()->has('status'))
        <article class="cp-toast" data-toast data-toast-type="success" role="status" aria-live="polite" aria-atomic="true">
            <p class="cp-toast-message" data-toast-message>{{ session('status') }}</p>
            <button class="cp-toast-dismiss" type="button" data-toast-dismiss aria-label="{{ __('ui.dismiss_notification') }}">×</button>
        </article>
    @endif

    @if ($errors->any())
        <article class="cp-toast" data-toast data-toast-type="error" data-toast-duration="7000" role="alert" aria-live="assertive" aria-atomic="true">
            <p class="cp-toast-message" data-toast-message>{{ __('ui.validation_errors') }}</p>
            <button class="cp-toast-dismiss" type="button" data-toast-dismiss aria-label="{{ __('ui.dismiss_notification') }}">×</button>
        </article>
    @endif
</div>
