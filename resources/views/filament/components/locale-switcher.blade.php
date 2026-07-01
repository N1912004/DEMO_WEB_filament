@php
    $currentLocale = app()->getLocale();
    $locales = [
        'vi' => ['label' => 'VI', 'flag' => '🇻🇳'],
        'en' => ['label' => 'EN', 'flag' => '🇬🇧'],
    ];
@endphp

<div class="flex items-center gap-x-1">
    @foreach ($locales as $code => $locale)
        <a
            href="{{ route('locale.switch', $code) }}"
            @class([
                'inline-flex items-center gap-x-1 rounded-lg px-2 py-1.5 text-sm font-medium transition-colors',
                'bg-primary-50 text-primary-700 dark:bg-primary-400/10 dark:text-primary-400' => $currentLocale === $code,
                'text-gray-500 hover:bg-gray-50 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300' => $currentLocale !== $code,
            ])
        >
            <span>{{ $locale['flag'] }}</span>
            <span>{{ $locale['label'] }}</span>
        </a>
    @endforeach
</div>
