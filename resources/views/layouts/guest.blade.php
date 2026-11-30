
@props(['title' => 'The Nice Park Rumpin'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-brand-cream font-sans text-brand-charcoal antialiased">

    <div class="min-h-screen p-4 sm:p-6 lg:p-10">
        <div class="mx-auto grid min-h-[calc(100vh-2rem)] max-w-7xl overflow-hidden rounded-2xl border border-brand-border bg-white shadow-sm sm:min-h-[calc(100vh-3rem)] lg:min-h-[calc(100vh-5rem)] lg:grid-cols-[0.9fr_1.1fr]">

            {{-- LEFT: BRAND PANEL --}}
            <aside class="relative hidden flex-col justify-between overflow-hidden bg-brand-forest p-10 text-white lg:flex xl:p-14">

                {{-- Decorative background --}}
                <div class="pointer-events-none absolute -right-28 -top-28 size-96 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -right-16 -top-16 size-72 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-40 -left-32 size-96 rounded-full border border-white/10"></div>

                {{-- Logo --}}
                <a href="{{ url('/') }}" class="relative z-10 flex w-fit items-center gap-3">
                    <img
                        src="{{ asset('storage/logo.webp') }}"
                        alt="The Nice Park Rumpin"
                        class="h-12 w-12 rounded-lg object-contain"
                    >

                    <div>
                        <span class="block text-sm font-extrabold tracking-[0.16em]">
                            THE NICE PARK
                        </span>
                        <span class="mt-1 block text-xs font-semibold tracking-[0.3em] text-brand-sunshine">
                            RUMPIN
                        </span>
                    </div>
                </a>

                {{-- Main message --}}
                <div class="relative z-10 my-16 max-w-lg">
                    <span class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/20 px-4 py-2 text-xs font-semibold tracking-wider text-brand-sunshine">
                        <span class="size-2 rounded-full bg-brand-sunshine"></span>
                        YOUR NATURE ESCAPE
                    </span>

                    <h1 class="text-4xl font-extrabold leading-[1.2] tracking-tight xl:text-5xl">
                        Temukan pengalaman
                        <span class="text-brand-sunshine">liburan</span>
                        yang berbeda.
                    </h1>

                    <p class="mt-6 max-w-md text-sm leading-7 text-white/75">
                        Nikmati waktu bersama keluarga, teman, dan orang-orang terdekat
                        melalui pengalaman rekreasi yang menyenangkan di The Nice Park Rumpin.
                    </p>

                    <div class="mt-10 flex flex-wrap gap-3 text-xs font-semibold tracking-wide">
                        <span class="border border-white/20 px-4 py-2">EXPLORE</span>
                        <span class="border border-white/20 px-4 py-2">ENJOY</span>
                        <span class="border border-white/20 px-4 py-2">REMEMBER</span>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="relative z-10 flex items-center justify-between border-t border-white/15 pt-6 text-xs text-white/55">
                    <span>© {{ date('Y') }} The Nice Park Rumpin</span>
                    <span>Enjoy Your Nature Escape</span>
                </div>
            </aside>

            {{-- RIGHT: FORM AREA --}}
            <main class="flex min-w-0 flex-col justify-center px-5 py-10 sm:px-10 lg:px-14 xl:px-20">

                {{-- Mobile branding --}}
                <div class="mb-12 lg:hidden">
                    <a href="{{ url('/') }}" class="flex w-fit items-center gap-3">
                        <img
                            src="{{ asset('storage/logo.webp') }}"
                            alt="The Nice Park Rumpin"
                            class="h-11 w-11 rounded-lg object-contain"
                        >

                        <div>
                            <span class="block text-sm font-extrabold tracking-[0.14em] text-brand-forest">
                                THE NICE PARK
                            </span>
                            <span class="mt-1 block text-xs font-semibold tracking-[0.28em] text-brand-leaf">
                                RUMPIN
                            </span>
                        </div>
                    </a>
                </div>

                {{-- Page content --}}
                <div class="mx-auto w-full max-w-md">
                    {{ $slot }}
                </div>

                {{-- Mobile footer --}}
                <div class="mt-12 text-center lg:hidden">
                    <p class="text-xs text-brand-muted">
                        © {{ date('Y') }} The Nice Park Rumpin
                    </p>
                </div>

            </main>
        </div>
    </div>

</body>
</html>
