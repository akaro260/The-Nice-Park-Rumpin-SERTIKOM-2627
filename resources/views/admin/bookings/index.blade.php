<x-admin-layout title="Jadwal Pemesanan">
    <div class="mx-auto max-w-7xl">
        <p class="mb-6 max-w-2xl text-sm leading-6 text-brand-secondary">
            Periksa pesanan berdasarkan tanggal kunjungan untuk hari ini, besok, atau pekan kalender berikutnya.
        </p>

        <nav class="mb-6 flex flex-wrap gap-3" aria-label="Filter tanggal kunjungan">
            @foreach ([
                'today' => 'Hari ini',
                'tomorrow' => 'Besok',
                'next_week' => 'Minggu depan',
            ] as $filter => $label)
                <a
                    href="{{ route('admin.bookings.index', ['period' => $filter]) }}"
                    @if ($period === $filter) aria-current="page" @endif
                    class="inline-flex min-h-11 items-center rounded-sm border px-4 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-brand-forest focus:ring-offset-2 {{ $period === $filter ? 'border-brand-forest bg-brand-forest text-white active:bg-brand-leaf' : 'border-brand-border bg-white text-brand-forest hover:bg-brand-cream active:bg-brand-cream/70' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('admin.bookings.index') }}" class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="w-full sm:max-w-xs">
                <label for="booking-date" class="block text-sm font-semibold text-brand-charcoal">
                    Pilih tanggal kunjungan
                </label>
                <input
                    id="booking-date"
                    name="date"
                    type="date"
                    value="{{ $selectedDate }}"
                    required
                    class="mt-2 min-h-12 w-full rounded-sm border-brand-secondary bg-white px-3 text-brand-charcoal focus:border-brand-forest focus:ring-2 focus:ring-brand-forest/20"
                >
            </div>
            <button
                type="submit"
                class="inline-flex min-h-12 items-center justify-center rounded-sm border border-brand-forest bg-brand-sunshine px-5 text-sm font-semibold text-brand-forest hover:bg-brand-sunshine/90 active:bg-brand-sunshine/75 focus:outline-none focus:ring-2 focus:ring-brand-forest focus:ring-offset-2"
            >
                Tampilkan pesanan
            </button>
        </form>

        <section class="border border-brand-border bg-brand-surface p-5 sm:p-6" aria-labelledby="schedule-heading">
            <div class="mb-5">
                <h2 id="schedule-heading" class="text-lg font-semibold text-brand-forest">
                    {{ $startDate->format('d/m/Y') }}
                    @if (! $startDate->isSameDay($endDate))
                        sampai {{ $endDate->format('d/m/Y') }}
                    @endif
                </h2>
                <p class="mt-1 text-sm text-brand-secondary">
                    {{ number_format($registrations->total(), 0, ',', '.') }} pesanan
                </p>
            </div>

            @if ($registrations->isEmpty())
                <div class="border border-dashed border-brand-border bg-white px-5 py-10 text-center">
                    <h3 class="text-base font-semibold text-brand-forest">
                        {{ $period === 'date' ? 'Belum ada pesanan pada tanggal ini.' : 'Belum ada pesanan untuk periode ini.' }}
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-brand-secondary">
                        {{ $period === 'date' ? 'Pilih tanggal lain untuk melihat jadwal kunjungan.' : 'Pesanan baru akan muncul setelah pelanggan memilih tanggal kunjungan pada periode ini.' }}
                    </p>
                </div>
            @else
                <p class="mb-3 text-xs text-brand-secondary">Geser tabel ke samping untuk melihat kolom lainnya.</p>
                <div class="overflow-x-auto" role="region" aria-label="Daftar pesanan" tabindex="0">
                    <table class="w-full min-w-[900px] border-collapse text-left text-sm">
                        <caption class="sr-only">Daftar pesanan berdasarkan tanggal kunjungan</caption>
                        <thead>
                            <tr class="border-b border-brand-border text-xs uppercase tracking-wide text-brand-secondary">
                                <th scope="col" class="px-3 py-3 font-semibold">Pemesan</th>
                                <th scope="col" class="px-3 py-3 font-semibold">Produk</th>
                                <th scope="col" class="px-3 py-3 font-semibold">Jumlah</th>
                                <th scope="col" class="px-3 py-3 font-semibold">Tanggal kunjungan</th>
                                <th scope="col" class="px-3 py-3 font-semibold">Status pesanan</th>
                                <th scope="col" class="px-3 py-3 font-semibold">Status pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border">
                            @foreach ($registrations as $registration)
                                @php
                                    $payment = $registration->payments->first();
                                    $registrationStatus = [
                                        'pending_approval' => 'Menunggu persetujuan',
                                        'approved' => 'Disetujui',
                                        'awaiting_payment' => 'Menunggu pembayaran',
                                        'confirmed' => 'Terkonfirmasi',
                                        'rejected' => 'Ditolak',
                                        'expired' => 'Kedaluwarsa',
                                        'cancelled' => 'Dibatalkan',
                                    ][$registration->status] ?? ucfirst(str_replace('_', ' ', $registration->status));
                                    $paymentStatus = $payment
                                        ? ([
                                            'pending' => 'Menunggu',
                                            'settlement' => 'Lunas',
                                            'capture' => $payment->fraud_status === 'accept' ? 'Lunas' : 'Diproses',
                                            'expire' => 'Kedaluwarsa',
                                            'cancel' => 'Dibatalkan',
                                            'deny' => 'Ditolak',
                                            'refund' => 'Dikembalikan',
                                            'partial_refund' => 'Dikembalikan sebagian',
                                        ][$payment->transaction_status] ?? (
                                            $payment->transaction_status
                                                ? ucfirst(str_replace('_', ' ', $payment->transaction_status))
                                                : 'Belum ada status'
                                        ))
                                        : 'Belum ada pembayaran';
                                @endphp
                                <tr>
                                    <td class="px-3 py-4 align-top">
                                        <p class="font-semibold text-brand-charcoal">{{ $registration->school_name ?: $registration->user->name }}</p>
                                        <p class="mt-1 text-xs text-brand-secondary">{{ $registration->contact_person ?: $registration->user->email }}</p>
                                    </td>
                                    <td class="px-3 py-4 align-top">
                                        <p class="font-semibold text-brand-charcoal">{{ $registration->ticket->name }}</p>
                                        <p class="mt-1 text-xs text-brand-secondary">
                                            {{ $registration->ticket->type === 'school' ? 'Paket sekolah' : 'Tiket umum' }}
                                        </p>
                                    </td>
                                    <td class="px-3 py-4 align-top text-brand-charcoal">
                                        {{ number_format($registration->quantity, 0, ',', '.') }}
                                        {{ $registration->ticket->type === 'school' ? 'peserta' : 'tiket' }}
                                    </td>
                                    <td class="px-3 py-4 align-top font-medium text-brand-charcoal">
                                        {{ $registration->visit_date->format('d/m/Y') }}
                                    </td>
                                    <td class="px-3 py-4 align-top">
                                        <span class="inline-flex rounded-full bg-brand-cream px-3 py-1 text-xs font-semibold text-brand-forest">
                                            {{ $registrationStatus }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-4 align-top text-brand-charcoal">
                                        {{ $paymentStatus }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($registrations->hasPages())
                    <div class="mt-6">{{ $registrations->links() }}</div>
                @endif
            @endif
        </section>
    </div>
</x-admin-layout>
