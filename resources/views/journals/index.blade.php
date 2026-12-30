@extends('layouts.public')

@section('title', 'Katalog Jurnal — '.($settings['site_name'] ?? 'Institut Nusantara'))

@section('content')
    <div class="bg-light-surface-container-low min-h-full">
        {{-- Header --}}
        <section class="bg-light-surface border-b border-light-outline-variant py-gutter-lg lg:py-section-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col gap-gutter-md lg:flex-row lg:items-end lg:justify-between">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Publikasi Ilmiah</span>
                    <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Katalog Jurnal</h1>
                    <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant max-w-2xl">
                        Telusuri jurnal ilmiah terbitan {{ $settings['site_name'] ?? 'Institut Nusantara' }} beserta daftar edisi terbitnya.
                    </p>
                </div>

                <div class="shrink-0 self-start lg:self-auto px-4 py-2 rounded-md bg-light-primary-container border border-light-outline-variant">
                    <p class="font-headline text-title-lg text-light-primary tabular-nums">{{ $journals->count() }} Jurnal</p>
                </div>
            </div>
        </section>

        {{-- Pencarian & Grid Katalog --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg py-gutter-lg lg:py-section flex flex-col gap-gutter-lg">
            <form method="GET" action="{{ route('journals.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm max-w-xl">
                <label class="relative flex-1 flex items-center">
                    <span class="sr-only">Cari jurnal</span>
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3 pointer-events-none">search</span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul jurnal, ISSN, atau topik..."
                        class="w-full rounded border border-light-outline-variant bg-light-surface pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none"
                    >
                </label>
                <div class="flex items-center gap-gutter-sm">
                    <x-button type="submit" variant="primary" class="flex-1 sm:flex-initial">
                        Cari Jurnal
                    </x-button>
                    @if ($search !== '')
                        <x-button :href="route('journals.index')" variant="outline">
                            Reset
                        </x-button>
                    @endif
                </div>
            </form>

            @if ($journals->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($journals as $journal)
                        <x-journal-card :journal="$journal" />
                    @endforeach
                </div>
            @else
                <div class="p-gutter-xl rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-center flex flex-col items-center gap-gutter-xs">
                    <span class="material-symbols-outlined text-[36px] text-light-on-surface-variant" aria-hidden="true">menu_book</span>
                    <h2 class="font-headline text-title-lg text-light-primary">
                        {{ $search !== '' ? 'Jurnal tidak ditemukan' : 'Belum ada jurnal terdaftar' }}
                    </h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        {{ $search !== '' ? 'Coba kata kunci atau nomor ISSN lain.' : 'Katalog jurnal ilmiah akan ditampilkan di halaman ini.' }}
                    </p>
                </div>
            @endif
        </section>
    </div>
@endsection
