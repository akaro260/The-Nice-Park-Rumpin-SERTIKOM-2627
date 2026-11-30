
<nav
    x-data="{ open: false }"
    class="relative z-50 border-b border-white/10 bg-brand-forest text-brand-cream"
    aria-label="Navigasi akun"
>
    <div class="mx-auto flex min-h-[76px] max-w-7xl items-center justify-between px-5 sm:px-8 lg:px-12">

        {{-- Brand --}}
        <a
            href="{{ route('dashboard') }}"
            class="group flex shrink-0 items-center gap-3 rounded-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-sunshine focus-visible:ring-offset-4 focus-visible:ring-offset-brand-forest"
            aria-label="The Nice Park Rumpin - Beranda"
        >
            <span class="grid size-11 shrink-0 place-items-center overflow-hidden rounded-lg bg-white p-1">
                <img
                    src="{{ asset('storage/logo.webp') }}"
                    alt="Logo The Nice Park"
                    class="h-full w-full object-contain transition-transform duration-200 group-hover:scale-105"
                >
            </span>

            <span class="leading-none">
                <span class="block text-sm font-extrabold tracking-[0.12em] text-white sm:text-[15px]">
                    THE NICE PARK
                </span>
                <span class="mt-1.5 block text-[10px] font-bold tracking-[0.32em] text-brand-sunshine">
                    RUMPIN
                </span>
            </span>
        </a>

        {{-- Desktop navigation --}}
        <div class="hidden items-center gap-1 xl:flex">

            @if (auth()->user()->role === 'admin')

                <a
                    href="{{ route('admin.products.index') }}"
                    @class([
                        'relative px-4 py-3 text-sm font-semibold transition-colors',
                        'text-brand-sunshine' => request()->routeIs('admin.products.*'),
                        'text-brand-cream/75 hover:text-white' => !request()->routeIs('admin.products.*'),
                    ])
                    @if (request()->routeIs('admin.products.*')) aria-current="page" @endif
                >
                    Produk
                    @if (request()->routeIs('admin.products.*'))
                        <span class="absolute inset-x-4 bottom-0 h-0.5 bg-brand-sunshine"></span>
                    @endif
                </a>

                <a
                    href="{{ route('admin.finance.index') }}"
                    @class([
                        'relative px-4 py-3 text-sm font-semibold transition-colors',
                        'text-brand-sunshine' => request()->routeIs('admin.finance.*'),
                        'text-brand-cream/75 hover:text-white' => !request()->routeIs('admin.finance.*'),
                    ])
                    @if (request()->routeIs('admin.finance.*')) aria-current="page" @endif
                >
                    Keuangan
                    @if (request()->routeIs('admin.finance.*'))
                        <span class="absolute inset-x-4 bottom-0 h-0.5 bg-brand-sunshine"></span>
                    @endif
                </a>

                <a
                    href="{{ route('admin.inventory.index') }}"
                    @class([
                        'relative px-4 py-3 text-sm font-semibold transition-colors',
                        'text-brand-sunshine' => request()->routeIs('admin.inventory.*'),
                        'text-brand-cream/75 hover:text-white' => !request()->routeIs('admin.inventory.*'),
                    ])
                    @if (request()->routeIs('admin.inventory.*')) aria-current="page" @endif
                >
                    Inventaris
                    @if (request()->routeIs('admin.inventory.*'))
                        <span class="absolute inset-x-4 bottom-0 h-0.5 bg-brand-sunshine"></span>
                    @endif
                </a>

                <a
                    href="{{ route('admin.promo-codes.index') }}"
                    @class([
                        'relative px-4 py-3 text-sm font-semibold transition-colors',
                        'text-brand-sunshine' => request()->routeIs('admin.promo-codes.*'),
                        'text-brand-cream/75 hover:text-white' => !request()->routeIs('admin.promo-codes.*'),
                    ])
                    @if (request()->routeIs('admin.promo-codes.*')) aria-current="page" @endif
                >
                    Kode redeem
                    @if (request()->routeIs('admin.promo-codes.*'))
                        <span class="absolute inset-x-4 bottom-0 h-0.5 bg-brand-sunshine"></span>
                    @endif
                </a>

                <a
                    href="{{ route('admin.applications.index') }}"
                    @class([
                        'relative px-4 py-3 text-sm font-semibold transition-colors',
                        'text-brand-sunshine' => request()->routeIs('admin.applications.*'),
                        'text-brand-cream/75 hover:text-white' => !request()->routeIs('admin.applications.*'),
                    ])
                    @if (request()->routeIs('admin.applications.*')) aria-current="page" @endif
                >
                    Pengajuan sekolah
                    @if (request()->routeIs('admin.applications.*'))
                        <span class="absolute inset-x-4 bottom-0 h-0.5 bg-brand-sunshine"></span>
                    @endif
                </a>

            @else

                <a
                    href="{{ route('dashboard') }}"
                    @class([
                        'relative px-4 py-3 text-sm font-semibold transition-colors',
                        'text-brand-sunshine' => request()->routeIs('dashboard'),
                        'text-brand-cream/75 hover:text-white' => !request()->routeIs('dashboard'),
                    ])
                    @if (request()->routeIs('dashboard')) aria-current="page" @endif
                >
                    Pesanan saya
                    @if (request()->routeIs('dashboard'))
                        <span class="absolute inset-x-4 bottom-0 h-0.5 bg-brand-sunshine"></span>
                    @endif
                </a>

            @endif

            <a
                href="{{ route('profile.edit') }}"
                @class([
                    'relative px-4 py-3 text-sm font-semibold transition-colors',
                    'text-brand-sunshine' => request()->routeIs('profile.*'),
                    'text-brand-cream/75 hover:text-white' => !request()->routeIs('profile.*'),
                ])
                @if (request()->routeIs('profile.*')) aria-current="page" @endif
            >
                Profil
                @if (request()->routeIs('profile.*'))
                    <span class="absolute inset-x-4 bottom-0 h-0.5 bg-brand-sunshine"></span>
                @endif
            </a>

            {{-- Separator --}}
            <span class="mx-4 h-7 w-px bg-white/20" aria-hidden="true"></span>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="inline-flex min-h-10 items-center justify-center rounded-md border border-brand-sunshine/60 px-5 text-sm font-bold text-brand-sunshine transition-colors hover:bg-brand-sunshine hover:text-brand-forest focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-sunshine focus-visible:ring-offset-2 focus-visible:ring-offset-brand-forest"
                >
                    Keluar
                </button>
            </form>
        </div>

        {{-- Mobile menu button --}}
        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="account-mobile-menu"
            :aria-label="open ? 'Tutup menu akun' : 'Buka menu akun'"
            class="grid size-11 place-items-center rounded-md border border-white/25 text-white transition-colors hover:border-brand-sunshine hover:text-brand-sunshine focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-sunshine xl:hidden"
        >
            <svg
                x-show="!open"
                x-cloak
                class="size-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                aria-hidden="true"
            >
                <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/>
            </svg>

            <svg
                x-show="open"
                x-cloak
                class="size-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                aria-hidden="true"
            >
                <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round"/>
            </svg>
        </button>
    </div>

    {{-- Mobile navigation --}}
    <div
        id="account-mobile-menu"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="border-t border-white/10 bg-brand-forest px-5 py-4 xl:hidden"
    >
        <div class="mx-auto flex max-w-7xl flex-col gap-1">

            <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-brand-sunshine/80">
                Menu akun
            </p>

            @if (auth()->user()->role === 'admin')

                <a
                    href="{{ route('admin.products.index') }}"
                    @click="open = false"
                    @class([
                        'flex min-h-12 items-center rounded-md border-l-2 px-3 text-sm transition-colors',
                        'border-brand-sunshine bg-white/10 font-semibold text-brand-sunshine' => request()->routeIs('admin.products.*'),
                        'border-transparent text-brand-cream/80 hover:bg-white/5 hover:text-white' => !request()->routeIs('admin.products.*'),
                    ])
                >
                    Produk
                </a>

                <a
                    href="{{ route('admin.finance.index') }}"
                    @click="open = false"
                    @class([
                        'flex min-h-12 items-center rounded-md border-l-2 px-3 text-sm transition-colors',
                        'border-brand-sunshine bg-white/10 font-semibold text-brand-sunshine' => request()->routeIs('admin.finance.*'),
                        'border-transparent text-brand-cream/80 hover:bg-white/5 hover:text-white' => !request()->routeIs('admin.finance.*'),
                    ])
                >
                    Keuangan
                </a>

                <a
                    href="{{ route('admin.inventory.index') }}"
                    @click="open = false"
                    @class([
                        'flex min-h-12 items-center rounded-md border-l-2 px-3 text-sm transition-colors',
                        'border-brand-sunshine bg-white/10 font-semibold text-brand-sunshine' => request()->routeIs('admin.inventory.*'),
                        'border-transparent text-brand-cream/80 hover:bg-white/5 hover:text-white' => !request()->routeIs('admin.inventory.*'),
                    ])
                >
                    Inventaris
                </a>

                <a
                    href="{{ route('admin.promo-codes.index') }}"
                    @click="open = false"
                    @class([
                        'flex min-h-12 items-center rounded-md border-l-2 px-3 text-sm transition-colors',
                        'border-brand-sunshine bg-white/10 font-semibold text-brand-sunshine' => request()->routeIs('admin.promo-codes.*'),
                        'border-transparent text-brand-cream/80 hover:bg-white/5 hover:text-white' => !request()->routeIs('admin.promo-codes.*'),
                    ])
                >
                    Kode redeem
                </a>

                <a
                    href="{{ route('admin.applications.index') }}"
                    @click="open = false"
                    @class([
                        'flex min-h-12 items-center rounded-md border-l-2 px-3 text-sm transition-colors',
                        'border-brand-sunshine bg-white/10 font-semibold text-brand-sunshine' => request()->routeIs('admin.applications.*'),
                        'border-transparent text-brand-cream/80 hover:bg-white/5 hover:text-white' => !request()->routeIs('admin.applications.*'),
                    ])
                >
                    Pengajuan sekolah
                </a>

            @else

                <a
                    href="{{ route('dashboard') }}"
                    @click="open = false"
                    @class([
                        'flex min-h-12 items-center rounded-md border-l-2 px-3 text-sm transition-colors',
                        'border-brand-sunshine bg-white/10 font-semibold text-brand-sunshine' => request()->routeIs('dashboard'),
                        'border-transparent text-brand-cream/80 hover:bg-white/5 hover:text-white' => !request()->routeIs('dashboard'),
                    ])
                >
                    Pesanan saya
                </a>

            @endif

            <a
                href="{{ route('profile.edit') }}"
                @click="open = false"
                @class([
                    'flex min-h-12 items-center rounded-md border-l-2 px-3 text-sm transition-colors',
                    'border-brand-sunshine bg-white/10 font-semibold text-brand-sunshine' => request()->routeIs('profile.*'),
                    'border-transparent text-brand-cream/80 hover:bg-white/5 hover:text-white' => !request()->routeIs('profile.*'),
                ])
            >
                Profil
            </a>

            <div class="my-3 border-t border-white/10"></div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="flex min-h-12 w-full items-center rounded-md px-3 text-left text-sm font-bold text-brand-sunshine transition-colors hover:bg-white/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-sunshine"
                >
                    Keluar dari akun
                </button>
            </form>
        </div>
    </div>
</nav>
