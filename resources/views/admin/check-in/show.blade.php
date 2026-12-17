<x-admin-layout title="Check-in tiket">
    <div class="mx-auto max-w-3xl space-y-6">
        <section class="rounded-2xl border border-brand-border bg-white p-5 sm:p-8">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand-leaf">
                Validasi e-ticket
            </p>
            <h2 class="mt-2 text-2xl font-bold text-brand-forest">
                {{ $registration->ticket->name }}
            </h2>
            <p class="mt-2 text-sm text-brand-secondary">
                Periksa data pesanan sebelum mengonfirmasi kedatangan.
            </p>

            <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold text-brand-secondary">Kode pendaftaran</dt>
                    <dd class="mt-1 break-all font-semibold text-brand-charcoal">
                        {{ $registration->registration_code }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-brand-secondary">Pemesan</dt>
                    <dd class="mt-1 break-words font-semibold text-brand-charcoal">
                        {{ $registration->school_name ?: $registration->user->name }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-brand-secondary">
                        {{ $registration->ticket->type === 'school' ? 'Jumlah peserta' : 'Jumlah tiket' }}
                    </dt>
                    <dd class="mt-1 font-semibold text-brand-charcoal">
                        {{ number_format($registration->quantity, 0, ',', '.') }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-brand-secondary">Tanggal kunjungan</dt>
                    <dd class="mt-1 font-semibold text-brand-charcoal">
                        {{ $registration->visit_date?->format('d-m-Y') ?? 'Tidak tercatat' }}
                    </dd>
                </div>
            </dl>
        </section>

        @if (session('success'))
            <div class="rounded-xl border border-brand-leaf/30 bg-white p-4 text-sm font-semibold text-brand-forest" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('info'))
            <div class="rounded-xl border border-brand-sunshine bg-brand-cream p-4 text-sm font-semibold text-brand-forest" role="status">
                {{ session('info') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-800" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($registration->checked_in_at)
            <section class="rounded-2xl border border-brand-leaf/30 bg-brand-surface p-5 sm:p-8">
                <h3 class="text-lg font-bold text-brand-forest">Pesanan sudah check-in</h3>
                <p class="mt-2 text-sm leading-6 text-brand-charcoal">
                    Dicatat pada {{ $registration->checked_in_at->format('d-m-Y H:i') }}
                    @if ($registration->checkedInBy)
                        oleh {{ $registration->checkedInBy->name }}
                    @endif
                    .
                </p>
            </section>
        @elseif (
            $registration->status !== 'confirmed' ||
            ! $registration->issued_at ||
            ! $registration->e_ticket_code ||
            ! $hasVerifiedPayment
        )
            <section class="rounded-2xl border border-red-200 bg-red-50 p-5 sm:p-8" role="alert">
                <h3 class="font-bold text-red-800">E-ticket belum dapat digunakan</h3>
                <p class="mt-2 text-sm leading-6 text-red-800">
                    Pembayaran pesanan ini belum terverifikasi. Jangan konfirmasi check-in.
                </p>
            </section>
        @elseif (! $isVisitDateToday)
            <section class="rounded-2xl border border-brand-sunshine bg-brand-cream p-5 sm:p-8" role="status">
                <h3 class="font-bold text-brand-forest">Tanggal kunjungan belum sesuai</h3>
                <p class="mt-2 text-sm leading-6 text-brand-charcoal">
                    E-ticket hanya dapat digunakan pada tanggal kunjungan yang tercatat.
                </p>
            </section>
        @else
            <section class="rounded-2xl border border-brand-leaf/30 bg-brand-surface p-5 sm:p-8">
                <h3 class="text-lg font-bold text-brand-forest">Pembayaran terverifikasi</h3>
                <p class="mt-2 text-sm leading-6 text-brand-charcoal">
                    Satu QR mewakili seluruh pesanan. Konfirmasi setelah memastikan rombongan hadir.
                </p>

                <form
                    method="POST"
                    action="{{ route('admin.check-in.store', ['registration' => $registration->e_ticket_code]) }}"
                    class="mt-5"
                >
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-brand-forest px-5 text-sm font-bold text-white transition hover:bg-brand-leaf focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-forest focus-visible:ring-offset-2 active:bg-brand-forest sm:w-auto"
                    >
                        Konfirmasi check-in
                    </button>
                </form>
            </section>
        @endif
    </div>
</x-admin-layout>
