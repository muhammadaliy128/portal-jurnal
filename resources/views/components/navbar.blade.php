@props(['settings' => []])

@php
    $siteName = $settings['site_name'] ?? 'Institut Nusantara';
    $siteTagline = $settings['site_tagline'] ?? 'Pendidikan Vokasi Unggul';

    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Jurnal', 'route' => 'journals.index', 'active' => request()->routeIs('journals.*')],
        ['label' => 'Berita', 'route' => 'news.index', 'active' => request()->routeIs('news.*')],
        ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => request()->routeIs('announcements.*')],
    ];
@endphp

<header x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg h-16 lg:h-20 flex items-center justify-between gap-3 lg:gap-gutter-lg">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm min-w-0">
            <div class="w-9 h-9 lg:w-10 lg:h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px] lg:text-[22px]" aria-hidden="true">school</span>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-md text-light-primary leading-tight truncate">{{ $siteName }}</span>
                <span class="hidden sm:block font-label text-label-sm text-light-on-surface-variant truncate">{{ $siteTagline }}</span>
            </div>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-gutter-lg">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="font-label text-label-lg py-1 transition-colors duration-state-change {{ $item['active'] ? 'text-light-secondary border-b-2 border-light-secondary' : 'text-light-on-surface-variant hover:text-light-primary' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden md:flex items-center gap-gutter-sm">
            <x-button :href="route('journals.index')" variant="accent">
                Jelajahi Jurnal
            </x-button>
        </div>

        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-label="Buka menu navigasi"
            class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface text-light-primary transition-colors duration-state-change hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary shrink-0"
        >
            <span class="material-symbols-outlined text-[20px]" x-text="open ? 'close' : 'menu'" aria-hidden="true">menu</span>
        </button>
    </div>

    <nav
        x-show="open"
        x-cloak
        x-transition.opacity.duration.150ms
        aria-label="Navigasi Mobile"
        class="md:hidden border-t border-light-outline-variant bg-light-surface px-4 py-gutter-md flex flex-col gap-gutter-sm"
    >
        @foreach ($navItems as $item)
            <a
                href="{{ route($item['route']) }}"
                @if ($item['active']) aria-current="page" @endif
                class="font-label text-label-lg py-1.5 transition-colors duration-state-change {{ $item['active'] ? 'text-light-secondary' : 'text-light-on-surface hover:text-light-primary' }}"
            >
                {{ $item['label'] }}
            </a>
        @endforeach
        <div class="pt-gutter-sm border-t border-light-outline-variant">
            <x-button :href="route('journals.index')" variant="accent" class="w-full">
                Jelajahi Jurnal
            </x-button>
        </div>
    </nav>
</header>
