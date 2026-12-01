<div class="cp-language-switcher inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded-full border border-[#dce4da] bg-white/80 p-1 text-xs font-semibold">
    @foreach (['sq' => 'Shqip', 'en' => 'English', 'sr' => 'Srpski'] as $locale => $language)
        @if (app()->getLocale() === $locale)
            <span class="rounded-full bg-[#edf4eb] px-3 py-2 text-[#17483d]" aria-current="true">{{ $language }}</span>
        @else
            <form method="POST" action="{{ route('locale.update') }}">
                @csrf
                <input type="hidden" name="locale" value="{{ $locale }}">
                <button class="rounded-full px-3 py-2 text-[#52635d] transition hover:bg-[#f3f6f1] hover:text-[#17483d] focus:outline-none focus:ring-2 focus:ring-[#4c8069]" type="submit" aria-label="{{ __('ui.language.switch_to', ['language' => $language]) }}">
                    {{ $language }}
                </button>
            </form>
        @endif
    @endforeach
</div>
