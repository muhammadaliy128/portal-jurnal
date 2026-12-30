@extends('layouts.public')

@section('title', 'Pengumuman — '.($settings['site_name'] ?? 'Institut Nusantara'))

@section('content')
    <div class="bg-light-surface-container-low min-h-full">
        <section class="bg-light-surface border-b border-light-outline-variant py-gutter-lg lg:py-section-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Informasi Resmi</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Pengumuman Kampus</h1>
                <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant max-w-2xl">
                    Edaran akademik, jadwal penerbitan jurnal ilmiah, dan informasi resmi dari {{ $settings['site_name'] ?? 'Institut Nusantara' }}.
                </p>
            </div>
        </section>

        <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-gutter-lg py-gutter-lg lg:py-section flex flex-col gap-gutter-md">
            @if ($announcements->isNotEmpty())
                @foreach ($announcements as $announcement)
                    <x-announcement-card :announcement="$announcement" />
                @endforeach

                @if ($announcements->hasPages())
                    <div class="pt-gutter-md">
                        {{ $announcements->links() }}
                    </div>
                @endif
            @else
                <div class="p-gutter-xl rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-center">
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman yang dipublikasikan.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
