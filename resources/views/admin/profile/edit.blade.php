@extends('layouts.admin')

@section('title', 'Sambutan & Visi-Misi')
@section('heading', 'Sambutan & Visi-Misi')

@section('content')
    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')

        {{-- Sambutan Rektor --}}
        <section class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
            <div class="pb-gutter-sm border-b border-light-outline-variant">
                <h2 class="font-headline text-title-lg text-light-primary">Sambutan Rektor</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Konten ini ditampilkan pada bagian sambutan di halaman beranda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface">Nama Rektor <span class="text-light-secondary">*</span></span>
                    <input type="text" name="director_name" value="{{ old('director_name', $settings['director_name'] ?? '') }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
                    <x-admin.field-error name="director_name" />
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface">Jabatan <span class="text-light-secondary">*</span></span>
                    <input type="text" name="director_title" value="{{ old('director_title', $settings['director_title'] ?? '') }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
                    <x-admin.field-error name="director_title" />
                </label>
            </div>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface">Judul Sambutan <span class="text-light-secondary">*</span></span>
                <input type="text" name="director_greeting_title" value="{{ old('director_greeting_title', $settings['director_greeting_title'] ?? '') }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
                <x-admin.field-error name="director_greeting_title" />
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface">Isi Sambutan <span class="text-light-secondary">*</span></span>
                <textarea name="director_greeting_body" rows="5" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('director_greeting_body', $settings['director_greeting_body'] ?? '') }}</textarea>
                <span class="font-body text-body-sm text-light-on-surface-variant">Pisahkan paragraf dengan satu baris kosong.</span>
                <x-admin.field-error name="director_greeting_body" />
            </label>

            <div class="flex flex-col gap-gutter-xs">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface">Foto Rektor (JPG/PNG/WebP, maks. 1 MB)</span>
                    <input type="file" name="director_photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-body text-body-sm file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-light-primary-container file:text-light-primary file:font-label file:text-label-md">
                </label>
                <x-admin.field-error name="director_photo" />
                @if (! empty($settings['director_photo']))
                    <div class="pt-1">
                        <img src="{{ str_starts_with($settings['director_photo'], 'http') ? $settings['director_photo'] : asset($settings['director_photo']) }}" alt="Foto Rektor" class="w-20 h-24 object-cover rounded border border-light-outline-variant">
                    </div>
                @endif
            </div>
        </section>

        {{-- Visi & Misi --}}
        <section class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-md sm:p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
            <div class="pb-gutter-sm border-b border-light-outline-variant">
                <h2 class="font-headline text-title-lg text-light-primary">Visi & Misi</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">Ditampilkan pada bagian Visi & Misi di halaman beranda.</p>
            </div>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface">Visi Institusi <span class="text-light-secondary">*</span></span>
                <textarea name="vision" rows="3" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('vision', $settings['vision'] ?? '') }}</textarea>
                <x-admin.field-error name="vision" />
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface">Misi Strategis <span class="text-light-secondary">*</span></span>
                <textarea name="mission" rows="5" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('mission', $settings['mission'] ?? '') }}</textarea>
                <span class="font-body text-body-sm text-light-on-surface-variant">Tulis satu poin misi per baris.</span>
                <x-admin.field-error name="mission" />
            </label>
        </section>

        <div class="flex justify-end">
            <x-button type="submit" variant="primary" class="w-full sm:w-auto px-6 py-3">
                Simpan Perubahan
            </x-button>
        </div>
    </form>
@endsection
