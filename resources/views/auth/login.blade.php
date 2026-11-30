
<x-guest-layout title="Masuk | The Nice Park Rumpin">
    <div class="mb-8">
        <p class="mb-3 text-xs font-semibold uppercase tracking-[0.2em] text-brand-leaf">
            Welcome Back
        </p>

        <h1 class="text-3xl font-bold tracking-tight text-brand-forest">
            Masuk ke akun
        </h1>

        <p class="mt-2 text-sm leading-relaxed text-brand-muted">
            Masuk untuk melanjutkan pemesanan tiket dan melihat aktivitas kunjungan Anda.
        </p>
    </div>

    <x-auth-session-status
        class="mb-5"
        :status="session('status')"
    />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <x-input-label
                for="email"
                value="Alamat Email"
                class="mb-2 font-medium text-brand-charcoal"
            />

            <x-text-input
                id="email"
                class="block w-full rounded-lg border-brand-border px-4 py-3 focus:border-brand-leaf focus:ring-brand-leaf"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@email.com"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div>
            <x-input-label
                for="password"
                value="Kata Sandi"
                class="mb-2 font-medium text-brand-charcoal"
            />

            <x-text-input
                id="password"
                class="block w-full rounded-lg border-brand-border px-4 py-3 focus:border-brand-leaf focus:ring-brand-leaf"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Remember me --}}
        <div class="flex items-center justify-between gap-3">
            <label for="remember_me" class="flex items-center gap-2">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-brand-border text-brand-forest shadow-sm focus:ring-brand-leaf"
                >

                <span class="text-sm text-brand-muted">
                    Ingat saya
                </span>
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-sm font-medium text-brand-leaf hover:text-brand-forest"
                >
                    Lupa password?
                </a>
            @endif
        </div>

        {{-- Submit --}}
        <button
            type="submit"
            class="flex min-h-[52px] w-full items-center justify-center rounded-lg bg-brand-forest px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-brand-leaf focus:outline-none focus:ring-2 focus:ring-brand-leaf focus:ring-offset-2"
        >
            Masuk ke Akun
        </button>
    </form>

    {{-- Register --}}
    <div class="mt-8 border-t border-brand-border pt-6 text-center">
        <p class="text-sm text-brand-muted">
            Belum memiliki akun?

            <a
                href="{{ route('register') }}"
                class="font-semibold text-brand-forest hover:text-brand-leaf"
            >
                Daftar sekarang
            </a>
        </p>

        <a
            href="{{ url('/') }}"
            class="mt-5 inline-flex text-sm font-medium text-brand-muted transition-colors hover:text-brand-forest"
        >
            ← Kembali ke halaman utama
        </a>
    </div>
</x-guest-layout>
