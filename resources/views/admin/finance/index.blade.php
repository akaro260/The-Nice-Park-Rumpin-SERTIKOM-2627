
<x-admin-layout title="Keuangan">
    <x-slot name="header">
        <div class="mx-auto max-w-7xl px-5 py-8 sm:px-8 lg:px-12 ">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-leaf">
                        Admin / Manajemen keuangan
                    </p>

                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-brand-forest sm:text-4xl">
                        Keuangan
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-brand-secondary">
                        Kelola pemasukan, pengeluaran, dan pantau kondisi keuangan The Nice Park Rumpin.
                    </p>
                </div>

                <div class="text-sm text-brand-secondary">
                    Periode:
                    <span class="font-semibold text-brand-forest">
                        {{ \Illuminate\Support\Carbon::parse($fromDate)->format('d M Y') }}
                        – {{ \Illuminate\Support\Carbon::parse($toDate)->format('d M Y') }}
                    </span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class=" max-w-7xl space-y-8 px-5 py-8 sm:px-8 sm:py-10 lg:px-12">

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="flex gap-3 border border-brand-leaf/20 bg-white p-4" role="status">
                <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-brand-leaf/10 text-brand-leaf">
                    ✓
                </span>
                <p class="text-sm leading-6 text-brand-charcoal">
                    {{ session('success') }}
                </p>
            </div>
        @endif

        @if (session('error'))
            <div class="border border-red-200 bg-white p-4" role="alert">
                <p class="text-sm font-medium text-red-700">
                    {{ session('error') }}
                </p>
            </div>
        @endif

        @if ($errors->any())
            <div class="border border-red-200 bg-white p-5" role="alert">
                <p class="font-semibold text-red-700">
                    Ada data yang belum valid.
                </p>

                <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FILTER PERIODE --}}
        <section class="border border-brand-border bg-white rounded-2xl">
            <div class="flex flex-col gap-2 border-b border-brand-border px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-brand-forest">
                    Filter laporan
                </h2>
                <p class="text-sm text-brand-secondary">
                    Tentukan periode untuk melihat atau mengunduh laporan keuangan.
                </p>
            </div>

            <form method="GET" action="{{ route('admin.finance.index') }}"
                  class="grid gap-4 p-5 sm:grid-cols-2 sm:items-end sm:px-6 lg:grid-cols-[1fr_1fr_auto_auto]">

                <div>
                    <label for="from" class="block text-sm font-semibold text-brand-charcoal">
                        Dari tanggal
                    </label>

                    <input
                        id="from"
                        name="from"
                        type="date"
                        value="{{ $fromDate }}"
                        class="mt-2 min-h-11 w-full rounded-sm border-brand-border text-sm text-brand-charcoal focus:border-brand-forest focus:ring-brand-forest rounded-xl"
                    >
                </div>

                <div>
                    <label for="to" class="block text-sm font-semibold text-brand-charcoal">
                        Sampai tanggal
                    </label>

                    <input
                        id="to"
                        name="to"
                        type="date"
                        value="{{ $toDate }}"
                        class="mt-2 min-h-11 w-full rounded-sm border-brand-border text-sm text-brand-charcoal focus:border-brand-forest focus:ring-brand-forest rounded-xl"
                    >
                </div>

                <button
                    type="submit"
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-sm bg-brand-forest px-5 text-sm font-semibold text-white transition hover:bg-brand-leaf focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-forest focus-visible:ring-offset-2"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 7h16M7 12h10m-7 5h4" stroke-linecap="round"/>
                    </svg>
                    Terapkan
                </button>

                <button
                    type="submit"
                    formaction="{{ route('admin.finance.export') }}"
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-sm border border-brand-forest bg-brand-cream px-5 text-sm font-semibold text-brand-forest transition hover:bg-brand-sunshine focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-forest focus-visible:ring-offset-2"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v3h16v-3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Export Excel
                </button>
            </form>

            <div class="border-t border-brand-border bg-brand-cream/50 px-5 py-3 sm:px-6">
                <p class="text-xs leading-5 text-brand-secondary">
                    Export mencakup seluruh transaksi pada periode terpilih, bukan hanya data yang sedang tampil di halaman.
                </p>
            </div>
        </section>

        {{-- RINGKASAN KEUANGAN --}}
        <section aria-label="Ringkasan keuangan ">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-brand-forest">
                        Ringkasan keuangan
                    </h2>
                    <p class="mt-1 text-sm text-brand-secondary">
                        Ikhtisar transaksi pada periode terpilih.
                    </p>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">

                {{-- SALDO BERSIH --}}
                <article class="relative overflow-hidden border border-brand-forest bg-brand-forest p-6 text-white rounded-2xl">
                    <div class="absolute -right-8 -top-8 size-36 rounded-full border-[20px] border-white/5"></div>

                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-brand-cream/80">
                                Selisih pemasukan dan pengeluaran
                            </p>

                            <span class="flex size-10 items-center justify-center border border-white/20 bg-white/10 text-brand-sunshine">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M3 7h18M5 7V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v2M5 7v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7M9 13h6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>

                        <p class="mt-6 break-words text-3xl font-bold tracking-tight text-brand-sunshine">
                            Rp {{ number_format($netTotal, 0, ',', '.') }}
                        </p>

                        <p class="mt-3 text-xs text-brand-cream/70">
                            Pemasukan dikurangi pengeluaran
                        </p>
                    </div>
                </article>

                {{-- PEMASUKAN --}}
                <article class="border border-brand-border bg-white p-6 rounded-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-brand-secondary">
                                Total pemasukan
                            </p>
                            <p class="mt-2 text-2xl font-bold tracking-tight text-brand-forest">
                                Rp {{ number_format($income, 0, ',', '.') }}
                            </p>
                        </div>

                        <span class="flex size-11 items-center justify-center bg-brand-leaf/10 text-brand-leaf">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 19V5m0 0-6 6m6-6 6 6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>

                    <div class="mt-6 space-y-3 border-t border-brand-border pt-4">
                        <div class="flex justify-between gap-3 text-sm">
                            <span class="text-brand-secondary">Midtrans</span>
                            <span class="font-semibold text-brand-charcoal">
                                Rp {{ number_format($midtransIncome, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex justify-between gap-3 text-sm">
                            <span class="text-brand-secondary">Manual</span>
                            <span class="font-semibold text-brand-charcoal">
                                Rp {{ number_format($manualIncome, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </article>

                {{-- PENGELUARAN --}}
                <article class="border border-brand-border bg-white p-6 rounded-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-brand-secondary">
                                Total pengeluaran
                            </p>
                            <p class="mt-2 text-2xl font-bold tracking-tight text-brand-charcoal">
                                Rp {{ number_format($expenses, 0, ',', '.') }}
                            </p>
                        </div>

                        <span class="flex size-11 items-center justify-center bg-orange-100 text-brand-orange">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 5v14m0 0 6-6m-6 6-6-6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>

                    <div class="mt-6 border-t border-brand-border pt-4">
                        <p class="text-sm leading-6 text-brand-secondary">
                            Berdasarkan catatan pengeluaran manual yang tercatat pada periode ini.
                        </p>
                    </div>
                </article>

            </div>
        </section>

        {{-- FORM CATATAN DAN DAFTAR MANUAL --}}
        <section class="grid gap-8 xl:grid-cols-[minmax(18rem,0.8fr)_minmax(0,1.2fr)] xl:items-start ">

            {{-- FORM TAMBAH --}}
            <div class="border border-brand-border bg-white rounded-2xl">
                <div class="border-b border-brand-border px-5 py-5 sm:px-6">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand-leaf">
                        Pencatatan transaksi
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-brand-forest">
                        Tambah catatan
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-brand-secondary">
                        Catat pemasukan di luar Midtrans atau pengeluaran operasional.
                    </p>
                </div>

                <form method="POST" action="{{ route('admin.finance.entries.store') }}" class="space-y-5 p-5 sm:p-6">
                    @csrf

                    <div>
                        <label for="type" class="block text-sm font-semibold text-brand-charcoal">
                            Jenis catatan
                        </label>

                        <select
                            id="type"
                            name="type"
                            required
                            class="mt-2 min-h-11 w-full rounded-sm border-brand-border bg-white text-sm text-brand-charcoal focus:border-brand-forest focus:ring-brand-forest"
                        >
                            <option value="income" @selected(old('type') === 'income')>
                                Pemasukan manual
                            </option>
                            <option value="expense" @selected(old('type') === 'expense')>
                                Pengeluaran
                            </option>
                        </select>

                        @error('type')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-semibold text-brand-charcoal">
                            Kategori
                        </label>

                        <input
                            id="category"
                            name="category"
                            type="text"
                            value="{{ old('category') }}"
                            maxlength="100"
                            required
                            placeholder="Contoh: Operasional"
                            class="mt-2 min-h-11 w-full rounded-sm border-brand-border text-sm text-brand-charcoal placeholder:text-brand-secondary/70 focus:border-brand-forest focus:ring-brand-forest"
                        >

                        @error('category')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="amount" class="block text-sm font-semibold text-brand-charcoal">
                            Jumlah transaksi
                        </label>

                        <div class="mt-2 flex min-h-11 overflow-hidden rounded-sm border border-brand-border focus-within:border-brand-forest focus-within:ring-1 focus-within:ring-brand-forest">
                            <span class="flex items-center border-r border-brand-border bg-brand-cream px-3 text-sm font-semibold text-brand-forest">
                                Rp
                            </span>

                            <input
                                id="amount"
                                name="amount"
                                type="number"
                                value="{{ old('amount') }}"
                                min="1"
                                max="9999999999"
                                step="1"
                                inputmode="numeric"
                                required
                                class="w-full border-0 text-sm text-brand-charcoal focus:ring-0"
                                placeholder="0"
                            >
                        </div>

                        @error('amount')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="occurred_on" class="block text-sm font-semibold text-brand-charcoal">
                            Tanggal transaksi
                        </label>

                        <input
                            id="occurred_on"
                            name="occurred_on"
                            type="date"
                            value="{{ old('occurred_on', today()->toDateString()) }}"
                            required
                            class="mt-2 min-h-11 w-full rounded-sm border-brand-border text-sm text-brand-charcoal focus:border-brand-forest focus:ring-brand-forest"
                        >

                        @error('occurred_on')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-brand-charcoal">
                            Keterangan
                            <span class="font-normal text-brand-secondary">(opsional)</span>
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            maxlength="5000"
                            placeholder="Tambahkan keterangan transaksi..."
                            class="mt-2 w-full rounded-sm border-brand-border text-sm text-brand-charcoal placeholder:text-brand-secondary/70 focus:border-brand-forest focus:ring-brand-forest"
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-sm bg-brand-sunshine px-5 text-sm font-bold text-brand-forest transition hover:bg-brand-sunshine/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-forest focus-visible:ring-offset-2"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14m-7-7h14" stroke-linecap="round"/>
                        </svg>
                        Simpan catatan
                    </button>
                </form>
            </div>

            {{-- DAFTAR CATATAN MANUAL --}}
            <div>
                <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand-leaf">
                            Riwayat transaksi
                        </p>

                        <h2 class="mt-2 text-xl font-bold text-brand-forest">
                            Pemasukan & pengeluaran manual
                        </h2>

                        <p class="mt-2 text-sm text-brand-secondary">
                            Catatan pada periode yang dipilih.
                        </p>
                    </div>

                    <span class="text-sm font-medium text-brand-secondary">
                        {{ $entries->total() }} catatan
                    </span>
                </div>

                @if ($entries->isEmpty())
                    <div class="border border-dashed border-brand-border bg-white px-5 py-12 text-center">
                        <span class="mx-auto flex size-12 items-center justify-center bg-brand-cream text-brand-forest">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M8 3h8l4 4v14H4V3h4Zm0 0v5h8V3M8 13h8m-8 4h8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>

                        <h3 class="mt-4 font-semibold text-brand-forest">
                            Belum ada catatan transaksi
                        </h3>

                        <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-brand-secondary">
                            Catatan pemasukan manual dan pengeluaran akan muncul di sini.
                        </p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($entries as $entry)
                            <article class="border border-brand-border bg-white p-5 transition hover:border-brand-leaf/50">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            @if ($entry->type === 'income')
                                                <span class="inline-flex items-center bg-brand-leaf/10 px-2.5 py-1 text-xs font-bold text-brand-leaf">
                                                    Pemasukan
                                                </span>
                                            @else
                                                <span class="inline-flex items-center bg-orange-50 px-2.5 py-1 text-xs font-bold text-orange-700">
                                                    Pengeluaran
                                                </span>
                                            @endif

                                            <span class="text-xs text-brand-secondary">
                                                {{ $entry->category }}
                                            </span>
                                        </div>

                                        <p class="mt-3 break-words text-xl font-bold text-brand-forest">
                                            Rp {{ number_format((float) $entry->amount, 0, ',', '.') }}
                                        </p>

                                        @if ($entry->description)
                                            <p class="mt-2 break-words text-sm leading-6 text-brand-secondary">
                                                {{ $entry->description }}
                                            </p>
                                        @endif

                                        <p class="mt-3 flex items-center gap-2 text-xs text-brand-secondary">
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                                <path d="M16 3v4M8 3v4M3 10h18" stroke-linecap="round"/>
                                            </svg>
                                            {{ $entry->occurred_on->format('d F Y') }}
                                        </p>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-2">
                                        <details class="relative">
                                            <summary class="inline-flex min-h-10 cursor-pointer list-none items-center justify-center border border-brand-border px-3 text-sm font-semibold text-brand-forest transition hover:border-brand-forest hover:bg-brand-cream [&::-webkit-details-marker]:hidden">
                                                Ubah
                                            </summary>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.finance.entries.update', $entry) }}"
                                                class="absolute right-0 z-20 mt-2 w-[min(90vw,24rem)] space-y-3 border border-brand-border bg-white p-5 shadow-xl"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <div class="flex items-center justify-between border-b border-brand-border pb-3">
                                                    <h3 class="font-bold text-brand-forest">
                                                        Ubah catatan
                                                    </h3>

                                                    <span class="text-xs text-brand-secondary">
                                                        #{{ $entry->id }}
                                                    </span>
                                                </div>

                                                <div>
                                                    <label for="edit_type_{{ $entry->id }}" class="block text-sm font-semibold text-brand-charcoal">
                                                        Jenis
                                                    </label>

                                                    <select id="edit_type_{{ $entry->id }}" name="type" required class="mt-1.5 min-h-10 w-full rounded-sm border-brand-border text-sm">
                                                        <option value="income" @selected($entry->type === 'income')>Pemasukan</option>
                                                        <option value="expense" @selected($entry->type === 'expense')>Pengeluaran</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label for="edit_category_{{ $entry->id }}" class="block text-sm font-semibold text-brand-charcoal">
                                                        Kategori
                                                    </label>

                                                    <input id="edit_category_{{ $entry->id }}" name="category" type="text" value="{{ $entry->category }}" maxlength="100" required class="mt-1.5 min-h-10 w-full rounded-sm border-brand-border text-sm">
                                                </div>

                                                <div>
                                                    <label for="edit_amount_{{ $entry->id }}" class="block text-sm font-semibold text-brand-charcoal">
                                                        Jumlah rupiah
                                                    </label>

                                                    <input id="edit_amount_{{ $entry->id }}" name="amount" type="number" value="{{ (int) $entry->amount }}" min="1" max="9999999999" required class="mt-1.5 min-h-10 w-full rounded-sm border-brand-border text-sm">
                                                </div>

                                                <div>
                                                    <label for="edit_date_{{ $entry->id }}" class="block text-sm font-semibold text-brand-charcoal">
                                                        Tanggal transaksi
                                                    </label>

                                                    <input id="edit_date_{{ $entry->id }}" name="occurred_on" type="date" value="{{ $entry->occurred_on->toDateString() }}" required class="mt-1.5 min-h-10 w-full rounded-sm border-brand-border text-sm">
                                                </div>

                                                <div>
                                                    <label for="edit_description_{{ $entry->id }}" class="block text-sm font-semibold text-brand-charcoal">
                                                        Keterangan
                                                    </label>

                                                    <textarea id="edit_description_{{ $entry->id }}" name="description" rows="3" maxlength="5000" class="mt-1.5 w-full rounded-sm border-brand-border text-sm">{{ $entry->description }}</textarea>
                                                </div>

                                                <button type="submit" class="inline-flex min-h-10 w-full items-center justify-center rounded-sm bg-brand-forest px-4 text-sm font-semibold text-white transition hover:bg-brand-leaf">
                                                    Simpan perubahan
                                                </button>
                                            </form>
                                        </details>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.finance.entries.destroy', $entry) }}"
                                            onsubmit="return confirm('Hapus catatan keuangan ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="inline-flex min-h-10 items-center justify-center border border-red-200 px-3 text-sm font-semibold text-red-700 transition hover:border-red-700 hover:bg-red-50"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-5">
                        {{ $entries->links() }}
                    </div>
                @endif
            </div>
        </section>

        {{-- PEMBAYARAN MIDTRANS --}}
        <section aria-labelledby="midtrans-payments-heading ">
            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between ">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand-leaf">
                        Pembayaran online
                    </p>

                    <h2 id="midtrans-payments-heading" class="mt-2 text-xl font-bold text-brand-forest">
                        Pembayaran tiket Midtrans
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-brand-secondary">
                        Daftar pembayaran yang telah tercatat sebagai pembayaran terverifikasi.
                    </p>
                </div>

                <span class="text-sm font-medium text-brand-secondary">
                    {{ $payments->total() }} pembayaran
                </span>
            </div>

            @if ($payments->isEmpty())
                <div class="border border-dashed border-brand-border bg-white px-5 py-12 text-center">
                    <span class="mx-auto flex size-12 items-center justify-center bg-brand-cream text-brand-forest">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="M3 10h18M7 15h4" stroke-linecap="round"/>
                        </svg>
                    </span>

                    <h3 class="mt-4 font-semibold text-brand-forest">
                        Belum ada pembayaran
                    </h3>

                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-brand-secondary">
                        Pembayaran tiket yang sudah terverifikasi akan muncul di bagian ini.
                    </p>
                </div>
            @else
                <div class="overflow-hidden border border-brand-border bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[680px] border-collapse text-left text-sm">
                            <thead class="bg-brand-forest text-white">
                                <tr>
                                    <th class="px-5 py-4 font-semibold">Produk</th>
                                    <th class="px-5 py-4 font-semibold">Order ID</th>
                                    <th class="px-5 py-4 font-semibold">Tanggal pembayaran</th>
                                    <th class="px-5 py-4 text-right font-semibold">Jumlah</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-brand-border">
                                @foreach ($payments as $payment)
                                    <tr class="transition hover:bg-brand-cream/50">
                                        <td class="px-5 py-4">
                                            <p class="font-semibold text-brand-forest">
                                                {{ $payment->registration?->ticket?->name ?? 'Produk tidak tersedia' }}
                                            </p>
                                        </td>

                                        <td class="px-5 py-4">
                                            <span class="break-all font-mono text-xs text-brand-secondary">
                                                {{ $payment->order_id }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-brand-secondary">
                                            {{ $payment->paid_at?->format('d/m/Y H:i') }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-right font-bold text-brand-forest">
                                            Rp {{ number_format((float) $payment->gross_amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="border-t border-brand-border px-5 py-4">
                        {{ $payments->links() }}
                    </div>
                </div>
            @endif
        </section>

        {{-- FOOTNOTE --}}
        <div class="border-t border-brand-border pt-5">
            <p class="text-xs leading-6 text-brand-secondary">
                Laporan ini merupakan ringkasan transaksi berdasarkan periode yang dipilih.
                Pastikan seluruh catatan pemasukan dan pengeluaran telah dicatat dengan benar.
            </p>
        </div>

    </div>
</x-admin-layout>
