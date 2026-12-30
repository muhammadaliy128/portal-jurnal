@extends('layouts.public')

@section('title', 'Berita Kampus — '.($settings['site_name'] ?? 'Institut Nusantara'))

@section('content')
    <div class="bg-light-surface-container-low min-h-full">
        <section class="bg-light-surface border-b border-light-outline-variant py-gutter-lg lg:py-section-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Kabar Kampus</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Berita & Kegiatan</h1>
                <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant max-w-2xl">
                    Liputan terbaru mengenai prestasi mahasiswa, kerja sama industri, dan kegiatan akademik di {{ $settings['site_name'] ?? 'Institut Nusantara' }}.
                </p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg py-gutter-lg lg:py-section flex flex-col gap-gutter-lg">
            @if ($newsItems->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($newsItems as $article)
                        <x-news-card
                            :article="$article"
                            :badge-variant="$loop->even ? 'accent' : 'primary'"
                        />
                    @endforeach
                </div>

                @if ($newsItems->hasPages())
                    <div class="pt-gutter-md">
                        {{ $newsItems->links() }}
                    </div>
                @endif
            @else
                <div class="p-gutter-xl rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-center">
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita yang dipublikasikan.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
