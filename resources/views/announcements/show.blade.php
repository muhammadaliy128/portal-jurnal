@extends('layouts.public')

@section('title', $announcement->title.' — '.($settings['site_name'] ?? 'Institut Nusantara'))

@section('content')
    @php
        $paragraphs = array_values(array_filter(
            array_map('trim', preg_split('/\r\n\r\n|\n\n/', (string) $announcement->content) ?: [])
        ));
    @endphp

    <div class="bg-light-surface-container-low py-gutter-lg lg:py-section-sm min-h-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col gap-gutter-md lg:gap-gutter-lg">
            <div>
                <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Pengumuman</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
                <article class="lg:col-span-8 flex flex-col gap-gutter-lg p-gutter-md sm:p-gutter-lg lg:p-gutter-xl rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
                    <header class="flex flex-col gap-gutter-sm pb-gutter-md border-b border-light-outline-variant">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            @if ($announcement->is_important)
                                <x-badge variant="accent" class="px-3 py-1">Pengumuman Penting</x-badge>
                            @else
                                <x-badge variant="primary" class="px-3 py-1">Informasi Resmi</x-badge>
                            @endif
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $announcement->published_at?->translatedFormat('d F Y') }}</span>
                        </div>
                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                            {{ $announcement->title }}
                        </h1>
                    </header>

                    <div class="flex flex-col gap-gutter-md">
                        @foreach ($paragraphs as $paragraph)
                            <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                                {{ $paragraph }}
                            </p>
                        @endforeach
                    </div>
                </article>

                <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-title-lg text-light-primary">Pengumuman Lainnya</h2>
                    @foreach ($otherAnnouncements as $other)
                        <x-announcement-card :announcement="$other" />
                    @endforeach
                </aside>
            </div>
        </div>
    </div>
@endsection
