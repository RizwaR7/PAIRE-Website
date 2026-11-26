@php
    $currentLocale = app()->getLocale();
@endphp

<div class="inline-flex items-center rounded-full border border-gray-200 dark:border-navy-800 overflow-hidden text-[11px] font-bold leading-none">
    <form method="POST" action="{{ route('locale.switch', 'id') }}" class="m-0">
        @csrf
        <button type="submit"
                class="px-2 py-1.5 transition-colors {{ $currentLocale === 'id'
                    ? 'bg-navy-700 text-white'
                    : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-navy-800' }}"
                title="Bahasa Indonesia">
            IDN
        </button>
    </form>
    <form method="POST" action="{{ route('locale.switch', 'en') }}" class="m-0">
        @csrf
        <button type="submit"
                class="px-2 py-1.5 transition-colors {{ $currentLocale === 'en'
                    ? 'bg-navy-700 text-white'
                    : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-navy-800' }}"
                title="English">
            ENG
        </button>
    </form>
</div>