<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        {{ isset($title) ? $title . ' | ' : '' }}{{ config('app.name', 'The Nice Park Rumpin') }}
    </title>

    <meta name="theme-color" content="#174B2D">
    <meta name="description"
        content="The Nice Park Rumpin — tempat menikmati keindahan alam, rekreasi, dan petualangan bersama.">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    {{-- Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-brand-cream font-sans text-brand-charcoal antialiased">

    <div class="flex min-h-screen flex-col">

        {{-- Skip navigation --}}
        <a href="#main-content"
            class="sr-only z-[100] bg-brand-sunshine px-5 py-3 font-semibold text-brand-forest focus:not-sr-only focus:absolute focus:left-4 focus:top-4">
            Lewati navigasi
        </a>

        {{-- Navigation --}}
        @include('layouts.navigation')

        {{-- Optional page heading --}}
        @isset($header)
            <header class="border-b border-brand-border bg-brand-surface">
                <div class="mx-auto max-w-7xl px-5 py-6 sm:px-8 lg:px-12">
                    {{ $header }}
                </div>
            </header>
        @endisset

        {{-- Main content --}}
        <main id="main-content" class="w-full flex-1">
            {{ $slot }}
        </main>

        {{-- Footer --}}

        <footer class="mt-auto bg-brand-forest text-brand-cream">

            {{-- Top accent --}}
            <div class="h-1 bg-brand-sunshine"></div>

            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">

                {{-- Main footer --}}
                <div class="grid gap-12 py-12 md:grid-cols-2 lg:grid-cols-12 lg:gap-8">

                    {{-- Brand --}}
                    <div class="lg:col-span-6">

                        <a href="{{ route('dashboard') }}" class="group inline-flex items-center gap-3"
                            aria-label="The Nice Park Rumpin">
                            <span
                                class="grid size-12 shrink-0 place-items-center overflow-hidden rounded-lg bg-white p-1.5">
                                <img src="{{ asset('storage/logo.webp') }}" alt="Logo The Nice Park"
                                    class="h-full w-full object-contain transition-transform duration-200 group-hover:scale-105">
                            </span>

                            <span class="leading-none">
                                <span class="block text-sm font-extrabold tracking-[0.13em] text-white">
                                    THE NICE PARK
                                </span>
                                <span class="mt-1.5 block text-[10px] font-bold tracking-[0.32em] text-brand-sunshine">
                                    RUMPIN
                                </span>
                            </span>
                        </a>

                        <p class="mt-6 max-w-md text-sm leading-7 text-brand-cream/70">
                            Nikmati pengalaman rekreasi alam dan petualangan
                            bersama keluarga, teman, maupun rombongan sekolah.
                            Ciptakan momen berharga di The Nice Park Rumpin.
                        </p>

                        <p class="mt-6 text-xs font-semibold uppercase tracking-[0.18em] text-brand-sunshine">
                            Explore Nature. Enjoy Adventure.
                        </p>
                    </div>

                    {{-- Navigation --}}
                    <div class="lg:col-span-3">
                        <h2 class="text-xs font-extrabold uppercase tracking-[0.18em] text-brand-sunshine">
                            Navigasi
                        </h2>

                        <ul class="mt-5 space-y-4 text-sm text-brand-cream/75">

                            <li>
                                <a href="{{ route('dashboard') }}"
                                    class="inline-flex items-center gap-2 transition-colors hover:text-brand-sunshine">
                                    Beranda
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('profile.edit') }}"
                                    class="transition-colors hover:text-brand-sunshine">
                                    Profil akun
                                </a>
                            </li>

                            @if (auth()->user()->role === 'admin')
                                <li>
                                    <a href="{{ route('admin.products.index') }}"
                                        class="transition-colors hover:text-brand-sunshine">
                                        Kelola produk
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('admin.finance.index') }}"
                                        class="transition-colors hover:text-brand-sunshine">
                                        Keuangan
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('admin.inventory.index') }}"
                                        class="transition-colors hover:text-brand-sunshine">
                                        Inventaris lokasi
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('admin.applications.index') }}"
                                        class="transition-colors hover:text-brand-sunshine">
                                        Pengajuan sekolah
                                    </a>
                                </li>
                            @endif

                        </ul>
                    </div>

                    {{-- Brand statement --}}
                    <div class="lg:col-span-3">
                        <h2 class="text-xs font-extrabold uppercase tracking-[0.18em] text-brand-sunshine">
                            The Nice Park
                        </h2>

                        <div class="mt-5 border-l-2 border-brand-sunshine pl-4">
                            <p class="text-lg font-bold leading-relaxed text-white">
                                A place to explore, connect, and enjoy nature.
                            </p>

                            <p class="mt-3 text-sm leading-6 text-brand-cream/65">
                                Tempat untuk menikmati alam dan menghabiskan
                                waktu berkualitas bersama orang-orang terdekat.
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Bottom footer --}}
                <div
                    class="flex flex-col gap-4 border-t border-brand-cream/15 py-6 sm:flex-row sm:items-center sm:justify-between">

                    <p class="text-xs leading-5 text-brand-cream/55">
                        &copy; {{ date('Y') }} The Nice Park Rumpin.
                        Seluruh hak cipta dilindungi.
                    </p>

                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand-cream/65">
                        Explore Nature <span class="mx-1 text-brand-sunshine">/</span>
                        Enjoy Adventure
                    </p>

                </div>
            </div>
        </footer>


    </div>

    @stack('scripts')
</body>

</html>