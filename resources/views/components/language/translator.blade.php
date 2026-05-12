<div>
    <button
        type="button"
        onclick="window.location.href='{{ languageSwitcherUrl('zh') }}'"
        class="rounded-xl p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
        title="{{ __('messages.translate_page') }}"
    >
        <span class="sr-only">{{ __('messages.translate') ?? 'Translate' }}</span>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.894 10.165l-2.884-2.884m1.768 5.596l2.884 2.884M3 14h9m4-11l.894 2.553m1.254 3.882l2.884 2.884m-5.768-1.768l-2.884-2.884" />
        </svg>
    </button>
</div>

