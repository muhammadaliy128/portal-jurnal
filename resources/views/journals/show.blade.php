@extends('layouts.public')

@section('title', $journal->name.' — '.($settings['site_name'] ?? 'Institut Nusantara'))

@section('content')
    @php
        $coverUrl = $journal->cover_image
            ? (str_starts_with($journal->cover_image, 'http') ? $journal->cover_image : asset($journal->cover_image))
            : null;
    @endphp

    <div class="bg-light-surface-container-low min-h-full py-gutter-lg lg:py-section-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div>
                <a href="{{ route('journals.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Katalog Jurnal</span>
                </a>
            </div>

            {{-- Detail Jurnal --}}
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg p-gutter-md sm:p-gutter-lg lg:p-gutter-xl rounded-lg bg-light-surface-container-lowest border border-light-outline-variant items-center">
                <div class="lg:col-span-4">
                    <div class="overflow-hidden rounded-md border border-light-outline-variant bg-light-primary-container">
                        @if ($coverUrl)
                            <img
                                src="{{ $coverUrl }}"
                                alt="Sampul {{ $journal->name }}"
                                class="w-full h-56 sm:h-64 lg:h-72 object-cover"
                            >
                        @else
                            <div class="w-full h-48 lg:h-64 flex flex-col items-center justify-center gap-gutter-sm text-light-primary bg-light-primary-container px-4 text-center">
                                <span class="material-symbols-outlined text-[52px]" aria-hidden="true">menu_book</span>
                                <span class="font-mono text-mono-md text-light-on-primary-container tabular-nums">
                                    {{ $journal->issn ? 'ISSN '.$journal->issn : 'Jurnal Ilmiah' }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        @if ($journal->issn)
                            <x-badge variant="primary" :tabular="true" class="font-mono px-3 py-1">
                                ISSN {{ $journal->issn }}
                            </x-badge>
                        @endif
                        <x-badge variant="accent" :tabular="true" class="px-3 py-1">
                            {{ $journal->issues_count }} Edisi Terbit
                        </x-badge>
                    </div>

                    <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                        {{ $journal->name }}
                    </h1>

                    <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                        {{ $journal->description }}
                    </p>
                </div>
            </section>

            {{-- Daftar Edisi --}}
            <section class="flex flex-col gap-gutter-lg">
                <div class="flex flex-wrap items-end justify-between gap-gutter-sm">
                    <div>
                        <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Arsip Publikasi</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-md text-light-primary">Daftar Edisi Terbit</h2>
                    </div>
                </div>

                @if ($issues->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md lg:gap-gutter-lg items-stretch">
                        @foreach ($issues as $issue)
                            <x-issue-card :issue="$issue" :journal="$journal" />
                        @endforeach
                    </div>
                @else
                    <div class="p-gutter-xl rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-center">
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada edisi terbit untuk jurnal ini.</p>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
