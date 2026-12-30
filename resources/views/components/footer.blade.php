@props(['settings' => []])

@php
    $siteName = $settings['site_name'] ?? 'Institut Nusantara';
    $address = $settings['address'] ?? 'Jl. Soekarno-Hatta No. 145, Kota Bandung, Jawa Barat 40235.';
    $email = $settings['email'] ?? 'humas@institut-nusantara.ac.id';
    $phone = $settings['phone'] ?? '(022) 731-4580';
    $copyright = $settings['footer_copyright'] ?? '© 2026 Institut Nusantara. Hak Cipta Dilindungi.';
    $tagline = $settings['footer_tagline'] ?? 'Portal Informasi Kampus & Jurnal Ilmiah';

    $socials = array_filter([
        ['label' => 'Instagram', 'url' => $settings['social_instagram'] ?? null, 'icon' => 'photo_camera'],
        ['label' => 'YouTube', 'url' => $settings['social_youtube'] ?? null, 'icon' => 'play_circle'],
        ['label' => 'LinkedIn', 'url' => $settings['social_linkedin'] ?? null, 'icon' => 'work'],
    ], fn ($item) => ! empty($item['url']));
@endphp

<footer class="bg-light-primary text-light-on-primary border-t border-light-outline">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg py-10 lg:py-12 grid grid-cols-1 md:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-[24px] text-accent-soft" aria-hidden="true">school</span>
                <span class="font-headline text-title-lg text-light-on-primary">{{ $siteName }}</span>
            </div>
            <p class="font-body text-body-md text-light-primary-container max-w-sm">
                {{ $address }}
            </p>
            @if (count($socials) > 0)
                <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                    @foreach ($socials as $social)
                        <a
                            href="{{ $social['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="{{ $social['label'] }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-light-outline text-light-primary-container hover:text-light-on-primary hover:border-light-primary-container font-label text-label-sm transition-colors duration-state-change"
                        >
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ $social['icon'] }}</span>
                            <span>{{ $social['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
            <h3 class="font-headline text-title-md text-light-on-primary">Navigasi Portal</h3>
            <a href="{{ route('home') }}" class="font-body text-body-md text-light-primary-container hover:text-light-on-primary transition-colors duration-state-change">Beranda</a>
            <a href="{{ route('journals.index') }}" class="font-body text-body-md text-light-primary-container hover:text-light-on-primary transition-colors duration-state-change">Katalog Jurnal</a>
            <a href="{{ route('news.index') }}" class="font-body text-body-md text-light-primary-container hover:text-light-on-primary transition-colors duration-state-change">Berita Kampus</a>
            <a href="{{ route('announcements.index') }}" class="font-body text-body-md text-light-primary-container hover:text-light-on-primary transition-colors duration-state-change">Pengumuman</a>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-sm">
            <h3 class="font-headline text-title-md text-light-on-primary">Kontak Resmi</h3>
            <p class="font-body text-body-md text-light-primary-container break-all">{{ $email }}</p>
            <p class="font-body text-body-md text-light-primary-container tabular-nums">{{ $phone }}</p>
        </div>
    </div>

    <div class="border-t border-light-outline py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
            <p class="font-body text-body-sm text-light-primary-container">{{ $copyright }}</p>
            <p class="font-body text-body-sm text-light-primary-container">{{ $tagline }}</p>
        </div>
    </div>
</footer>
