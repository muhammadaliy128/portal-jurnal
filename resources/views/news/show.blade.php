@extends('layouts.public')

@section('title', $article->title.' — '.($settings['site_name'] ?? 'Institut Nusantara'))

@section('content')
    @php
        $paragraphs = array_values(array_filter(
            array_map('trim', preg_split('/\r\n\r\n|\n\n/', (string) $article->content) ?: [])
        ));
    @endphp

    <div class="bg-light-surface-container-low py-gutter-lg lg:py-section-sm min-h-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col gap-gutter-md lg:gap-gutter-lg">
            <div>
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Berita</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
                <article class="lg:col-span-8 flex flex-col gap-gutter-lg p-gutter-md sm:p-gutter-lg lg:p-gutter-xl rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
                    <header class="flex flex-col gap-gutter-sm pb-gutter-md border-b border-light-outline-variant">
                        @if ($article->category)
                            <x-badge variant="primary" class="self-start px-3 py-1">{{ $article->category }}</x-badge>
                        @endif
                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                            {{ $article->title }}
                        </h1>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            {{ $article->published_at?->translatedFormat('d F Y') }}@if ($article->author) · {{ $article->author }}@endif
                        </p>
                    </header>

                    @if ($article->image_path)
                        <img
                            src="{{ str_starts_with($article->image_path, 'http') ? $article->image_path : asset($article->image_path) }}"
                            alt="{{ $article->title }}"
                            class="w-full h-56 sm:h-72 lg:h-[360px] object-cover rounded-md border border-light-outline-variant"
                        >
                    @endif

                    <div class="flex flex-col gap-gutter-md">
                        @foreach ($paragraphs as $paragraph)
                            <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                                {{ $paragraph }}
                            </p>
                        @endforeach
                    </div>
                </article>

                <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-title-lg text-light-primary">Berita Lainnya</h2>
                    @foreach ($relatedNews as $related)
                        <a
                            href="{{ route('news.show', $related->slug) }}"
                            class="flex flex-col gap-gutter-xs p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change"
                        >
                            @if ($related->category)
                                <span class="font-label text-label-md text-light-secondary">{{ $related->category }}</span>
                            @endif
                            <h3 class="font-headline text-title-md text-light-primary">{{ $related->title }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $related->published_at?->translatedFormat('d F Y') }}</p>
                        </a>
                    @endforeach
                </aside>
            </div>
        </div>
    </div>
@endsection
