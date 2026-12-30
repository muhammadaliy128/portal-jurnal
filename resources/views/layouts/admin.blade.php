<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — {{ $settings['site_name'] ?? 'Institut Nusantara' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $siteName = $settings['site_name'] ?? 'Institut Nusantara';
    $navItems = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Jurnal Ilmiah', 'icon' => 'menu_book', 'route' => 'admin.journals.index', 'active' => request()->routeIs('admin.journals.*')],
        ['label' => 'Edisi Terbit', 'icon' => 'library_books', 'route' => 'admin.issues.index', 'active' => request()->routeIs('admin.issues.*')],
        ['label' => 'Berita', 'icon' => 'newspaper', 'route' => 'admin.news.index', 'active' => request()->routeIs('admin.news.*')],
        ['label' => 'Pengumuman', 'icon' => 'campaign', 'route' => 'admin.announcements.index', 'active' => request()->routeIs('admin.announcements.*')],
        ['label' => 'Program Studi', 'icon' => 'school', 'route' => 'admin.study-programs.index', 'active' => request()->routeIs('admin.study-programs.*')],
        ['label' => 'Fasilitas', 'icon' => 'science', 'route' => 'admin.facilities.index', 'active' => request()->routeIs('admin.facilities.*')],
        ['label' => 'Sambutan & Visi-Misi', 'icon' => 'article', 'route' => 'admin.profile.edit', 'active' => request()->routeIs('admin.profile.*')],
    ];
@endphp
<body class="bg-light-surface-container-low text-light-on-surface font-body antialiased overflow-x-hidden">
    <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen flex">
        {{-- Mobile Backdrop --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity.duration.150ms
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/40 lg:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-light-primary text-light-on-primary flex flex-col transition-transform duration-200 ease-out lg:translate-x-0 lg:static lg:shrink-0"
        >
            <div class="h-16 lg:h-20 px-5 flex items-center justify-between border-b border-light-outline/40">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm min-w-0">
                    <div class="w-9 h-9 rounded bg-light-secondary text-light-on-secondary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">admin_panel_settings</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-headline text-title-md text-light-on-primary leading-tight truncate">Panel Admin</span>
                        <span class="font-label text-label-sm text-light-primary-container truncate">{{ $siteName }}</span>
                    </div>
                </a>
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    aria-label="Tutup menu"
                    class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded text-light-primary-container hover:text-light-on-primary hover:bg-white/10"
                >
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                </button>
            </div>

            <nav aria-label="Menu Admin" class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-1">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @click="sidebarOpen = false"
                        @if ($item['active']) aria-current="page" @endif
                        class="flex items-center gap-3 px-3 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change {{ $item['active'] ? 'bg-light-secondary text-light-on-secondary' : 'text-light-primary-container hover:bg-white/10 hover:text-light-on-primary' }}"
                    >
                        <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">{{ $item['icon'] }}</span>
                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-3 border-t border-light-outline/40 flex flex-col gap-2">
                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center gap-3 px-3 py-2 rounded font-label text-label-md text-light-primary-container hover:bg-white/10 hover:text-light-on-primary transition-colors duration-state-change"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                    <span>Lihat Halaman Publik</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2 rounded font-label text-label-md text-accent-soft hover:bg-white/10 transition-colors duration-state-change cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Column --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-30 h-16 bg-light-surface border-b border-light-outline-variant px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        aria-label="Buka menu admin"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low shrink-0"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
                    </button>
                    <h1 class="font-headline text-title-md sm:text-title-lg text-light-primary truncate">
                        @yield('heading', 'Dashboard')
                    </h1>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <span class="hidden sm:inline font-body text-body-sm text-light-on-surface-variant truncate max-w-[180px]">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low font-label text-label-md transition-colors duration-state-change cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto flex flex-col gap-gutter-lg">
                <x-admin.flash />
                @yield('content')
            </main>
        </div>
    </div>

    <x-admin.confirm-delete />
</body>
</html>
