<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        {{ isset($title) ? $title . ' | ' : '' }}Admin | {{ config('app.name', 'The Nice Park Rumpin') }}
    </title>

    <meta name="theme-color" content="#183630">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen bg-brand-cream font-sans text-brand-charcoal antialiased">

    <div class="min-h-screen lg:flex">

        {{-- Sidebar --}}
        <aside class="w-full shrink-0 bg-brand-forest text-brand-cream lg:sticky lg:top-0 lg:h-screen lg:w-72">

            {{-- Brand --}}
            <div class="flex items-center gap-3 border-b border-white/10 px-6 py-6">
                <div class="grid size-11 place-items-center overflow-hidden rounded-lg bg-white p-1.5">
                    <img src="{{ asset('storage/logo.webp') }}" alt="Logo The Nice Park"
                        class="h-full w-full object-contain">
                </div>

                <div>
                    <p class="text-sm font-extrabold tracking-wider text-white">
                        THE NICE PARK
                    </p>
                    <p class="mt-1 text-[10px] font-bold tracking-[0.25em] text-brand-sunshine">
                        ADMIN PANEL
                    </p>
                </div>
            </div>

            {{-- Navigation --}}

            <nav class="space-y-2 px-4 py-6">

                <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-brand-cream/45">
                    Menu utama
                </p>
                
                <p class="mt-6 px-3 pb-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-brand-sunshine">
                    ticket
                </p>
                {{-- Kelola Produk --}}
                <a href="{{ route('admin.products.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold transition
       {{ request()->routeIs('admin.products.*') ? 'bg-brand-sunshine text-brand-forest' : 'text-brand-cream/80 hover:bg-white/10 hover:text-white' }}">
                    <span>Kelola Produk</span>
                </a>

                {{-- Pengajuan Sekolah --}}
                <a href="{{ route('admin.applications.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold transition
       {{ request()->routeIs('admin.applications.*') ? 'bg-brand-sunshine text-brand-forest' : 'text-brand-cream/80 hover:bg-white/10 hover:text-white' }}">
                    <span>Pengajuan Sekolah</span>
                </a>

                {{-- Jadwal Pemesanan --}}
                <a href="{{ route('admin.bookings.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold transition
       {{ request()->routeIs('admin.bookings.*') ? 'bg-brand-sunshine text-brand-forest' : 'text-brand-cream/80 hover:bg-white/10 hover:text-white' }}">
                    <span>Jadwal Pemesanan</span>
                </a>

                {{-- Kode Promo --}}
                <a href="{{ route('admin.promo-codes.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold transition
       {{ request()->routeIs('admin.promo-codes.*') ? 'bg-brand-sunshine text-brand-forest' : 'text-brand-cream/80 hover:bg-white/10 hover:text-white' }}">
                    <span>Kode Promo</span>
                </a>
                <p class="mt-6 px-3 pb-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-brand-sunshine">
                    keuangan
                </p>
                {{-- Keuangan --}}
                <a href="{{ route('admin.finance.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold transition
       {{ request()->routeIs('admin.finance.*') ? 'bg-brand-sunshine text-brand-forest' : 'text-brand-cream/80 hover:bg-white/10 hover:text-white' }}">
                    <span>Keuangan</span>
                </a>
                {{-- Inventaris --}}
                <a href="{{ route('admin.inventory.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold transition
       {{ request()->routeIs('admin.inventory.*') ? 'bg-brand-sunshine text-brand-forest' : 'text-brand-cream/80 hover:bg-white/10 hover:text-white' }}">
                    <span>Inventaris Lokasi</span>
                </a>
            </nav>


            {{-- Account --}}
            <div class="border-t border-white/10 px-5 py-5 lg:absolute lg:bottom-0 lg:left-0 lg:w-full">
                <p class="truncate text-sm font-bold text-white">
                    {{ auth()->user()->name }}
                </p>

                <p class="mt-1 text-xs text-brand-cream/50">
                    Administrator
                </p>

                <div class="mt-4 flex gap-2">


                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="rounded-lg bg-red-500/15 px-3 py-2 text-xs font-semibold text-red-200 hover:bg-red-500/25">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main area --}}
        <div class="min-w-0 flex-1">

            {{-- Header --}}
            <header class="border-b border-brand-border bg-brand-surface px-6 py-5 sm:px-8">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand-leaf">
                            Administrator
                        </p>

                        <h1 class="mt-1 text-xl font-extrabold text-brand-forest">
                            {{ $header ?? ($title ?? 'Dashboard') }}
                        </h1>
                    </div>


                </div>
            </header>

            {{-- Content --}}
            <main id="main-content" class="p-5 sm:p-8">
                {{ $slot }}
            </main>

        </div>
    </div>

    @stack('scripts')
</body>

</html>