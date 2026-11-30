
<x-guest-layout title="Daftar | The Nice Park Rumpin">

    {{-- Heading --}}
    <div class="mb-8">
        <p class="mb-3 text-xs font-semibold uppercase tracking-[0.18em] text-brand-leaf">
            Create Account
        </p>

        <h1 class="text-3xl font-bold tracking-tight text-brand-forest">
            Buat akun baru
        </h1>

        <p class="mt-2 text-sm leading-6 text-brand-secondary">
            Daftar untuk menyimpan rencana kunjungan dan mengelola pemesanan tiket Anda.
        </p>
    </div>

    {{-- Register Form --}}
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        {{-- Name --}}
        <div>
            <x-input-label
                for="name"
                value="Nama lengkap"
                class="mb-2 font-medium text-brand-charcoal"
            />

            <x-text-input
                id="name"
                name="name"
                type="text"
                :value="old('name')"
                class="block w-full rounded-lg border-brand-border px-4 py-3 focus:border-brand-leaf focus:ring-brand-leaf"
                placeholder="Masukkan nama lengkap"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error
                :messages="$errors->get('name')"
                class="mt-2"
            />
        </div>

        {{-- Email --}}
        <div>
            <x-input-label
                for="email"
                value="Alamat email"
                class="mb-2 font-medium text-brand-charcoal"
            />

            <x-text-input
                id="email"
                name="email"
                type="email"
                :value="old('email')"
                class="block w-full rounded-lg border-brand-border px-4 py-3 focus:border-brand-leaf focus:ring-brand-leaf"
                placeholder="nama@email.com"
                required
                autocomplete="username"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />
        </div>

        {{-- Password --}}
        <div>
            <x-input-label
                for="password"
                value="Kata sandi"
                class="mb-2 font-medium text-brand-charcoal"
            />

            <x-text-input
                id="password"
                name="password"
                type="password"
                class="block w-full rounded-lg border-brand-border px-4 py-3 focus:border-brand-leaf focus:ring-brand-leaf"
                placeholder="Buat kata sandi"
                required
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />
        </div>

        {{-- Confirm Password --}}
        <div>
            <x-input-label
                for="password_confirmation"
                value="Konfirmasi kata sandi"
                class="mb-2 font-medium text-brand-charcoal"
            />

            <x-text-input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                class="block w-full rounded-lg border-brand-border px-4 py-3 focus:border-brand-leaf focus:ring-brand-leaf"
                placeholder="Ulangi kata sandi"
                required
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        {{-- Submit --}}
        <div class="pt-2">
            <button
                type="submit"
                class="flex min-h-[52px] w-full items-center justify-center rounded-lg bg-brand-forest px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-brand-leaf focus:outline-none focus:ring-2 focus:ring-brand-leaf focus:ring-offset-2"
            >
                Buat Akun
            </button>
        </div>
    </form>

    {{-- Login Link --}}
    <div class="mt-8 border-t border-brand-border pt-6 text-center">
        <p class="text-sm text-brand-secondary">
            Sudah memiliki akun?
        </p>

        <a
            href="{{ route('login') }}"
            class="mt-3 inline-flex min-h-[44px] items-center justify-center px-5 text-sm font-semibold text-brand-forest transition-colors hover:text-brand-leaf"
        >
            Masuk ke akun
        </a>
    </div>

</x-guest-layout>
