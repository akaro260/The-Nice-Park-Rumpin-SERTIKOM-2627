@php
    $title = 'Dashboard';
@endphp

<x-app-layout :title="$title">
    <x-slot name="header">
        <div class="mx-auto max-w-7xl px-5 py-8 sm:px-8 lg:px-12">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-leaf">
                Area pelanggan
            </p>

            <div class="mt-3 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-brand-forest sm:text-4xl">
                        Pesanan Anda
                    </h1>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-brand-secondary">
                        Pantau pesanan, status pembayaran, pengajuan sekolah, dan e-ticket kunjungan Anda.
                    </p>
                </div>

                <a
                    href="{{ route('home') }}#tiket"
                    class="inline-flex min-h-11 w-fit items-center justify-center rounded-xl border border-brand-forest px-5 text-sm font-semibold text-brand-forest transition hover:bg-brand-cream focus:outline-none focus:ring-2 focus:ring-brand-forest focus:ring-offset-2"
                >
                    Lihat katalog
                </a>
            </div>
        </div>
    </x-slot>

    <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-10 lg:px-12 lg:py-12">

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="mb-5 flex gap-3 rounded-2xl border border-brand-leaf/20 bg-brand-surface p-4 text-sm text-brand-charcoal" role="status">
                <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-brand-leaf/10 text-brand-leaf">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/>
                    </svg>
                </span>
                <p class="leading-6">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 flex gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3Z"/>
                    </svg>
                </span>
                <p class="leading-6">{{ session('error') }}</p>
            </div>
        @endif

        @if (session('info'))
            <div class="mb-5 flex gap-3 rounded-2xl border border-brand-sunshine/60 bg-brand-cream p-4 text-sm text-brand-charcoal" role="status">
                <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-brand-sunshine/50 text-brand-forest">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </span>
                <p class="leading-6">{{ session('info') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-800" role="alert">
                <p class="font-bold">Tindakan belum dapat diselesaikan.</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Empty State --}}
        @if ($registrations->isEmpty())
            <section
                class="overflow-hidden rounded-3xl border border-brand-border bg-white shadow-sm"
                aria-labelledby="empty-orders"
            >
                <div class="bg-brand-cream/60 px-6 py-10 sm:px-10 sm:py-14">
                    <div class="flex size-14 items-center justify-center rounded-2xl bg-brand-sunshine/60 text-brand-forest">
                        <svg class="size-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 7H6"/>
                            <circle cx="10" cy="20" r="1"/>
                            <circle cx="18" cy="20" r="1"/>
                        </svg>
                    </div>

                    <p class="mt-6 text-xs font-bold uppercase tracking-[0.16em] text-brand-leaf">
                        Belum ada pesanan
                    </p>

                    <h2 id="empty-orders" class="mt-3 max-w-xl text-2xl font-bold leading-tight text-brand-forest sm:text-3xl">
                        Pesanan dan pengajuan Anda akan muncul di sini.
                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-brand-secondary">
                        Mulai rencanakan kunjungan Anda dengan memilih tiket umum atau mengajukan paket kunjungan sekolah.
                    </p>

                    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                        <a
                            href="{{ route('home') }}#tiket"
                            class="inline-flex min-h-12 items-center justify-center rounded-xl bg-brand-sunshine px-6 text-sm font-bold text-brand-forest shadow-sm transition hover:brightness-95 focus:outline-none focus:ring-2 focus:ring-brand-forest focus:ring-offset-2"
                        >
                            Jelajahi tiket
                        </a>

                        <a
                            href="{{ route('profile.edit') }}"
                            class="inline-flex min-h-12 items-center justify-center rounded-xl border border-brand-forest bg-white px-6 text-sm font-semibold text-brand-forest transition hover:bg-brand-cream focus:outline-none focus:ring-2 focus:ring-brand-forest focus:ring-offset-2"
                        >
                            Perbarui profil
                        </a>
                    </div>
                </div>
            </section>

        @else

            {{-- Order List --}}
            <section class="space-y-5" aria-label="Daftar pesanan kunjungan">

                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-lg font-bold text-brand-forest">
                            Riwayat pesanan
                        </h2>
                        <p class="mt-1 text-sm text-brand-secondary">
                            Informasi transaksi dan kunjungan Anda.
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center rounded-full border border-brand-border bg-white px-3 py-1.5 text-xs font-semibold text-brand-secondary">
                        {{ $registrations->total() }} pesanan
                    </span>
                </div>

                @foreach ($registrations as $registration)
                    @php
                        $payment = $registration->payments->first();
                        $displayTotal = $payment?->gross_amount ?? $registration->total_price;
                    @endphp

                    <article class="overflow-hidden rounded-2xl border border-brand-border bg-white shadow-sm transition hover:shadow-md">

                        {{-- Order Header --}}
                        <div class="flex flex-col justify-between gap-3 border-b border-brand-border bg-brand-cream/40 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center rounded-full bg-brand-forest px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white">
                                        {{ $registration->ticket?->type === 'school' ? 'Paket sekolah' : 'Tiket umum' }}
                                    </span>

                                    <span class="text-xs text-brand-secondary">
                                        {{ $registration->visit_date?->format('d/m/Y') ?? 'Tanggal belum ditentukan' }}
                                    </span>
                                </div>

                                <h3 class="mt-2 text-lg font-bold text-brand-forest sm:text-xl">
                                    {{ $registration->ticket?->name ?? 'Produk tidak tersedia' }}
                                </h3>
                            </div>

                            <div class="sm:text-right">
                                <p class="text-xs font-medium text-brand-secondary">Total transaksi</p>
                                <p class="mt-1 text-xl font-bold tabular-nums text-brand-forest">
                                    Rp {{ number_format((float) $displayTotal, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <div class="grid gap-6 p-5 sm:p-6 lg:grid-cols-[1fr_280px]">

                            {{-- Order Details --}}
                            <div class="min-w-0">

                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-brand-secondary">
                                        Informasi pesanan
                                    </p>

                                    <dl class="mt-4 grid gap-x-6 gap-y-5 sm:grid-cols-2">

                                        <div class="min-w-0">
                                            <dt class="text-xs font-medium text-brand-secondary">
                                                Kode pesanan
                                            </dt>
                                            <dd class="mt-1.5 break-all font-mono text-sm font-semibold text-brand-charcoal">
                                                {{ $registration->registration_code }}
                                            </dd>
                                        </div>

                                        <div>
                                            <dt class="text-xs font-medium text-brand-secondary">
                                                Tanggal kunjungan
                                            </dt>
                                            <dd class="mt-1.5 text-sm font-semibold text-brand-charcoal">
                                                {{ $registration->visit_date?->format('d/m/Y') ?? 'Belum ditentukan' }}
                                            </dd>
                                        </div>

                                        <div>
                                            <dt class="text-xs font-medium text-brand-secondary">
                                                {{ $registration->ticket?->type === 'school' ? 'Jumlah peserta' : 'Jumlah tiket' }}
                                            </dt>
                                            <dd class="mt-1.5 text-sm font-semibold text-brand-charcoal">
                                                {{ number_format($registration->quantity, 0, ',', '.') }}
                                            </dd>
                                        </div>

                                        @if ($registration->school_name)
                                            <div>
                                                <dt class="text-xs font-medium text-brand-secondary">
                                                    Sekolah
                                                </dt>
                                                <dd class="mt-1.5 text-sm font-semibold text-brand-charcoal">
                                                    {{ $registration->school_name }}
                                                </dd>
                                            </div>

                                            <div>
                                                <dt class="text-xs font-medium text-brand-secondary">
                                                    Penanggung jawab
                                                </dt>
                                                <dd class="mt-1.5 text-sm font-semibold text-brand-charcoal">
                                                    {{ $registration->contact_person }}
                                                </dd>
                                            </div>
                                        @endif

                                        <div>
                                            <dt class="text-xs font-medium text-brand-secondary">
                                                Status pesanan
                                            </dt>
                                            <dd class="mt-1.5">
                                                <span class="inline-flex rounded-full border border-brand-border bg-brand-cream px-3 py-1 text-xs font-semibold text-brand-forest">
                                                    {{ ucfirst(str_replace('_', ' ', $registration->status)) }}
                                                </span>
                                            </dd>
                                        </div>

                                        @if ($payment)
                                            <div>
                                                <dt class="text-xs font-medium text-brand-secondary">
                                                    Status pembayaran
                                                </dt>
                                                <dd class="mt-1.5">
                                                    <span class="inline-flex rounded-full border border-brand-border bg-brand-cream px-3 py-1 text-xs font-semibold text-brand-forest">
                                                        {{ ucfirst($payment->transaction_status) }}
                                                    </span>
                                                </dd>
                                            </div>
                                        @endif
                                    </dl>
                                </div>

                                {{-- Discount Details --}}
                                @if ($payment && $payment->discount_amount > 0)
                                    <div class="mt-6 rounded-xl border border-brand-border bg-brand-cream/40 p-4">
                                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-brand-forest">
                                            Rincian diskon
                                        </p>

                                        <dl class="mt-3 grid gap-3 sm:grid-cols-2">
                                            <div>
                                                <dt class="text-xs text-brand-secondary">Harga normal</dt>
                                                <dd class="mt-1 text-sm font-semibold text-brand-charcoal">
                                                    Rp {{ number_format((float) $payment->subtotal_amount, 0, ',', '.') }}
                                                </dd>
                                            </div>

                                            <div>
                                                <dt class="text-xs text-brand-secondary">Diskon</dt>
                                                <dd class="mt-1 text-sm font-semibold text-brand-leaf">
                                                    {{ $payment->discount_type === 'percentage'
                                                        ? number_format((float) $payment->discount_value, 0, ',', '.') . '%'
                                                        : 'Rp ' . number_format((float) $payment->discount_value, 0, ',', '.') }}
                                                    <span class="block text-xs font-normal text-brand-secondary">
                                                        Hemat Rp {{ number_format((float) $payment->discount_amount, 0, ',', '.') }}
                                                    </span>
                                                </dd>
                                            </div>

                                            @if ($payment->promo_code)
                                                <div class="sm:col-span-2">
                                                    <dt class="text-xs text-brand-secondary">Kode redeem</dt>
                                                    <dd class="mt-1 inline-flex rounded-lg border border-brand-border bg-white px-3 py-1.5 font-mono text-sm font-bold tracking-wide text-brand-forest">
                                                        {{ $payment->promo_code }}
                                                    </dd>
                                                </div>
                                            @endif
                                        </dl>
                                    </div>
                                @endif

                                {{-- Rejection Reason --}}
                                @if ($registration->rejection_reason)
                                    <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4">
                                        <p class="text-xs font-bold uppercase tracking-wide text-red-800">
                                            Alasan penolakan
                                        </p>
                                        <p class="mt-2 text-sm leading-6 text-red-800">
                                            {{ $registration->rejection_reason }}
                                        </p>
                                    </div>
                                @endif

                                {{-- E-Ticket --}}
                                @if ($registration->e_ticket_code)
                                    <div class="mt-5 rounded-xl border border-brand-leaf/30 bg-brand-surface p-5" role="status">
                                        <div class="flex items-center gap-2">
                                            <svg class="size-5 text-brand-leaf" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/>
                                            </svg>
                                            <p class="text-sm font-bold text-brand-forest">
                                                E-ticket terverifikasi
                                            </p>
                                        </div>

                                        <p class="mt-3 text-xs text-brand-secondary">
                                            Kode e-ticket Anda
                                        </p>

                                        <p class="mt-1 break-all font-mono text-xl font-bold tracking-wide text-brand-forest">
                                            {{ $registration->e_ticket_code }}
                                        </p>

                                        <div class="mt-4 flex flex-col items-start gap-3 sm:flex-row sm:items-center">
                                            <x-ticket-qr-code
                                                :value="route('admin.check-in.show', ['registration' => $registration->e_ticket_code])"
                                                :alt="'QR e-ticket untuk pesanan ' . $registration->registration_code"
                                            />

                                            <p class="text-xs leading-5 text-brand-secondary">
                                                Tunjukkan QR atau kode ini kepada petugas pada tanggal kunjungan. Satu QR berlaku untuk seluruh pesanan.
                                            </p>
                                        </div>

                                        @if ($registration->checked_in_at)
                                            <p class="mt-3 text-sm font-semibold text-brand-leaf">
                                                Sudah check-in pada {{ $registration->checked_in_at->format('d-m-Y H:i') }}.
                                            </p>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            {{-- Order Actions --}}
                            <aside class="space-y-4 border-t border-brand-border pt-5 lg:border-l lg:border-t-0 lg:pl-6 lg:pt-0">

                                @if ($registration->status === 'approved' && $registration->ticket?->type === 'school')
                                    <div>
                                        <p class="text-sm font-bold text-brand-forest">
                                            Selesaikan pembayaran
                                        </p>
                                        <p class="mt-1 text-xs leading-5 text-brand-secondary">
                                            Pengajuan sekolah telah disetujui. Masukkan kode redeem jika tersedia.
                                        </p>
                                    </div>

                                    <form method="POST" action="{{ route('payments.checkout', $registration) }}" class="space-y-3"
                                        x-data="redeemCodePreview"
                                        data-preview-url="{{ route('promo-codes.preview.school', $registration) }}"
                                    >
                                        @csrf

                                        <div>
                                            <label for="redeem_code_{{ $registration->id }}" class="block text-xs font-semibold text-brand-charcoal">
                                                Kode redeem (opsional)
                                            </label>

                                            <input
                                                id="redeem_code_{{ $registration->id }}"
                                                name="redeem_code"
                                                x-model="redeemCode"
                                                type="text"
                                                value="{{ old('redeem_code') }}"
                                                maxlength="32"
                                                autocomplete="off"
                                                placeholder="Masukkan kode"
                                                x-on:input="reset"
                                                class="mt-2 min-h-12 w-full rounded-xl border-brand-border bg-white text-sm uppercase text-brand-charcoal placeholder:normal-case placeholder:text-brand-secondary/70 focus:border-brand-forest focus:ring-brand-forest"
                                            >

                                            <button
                                                type="button"
                                                x-on:click="preview"
                                                x-bind:disabled="loading"
                                                class="mt-3 inline-flex min-h-11 items-center justify-center rounded-xl border border-brand-forest px-4 text-sm font-semibold text-brand-forest transition hover:bg-brand-cream active:bg-brand-cream/70 focus:outline-none focus:ring-2 focus:ring-brand-forest focus:ring-offset-2 disabled:opacity-60"
                                            >
                                                <span x-text="loading ? 'Memeriksa kode...' : 'Periksa kode'">Periksa kode</span>
                                            </button>

                                            <p
                                                x-show="message"
                                                x-text="message"
                                                x-bind:role="state === 'error' ? 'alert' : 'status'"
                                                x-bind:aria-live="state === 'error' ? 'assertive' : 'polite'"
                                                class="mt-3 text-sm leading-6"
                                                x-bind:class="state === 'error' ? 'text-red-700' : 'text-brand-forest'"
                                            ></p>

                                            <p class="mt-2 text-xs leading-5 text-brand-secondary">
                                                Kode redeem menggantikan promo produk dan hanya dapat digunakan satu kali secara keseluruhan.
                                            </p>
                                        </div>

                                        <button
                                            type="submit"
                                            class="inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-brand-sunshine px-4 text-sm font-bold text-brand-forest transition hover:brightness-95 focus:outline-none focus:ring-2 focus:ring-brand-forest focus:ring-offset-2"
                                        >
                                            Bayar melalui Midtrans
                                        </button>
                                    </form>

                                @elseif ($registration->status === 'awaiting_payment' && $payment?->snap_url)
                                    <div>
                                        <p class="text-sm font-bold text-brand-forest">
                                            Pembayaran belum selesai
                                        </p>
                                        <p class="mt-1 text-xs leading-5 text-brand-secondary">
                                            Lanjutkan pembayaran atau periksa status transaksi terbaru Anda.
                                        </p>
                                    </div>

                                    <a
                                        href="{{ $payment->snap_url }}"
                                        class="inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-brand-sunshine px-4 text-sm font-bold text-brand-forest transition hover:brightness-95 focus:outline-none focus:ring-2 focus:ring-brand-forest focus:ring-offset-2"
                                    >
                                        Lanjutkan pembayaran
                                    </a>

                                    <form method="POST" action="{{ route('payments.status', $registration) }}">
                                        @csrf

                                        <button
                                            type="submit"
                                            class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-brand-forest bg-white px-4 text-sm font-semibold text-brand-forest transition hover:bg-brand-cream focus:outline-none focus:ring-2 focus:ring-brand-forest focus:ring-offset-2"
                                        >
                                            Periksa status pembayaran
                                        </button>
                                    </form>
                                @else
                                    <div class="rounded-xl bg-brand-cream/50 p-4">
                                        <p class="text-xs font-semibold text-brand-forest">
                                            Informasi pesanan
                                        </p>
                                        <p class="mt-1 text-xs leading-5 text-brand-secondary">
                                            Status pesanan dan pembayaran dapat dilihat pada informasi di samping.
                                        </p>
                                    </div>
                                @endif
                            </aside>
                        </div>
                    </article>
                @endforeach
            </section>

            {{-- Pagination --}}
            @if ($registrations->hasPages())
                <div class="mt-8 rounded-2xl border border-brand-border bg-white p-4">
                    {{ $registrations->links() }}
                </div>
            @endif

        @endif
    </main>
</x-app-layout>
