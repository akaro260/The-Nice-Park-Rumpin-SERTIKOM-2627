
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Pesan tiket kunjungan dan ajukan paket sekolah The Nice Park Rumpin.">

    <title>The Nice Park Rumpin — Adventure Starts Here</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }
    </style>
</head>

<body class="bg-brand-cream font-sans text-brand-charcoal antialiased">

    {{-- SKIP NAVIGATION --}}
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-xl focus:bg-white focus:p-4 focus:text-brand-forest">
        Lewati ke konten utama
    </a>

    {{-- NAVBAR --}}
    <header class="sticky top-0 z-50 border-b border-white/10 bg-brand-forest text-brand-cream shadow-md">
        <nav x-data="{ open: false }"
             @keydown.escape.window="open = false"
             class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10"
             aria-label="Navigasi utama">

            <div class="flex min-h-[76px] items-center justify-between gap-5">

                {{-- LOGO --}}
                <a href="#utama" class="flex shrink-0 items-center gap-3">
                    <span class="grid size-11 place-items-center overflow-hidden rounded-xl bg-white">
                        <img
                            src="{{ asset('storage/logo.webp') }}"
                            alt="Logo The Nice Park"
                            class="h-10 w-10 object-contain"
                        >
                    </span>

                    <span>
                        <span class="block text-sm font-black tracking-wider">
                            THE NICE PARK
                        </span>
                        <span class="mt-1 block text-[10px] font-bold tracking-[0.3em] text-brand-sunshine">
                            RUMPIN
                        </span>
                    </span>
                </a>

                {{-- DESKTOP NAVIGATION --}}
                <div class="hidden items-center gap-8 lg:flex">
                    <a href="#utama" class="text-sm font-medium transition hover:text-brand-sunshine">
                        Beranda
                    </a>

                    <a href="#tentang" class="text-sm font-medium transition hover:text-brand-sunshine">
                        Tentang
                    </a>

                    <a href="#tiket" class="text-sm font-medium transition hover:text-brand-sunshine">
                        Tiket
                    </a>

                    <a href="#paket-sekolah" class="text-sm font-medium transition hover:text-brand-sunshine">
                        Paket Sekolah
                    </a>
                </div>

                {{-- AUTH BUTTONS --}}
                <div class="hidden items-center gap-3 lg:flex">
                    @auth
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.products.index') }}"
                               class="rounded-full border border-white/30 px-5 py-2.5 text-sm font-semibold transition hover:border-brand-sunshine hover:text-brand-sunshine">
                                Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}"
                               class="rounded-full border border-white/30 px-5 py-2.5 text-sm font-semibold transition hover:border-brand-sunshine hover:text-brand-sunshine">
                                Pesanan Saya
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="rounded-full px-4 py-2.5 text-sm font-semibold transition hover:text-brand-sunshine">
                            Masuk
                        </a>

                        <a href="{{ route('register') }}"
                           class="rounded-full bg-brand-sunshine px-6 py-3 text-sm font-bold text-brand-forest transition hover:bg-white">
                            Daftar Sekarang
                        </a>
                    @endauth
                </div>

                {{-- MOBILE BUTTON --}}
                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-navigation"
                    :aria-label="open ? 'Tutup navigasi' : 'Buka navigasi'"
                    class="grid size-11 place-items-center rounded-xl border border-white/30 lg:hidden"
                >
                    <svg x-show="!open" class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                    <svg x-show="open" x-cloak class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>

            {{-- MOBILE NAVIGATION --}}
            <div
                id="mobile-navigation"
                x-show="open"
                x-cloak
                x-transition
                class="border-t border-white/15 py-5 lg:hidden"
            >
                <div class="flex flex-col gap-2">
                    <a @click="open = false" href="#utama" class="rounded-lg px-4 py-3 transition hover:bg-white/10">
                        Beranda
                    </a>

                    <a @click="open = false" href="#tentang" class="rounded-lg px-4 py-3 transition hover:bg-white/10">
                        Tentang
                    </a>

                    <a @click="open = false" href="#tiket" class="rounded-lg px-4 py-3 transition hover:bg-white/10">
                        Tiket
                    </a>

                    <a @click="open = false" href="#paket-sekolah" class="rounded-lg px-4 py-3 transition hover:bg-white/10">
                        Paket Sekolah
                    </a>

                    <div class="mt-3 grid grid-cols-2 gap-3 border-t border-white/15 pt-4">
                        @auth
                            @if (auth()->user()->role === 'admin')
                                <a href="{{ route('admin.products.index') }}"
                                   class="rounded-full border border-white/30 px-4 py-3 text-center text-sm font-semibold">
                                    Dashboard Admin
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}"
                                   class="rounded-full border border-white/30 px-4 py-3 text-center text-sm font-semibold">
                                    Pesanan Saya
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                               class="rounded-full border border-white/30 px-4 py-3 text-center text-sm font-semibold">
                                Masuk
                            </a>

                            <a href="{{ route('register') }}"
                               class="rounded-full bg-brand-sunshine px-4 py-3 text-center text-sm font-bold text-brand-forest">
                                Daftar
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>


    <main id="main-content">

        {{-- HERO --}}
        <section id="utama" class="relative overflow-hidden bg-brand-forest">

            <div class="absolute -right-32 -top-32 size-96 rounded-full bg-brand-leaf/30 blur-3xl"></div>
            <div class="absolute -bottom-40 -left-20 size-96 rounded-full bg-brand-sunshine/10 blur-3xl"></div>

            <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 sm:px-8 sm:py-20 lg:grid-cols-2 lg:px-10 lg:py-24">

                {{-- HERO TEXT --}}
                <div class="relative z-10">

                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-sunshine/40 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-brand-sunshine">
                        <span class="size-2 rounded-full bg-brand-sunshine"></span>
                        Your Nature Escape
                    </span>

                    <h1 class="mt-7 max-w-xl text-4xl font-black leading-[1.12] tracking-tight text-white sm:text-5xl lg:text-6xl">
                        Saatnya
                        <span class="text-brand-sunshine">berpetualang</span>
                        dan menciptakan cerita.
                    </h1>

                    <p class="mt-6 max-w-lg text-base leading-8 text-brand-cream/80 sm:text-lg">
                        Nikmati waktu berkualitas bersama keluarga, teman, dan rombongan sekolah di The Nice Park Rumpin.
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="#tiket"
                           class="inline-flex min-h-14 items-center justify-center rounded-full bg-brand-sunshine px-7 text-sm font-extrabold text-brand-forest transition hover:bg-white">
                            Jelajahi Tiket
                            <span class="ml-3 text-lg">→</span>
                        </a>

                        <a href="#paket-sekolah"
                           class="inline-flex min-h-14 items-center justify-center rounded-full border border-white/40 px-7 text-sm font-bold text-white transition hover:bg-white/10">
                            Kunjungan Sekolah
                        </a>
                    </div>

                    <div class="mt-12 flex flex-wrap gap-x-8 gap-y-4 border-t border-white/20 pt-7">
                        <div>
                            <p class="text-2xl font-black text-brand-sunshine">01</p>
                            <p class="mt-1 text-xs text-brand-cream/70">Pilih tiket</p>
                        </div>

                        <div>
                            <p class="text-2xl font-black text-brand-sunshine">02</p>
                            <p class="mt-1 text-xs text-brand-cream/70">Tentukan tanggal</p>
                        </div>

                        <div>
                            <p class="text-2xl font-black text-brand-sunshine">03</p>
                            <p class="mt-1 text-xs text-brand-cream/70">Siap berkunjung</p>
                        </div>
                    </div>
                </div>

                {{-- HERO IMAGE --}}
                <div class="relative">
                    <div class="absolute -inset-4 rotate-3 rounded-[2rem] bg-brand-sunshine/20"></div>

                    <div class="relative overflow-hidden rounded-[2rem] border-4 border-white/20 shadow-2xl">
                        <img
                            src="{{ asset('storage/Hero.webp') }}"
                            alt="Suasana The Nice Park Rumpin"
                            class="aspect-[4/3] w-full object-cover sm:aspect-[5/4]"
                        >

                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-brand-forest/90 via-brand-forest/30 to-transparent p-6 pt-20">
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-sunshine">
                                Explore • Enjoy • Remember
                            </p>

                            <p class="mt-2 text-xl font-extrabold text-white sm:text-2xl">
                                Petualangan dimulai di sini.
                            </p>
                        </div>
                    </div>

                    <div class="absolute -bottom-6 -left-4 rounded-2xl bg-brand-sunshine px-5 py-4 shadow-xl sm:-left-8">
                        <p class="text-xs font-bold uppercase tracking-wider text-brand-forest">
                            The Nice Park
                        </p>

                        <p class="mt-1 text-lg font-black text-brand-forest">
                            Rumpin, Bogor
                        </p>
                    </div>
                </div>
            </div>
        </section>


        {{-- TENTANG --}}
        <section id="tentang" class="bg-brand-cream px-5 py-20 sm:px-8 lg:px-10 lg:py-28">

            <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[0.85fr_1.15fr]">

                <div>
                    <span class="text-xs font-extrabold uppercase tracking-[0.22em] text-brand-leaf">
                        Kenali The Nice Park
                    </span>

                    <h2 class="mt-5 text-3xl font-black leading-tight text-brand-forest sm:text-4xl lg:text-5xl">
                        Lebih dari sekadar tempat untuk berkunjung.
                    </h2>

                    <div class="mt-6 h-1.5 w-20 rounded-full bg-brand-sunshine"></div>
                </div>

                <div class="rounded-3xl border border-brand-border bg-white p-7 shadow-sm sm:p-10">
                    <p class="text-lg leading-9 text-brand-charcoal">
                        The Nice Park Rumpin adalah tujuan wisata di Rumpin, Bogor, untuk menikmati waktu bersama keluarga, teman, maupun rombongan sekolah.
                    </p>

                    <p class="mt-5 leading-8 text-brand-secondary">
                        Temukan pilihan tiket kunjungan dan paket sekolah melalui katalog. Informasi harga mengikuti data terbaru yang dikelola oleh pengelola.
                    </p>

                    <a href="#tiket"
                       class="mt-7 inline-flex items-center gap-3 font-bold text-brand-forest transition hover:text-brand-leaf">
                        Lihat pilihan tiket
                        <span class="text-xl">→</span>
                    </a>
                </div>
            </div>
        </section>


        {{-- TIKET UMUM --}}
        <section id="tiket" class="border-y border-brand-border bg-white px-5 py-20 sm:px-8 lg:px-10 lg:py-28">

            <div class="mx-auto max-w-7xl">

                <div class="mb-12 flex flex-col justify-between gap-5 md:flex-row md:items-end">
                    <div>
                        <span class="text-xs font-extrabold uppercase tracking-[0.22em] text-brand-leaf">
                            Plan Your Visit
                        </span>

                        <h2 class="mt-4 text-3xl font-black text-brand-forest sm:text-4xl">
                            Tiket Kunjungan
                        </h2>

                        <p class="mt-4 max-w-xl leading-7 text-brand-secondary">
                            Pilih tiket yang sesuai dengan rencana kunjunganmu. Harga terbaru tersedia langsung di katalog.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-brand-cream px-5 py-3 text-xs font-bold text-brand-forest">
                        TIKET UMUM
                    </span>
                </div>

                <div class="grid gap-7 sm:grid-cols-2 xl:grid-cols-3">

                    @forelse ($generalTickets as $ticket)
                        @php($pricing = $ticketPricing[$ticket->id] ?? null)

                        <article class="group flex flex-col overflow-hidden rounded-3xl border border-brand-border bg-brand-cream shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                            {{-- TICKET IMAGE --}}
                            <div class="group/image relative aspect-[16/10] overflow-hidden bg-brand-forest">

                                @if ($ticket->image)
                                    <img
                                        src="{{ asset('storage/' . $ticket->image) }}"
                                        alt="{{ $ticket->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover/image:scale-105"
                                    >
                                @else
                                    <div class="flex h-full w-full flex-col items-center justify-center text-brand-cream">
                                        <svg class="size-12 text-brand-sunshine" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                                            <circle cx="8.5" cy="8.5" r="1.5"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 21"/>
                                        </svg>

                                        <p class="mt-3 text-xs font-semibold">
                                            Gambar belum tersedia
                                        </p>
                                    </div>
                                @endif

                                <span class="absolute left-5 top-5 rounded-full bg-brand-sunshine px-4 py-2 text-[10px] font-extrabold uppercase tracking-wider text-brand-forest">
                                    Tiket Umum
                                </span>
                            </div>

                            {{-- TICKET INFORMATION --}}
                            <div class="flex flex-1 flex-col p-6">

                                <h3 class="text-xl font-extrabold text-brand-forest">
                                    {{ $ticket->name }}
                                </h3>

                                @if ($ticket->description)
                                    <p class="mt-3 line-clamp-3 text-sm leading-7 text-brand-secondary">
                                        {{ $ticket->description }}
                                    </p>
                                @else
                                    <p class="mt-3 text-sm leading-7 text-brand-secondary">
                                        Pilihan tiket kunjungan The Nice Park Rumpin.
                                    </p>
                                @endif

                                {{-- PRICE --}}
                                <div class="mt-6 border-t border-brand-border pt-5">

                                    @if ($pricing)
                                        @if ($pricing['is_discounted'])
                                            <p class="text-xs font-medium text-brand-secondary line-through">
                                                Rp {{ number_format($pricing['normal_unit_amount'], 0, ',', '.') }}
                                            </p>

                                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                                <span class="rounded-md bg-brand-sunshine px-2 py-1 text-[10px] font-black uppercase text-brand-forest">
                                                    Promo
                                                </span>

                                                <p class="text-2xl font-black text-brand-forest">
                                                    Rp {{ number_format($pricing['unit_amount'], 0, ',', '.') }}
                                                </p>
                                            </div>
                                        @else
                                            <p class="text-2xl font-black text-brand-forest">
                                                Rp {{ number_format($pricing['unit_amount'], 0, ',', '.') }}
                                            </p>
                                        @endif

                                        <p class="mt-1 text-xs text-brand-secondary">
                                            Per tiket
                                        </p>
                                    @else
                                        <p class="text-sm font-semibold text-brand-secondary">
                                            Harga belum tersedia
                                        </p>
                                    @endif
                                </div>

                                <a href="{{ route('catalog.show', $ticket) }}"
                                   class="mt-6 inline-flex min-h-12 items-center justify-center rounded-full bg-brand-forest px-5 text-sm font-bold text-white transition hover:bg-brand-leaf">
                                    Lihat Detail & Pesan
                                    <span class="ml-2">→</span>
                                </a>
                            </div>
                        </article>

                    @empty
                        <div class="rounded-3xl border border-dashed border-brand-border bg-brand-cream p-10 text-center sm:col-span-2 xl:col-span-3">

                            <h3 class="text-xl font-extrabold text-brand-forest">
                                Belum Ada Tiket Tersedia
                            </h3>

                            <p class="mx-auto mt-2 max-w-md text-sm leading-7 text-brand-secondary">
                                Tiket kunjungan akan muncul di sini setelah pengelola menambahkannya dan mengaktifkan statusnya.
                            </p>
                        </div>
                    @endforelse

                </div>
            </div>
        </section>


        {{-- PAKET SEKOLAH --}}
        <section id="paket-sekolah" class="relative overflow-hidden bg-brand-forest px-5 py-20 text-white sm:px-8 lg:px-10 lg:py-28">

            <div class="absolute -right-32 top-0 size-96 rounded-full bg-brand-leaf/30 blur-3xl"></div>
            <div class="absolute -bottom-40 -left-20 size-96 rounded-full bg-brand-sunshine/10 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl">

                <div class="mb-12 grid gap-8 lg:grid-cols-2 lg:items-end">

                    <div>
                        <span class="text-xs font-extrabold uppercase tracking-[0.22em] text-brand-sunshine">
                            School Adventure
                        </span>

                        <h2 class="mt-4 text-3xl font-black leading-tight sm:text-4xl lg:text-5xl">
                            Pengalaman seru bersama rombongan sekolah.
                        </h2>
                    </div>

                    <p class="max-w-xl leading-8 text-brand-cream/80">
                        Rencanakan kunjungan sekolah dengan mengajukan data sekolah, penanggung jawab, tanggal kunjungan, dan jumlah peserta. Pengajuan akan ditinjau oleh admin sebelum pembayaran.
                    </p>
                </div>

                <div class="grid gap-7 sm:grid-cols-2 xl:grid-cols-3">

                    @forelse ($schoolPackages as $ticket)
                        @php($pricing = $ticketPricing[$ticket->id] ?? null)

                        <article class="flex flex-col overflow-hidden rounded-3xl border border-white/15 bg-white text-brand-charcoal shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            {{-- SCHOOL PACKAGE IMAGE --}}
                            <div class="group/image relative aspect-[16/10] overflow-hidden bg-brand-forest">

                                @if ($ticket->image)
                                    <img
                                        src="{{ asset('storage/' . $ticket->image) }}"
                                        alt="{{ $ticket->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover/image:scale-105"
                                    >
                                @else
                                    <div class="flex h-full w-full flex-col items-center justify-center text-brand-cream">
                                        <svg class="size-12 text-brand-sunshine" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                                            <circle cx="8.5" cy="8.5" r="1.5"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 21"/>
                                        </svg>

                                        <p class="mt-3 text-xs font-semibold">
                                            Gambar belum tersedia
                                        </p>
                                    </div>
                                @endif

                                <span class="absolute left-5 top-5 rounded-full bg-brand-sunshine px-4 py-2 text-[10px] font-extrabold uppercase tracking-wider text-brand-forest">
                                    Paket Sekolah
                                </span>
                            </div>

                            {{-- PACKAGE INFORMATION --}}
                            <div class="flex flex-1 flex-col p-6">

                                <h3 class="text-xl font-extrabold text-brand-forest">
                                    {{ $ticket->name }}
                                </h3>

                                @if ($ticket->description)
                                    <p class="mt-3 line-clamp-3 text-sm leading-7 text-brand-secondary">
                                        {{ $ticket->description }}
                                    </p>
                                @else
                                    <p class="mt-3 text-sm leading-7 text-brand-secondary">
                                        Paket kunjungan untuk rombongan sekolah.
                                    </p>
                                @endif

                                <div class="mt-4 rounded-xl bg-brand-cream p-4">
                                    <p class="text-xs leading-6 text-brand-secondary">
                                        Harga paket dihitung untuk satu pengajuan, tidak dikalikan jumlah peserta.
                                    </p>
                                </div>

                                {{-- PRICE --}}
                                <div class="mt-6 border-t border-brand-border pt-5">

                                    @if ($pricing)
                                        @if ($pricing['is_discounted'])
                                            <p class="text-xs font-medium text-brand-secondary line-through">
                                                Rp {{ number_format($pricing['normal_unit_amount'], 0, ',', '.') }}
                                            </p>

                                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                                <span class="rounded-md bg-brand-sunshine px-2 py-1 text-[10px] font-black uppercase text-brand-forest">
                                                    Promo
                                                </span>

                                                <p class="text-2xl font-black text-brand-forest">
                                                    Rp {{ number_format($pricing['unit_amount'], 0, ',', '.') }}
                                                </p>
                                            </div>
                                        @else
                                            <p class="text-2xl font-black text-brand-forest">
                                                Rp {{ number_format($pricing['unit_amount'], 0, ',', '.') }}
                                            </p>
                                        @endif

                                        <p class="mt-1 text-xs text-brand-secondary">
                                            Per pengajuan
                                        </p>
                                    @else
                                        <p class="text-sm font-semibold text-brand-secondary">
                                            Harga belum tersedia
                                        </p>
                                    @endif
                                </div>

                                <a href="{{ route('catalog.show', $ticket) }}"
                                   class="mt-6 inline-flex min-h-12 items-center justify-center rounded-full bg-brand-sunshine px-5 text-sm font-extrabold text-brand-forest transition hover:bg-brand-leaf hover:text-white">
                                    Lihat Detail & Ajukan
                                    <span class="ml-2">→</span>
                                </a>
                            </div>
                        </article>

                    @empty
                        <div class="rounded-3xl border border-dashed border-white/30 bg-white/5 p-10 text-center sm:col-span-2 xl:col-span-3">

                            <h3 class="text-xl font-extrabold text-white">
                                Belum Ada Paket Sekolah
                            </h3>

                            <p class="mx-auto mt-2 max-w-md text-sm leading-7 text-brand-cream/70">
                                Paket sekolah akan muncul setelah pengelola menambahkannya dan mengaktifkan statusnya.
                            </p>
                        </div>
                    @endforelse

                </div>

                {{-- SCHOOL CTA --}}
                <div class="mt-12 rounded-3xl border border-white/15 bg-white/10 p-6 sm:p-8">

                    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">

                        <div>
                            <h3 class="text-xl font-extrabold text-white">
                                Punya rencana kunjungan sekolah?
                            </h3>

                            <p class="mt-2 text-sm leading-7 text-brand-cream/75">
                                Lihat paket yang tersedia dan kirim pengajuan melalui katalog.
                            </p>
                        </div>

                        <a href="#paket-sekolah"
                           class="inline-flex min-h-12 shrink-0 items-center justify-center rounded-full bg-brand-sunshine px-6 text-sm font-extrabold text-brand-forest transition hover:bg-white">
                            Lihat Paket Sekolah
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>


    {{-- FOOTER --}}
    <footer class="bg-[#102D22] text-brand-cream">

        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8 lg:px-10">

            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3">

                {{-- BRAND --}}
                <div>
                    <div class="flex items-center gap-3">

                        <span class="grid size-11 place-items-center overflow-hidden rounded-xl bg-white">
                            <img
                                src="{{ asset('storage/logo.webp') }}"
                                alt="Logo The Nice Park"
                                class="h-10 w-10 object-contain"
                            >
                        </span>

                        <div>
                            <p class="text-sm font-black tracking-wider">
                                THE NICE PARK
                            </p>

                            <p class="mt-1 text-[10px] font-bold tracking-[0.3em] text-brand-sunshine">
                                RUMPIN
                            </p>
                        </div>
                    </div>

                    <p class="mt-5 max-w-sm text-sm leading-7 text-brand-cream/65">
                        Temukan pilihan tiket kunjungan dan paket sekolah untuk merencanakan pengalaman bersama di The Nice Park Rumpin.
                    </p>
                </div>

                {{-- NAVIGATION --}}
                <div>
                    <h3 class="font-extrabold text-white">
                        Jelajahi
                    </h3>

                    <div class="mt-5 flex flex-col gap-3 text-sm text-brand-cream/70">

                        <a href="#utama" class="transition hover:text-brand-sunshine">
                            Beranda
                        </a>

                        <a href="#tentang" class="transition hover:text-brand-sunshine">
                            Tentang Kami
                        </a>

                        <a href="#tiket" class="transition hover:text-brand-sunshine">
                            Tiket Kunjungan
                        </a>

                        <a href="#paket-sekolah" class="transition hover:text-brand-sunshine">
                            Paket Sekolah
                        </a>
                    </div>
                </div>

                {{-- INFORMATION --}}
                <div>
                    <h3 class="font-extrabold text-white">
                        Informasi
                    </h3>

                    <p class="mt-5 text-sm leading-7 text-brand-cream/70">
                        Harga tiket dan paket mengikuti informasi yang dikelola melalui sistem katalog.
                    </p>

                    <a href="#tiket"
                       class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-brand-sunshine transition hover:text-white">
                        Lihat katalog
                        <span>→</span>
                    </a>
                </div>
            </div>

            {{-- COPYRIGHT --}}
            <div class="mt-12 flex flex-col gap-3 border-t border-white/15 pt-7 text-xs text-brand-cream/50 sm:flex-row sm:items-center sm:justify-between">

                <p>
                    © {{ now()->year }} The Nice Park Rumpin. All rights reserved.
                </p>

                <p>
                    Explore • Enjoy • Remember
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
