<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — {{ $settings['site_name'] ?? 'Institut Nusantara' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface-container-low text-light-on-surface font-body antialiased min-h-screen flex flex-col">
    <main class="flex-1 flex items-center justify-center p-4 sm:p-6">
        <div class="w-full max-w-md flex flex-col gap-gutter-lg">
            <div class="flex flex-col items-center gap-gutter-sm text-center">
                <a href="{{ route('home') }}" class="w-12 h-12 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[26px]" aria-hidden="true">school</span>
                </a>
                <div>
                    <h1 class="font-headline text-headline-sm text-light-primary">Login Panel Admin</h1>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $settings['site_name'] ?? 'Institut Nusantara' }}</p>
                </div>
            </div>

            <div class="p-gutter-lg sm:p-gutter-xl rounded-lg bg-light-surface border border-light-outline-variant flex flex-col gap-gutter-md">
                @if (session('status'))
                    <div role="status" class="p-gutter-md rounded bg-success-soft text-on-success-soft font-body text-body-sm">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="flex flex-col gap-gutter-md">
                    @csrf

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-on-surface">Email Admin</span>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="nama@domain.ac.id"
                            class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none"
                        >
                        <x-admin.field-error name="email" />
                    </label>

                    <label class="flex flex-col gap-gutter-xs" x-data="{ show: false }">
                        <span class="font-label text-label-md text-light-on-surface">Password</span>
                        <div class="relative flex items-center">
                            <input
                                :type="show ? 'text' : 'password'"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="w-full rounded border border-light-outline-variant bg-light-surface pl-3.5 pr-11 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none"
                            >
                            <button
                                type="button"
                                @click="show = !show"
                                :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                                class="absolute right-2.5 inline-flex items-center justify-center w-8 h-8 text-light-on-surface-variant hover:text-light-primary cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-[20px]" x-text="show ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                        <x-admin.field-error name="password" />
                    </label>

                    <label class="inline-flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    <x-button type="submit" variant="primary" class="w-full py-3 mt-1">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                        <span>Masuk</span>
                    </x-button>
                </form>
            </div>

            <div class="text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-primary hover:text-light-secondary">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </main>
</body>
</html>
