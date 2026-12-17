
<x-admin-layout title="Produk di lokasi">
    <x-slot name="header">
        <div class="mx-auto max-w-7xl px-5 py-8 sm:px-8 lg:px-12">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-leaf">
                Admin / Inventaris
            </p>

            <div class="mt-3 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-brand-forest sm:text-4xl">
                        Produk di lokasi
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-brand-secondary">
                        Pantau barang, ketersediaan stok, modal, dan harga jual produk di lokasi wisata.
                    </p>
                </div>

                <a
                    href="{{ route('admin.inventory.create') }}"
                    class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-brand-sunshine px-5 text-sm font-bold text-brand-forest shadow-sm transition hover:-translate-y-0.5 hover:bg-brand-sunshine/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-forest focus-visible:ring-offset-2"
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14m-7-7h14" stroke-linecap="round"/>
                    </svg>
                    Tambah produk
                </a>
            </div>
        </div>
    </x-slot>

    <div class=" max-w-7xl space-y-8 px-5 py-8 sm:px-8 sm:py-10 lg:px-12">

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="flex items-start gap-3 rounded-2xl border border-brand-leaf/20 bg-white p-5 shadow-sm" role="status">
                <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-leaf/10 text-brand-leaf">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <p class="pt-1 text-sm leading-6 text-brand-charcoal">
                    {{ session('success') }}
                </p>
            </div>
        @endif

        @if (session('error'))
            <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-white p-5 shadow-sm" role="alert">
                <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-700">
                    !
                </span>
                <p class="pt-1 text-sm leading-6 text-red-700">
                    {{ session('error') }}
                </p>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-white p-5 shadow-sm" role="alert">
                <p class="font-semibold text-red-700">
                    Terdapat kesalahan.
                </p>
                <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- INFORMASI INVENTARIS --}}
        <div class="flex items-start gap-4 rounded-2xl border border-brand-border bg-brand-cream p-5 sm:p-6">
            <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-white text-brand-forest shadow-sm">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 9v4m0 4h.01M10.3 3.8 2.9 17a2 2 0 0 0 1.8 3h14.6a2 2 0 0 0 1.8-3l-7.3-13.2a2 2 0 0 0-3.5 0Z" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>

            <div>
                <h2 class="font-bold text-brand-forest">
                    Informasi pengelolaan stok
                </h2>
                <p class="mt-1 text-sm leading-6 text-brand-secondary">
                    Perubahan stok dicatat manual. Penjualan barang di lokasi belum terhubung ke kasir atau pengurangan stok otomatis.
                </p>
            </div>
        </div>

        {{-- EMPTY STATE --}}
        @if ($products->isEmpty())
            <section class="overflow-hidden rounded-2xl border border-brand-border bg-white shadow-sm" aria-labelledby="empty-inventory">
                <div class="px-6 py-14 text-center sm:px-10">
                    <span class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-brand-cream text-brand-forest">
                        <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" stroke-linejoin="round"/>
                            <path d="m4.5 7.7 7.5 4.2 7.5-4.2M12 12v9M8 5.3l8 4.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>

                    <p class="mt-6 text-xs font-bold uppercase tracking-[0.16em] text-brand-leaf">
                        Inventaris lokasi
                    </p>

                    <h2 id="empty-inventory" class="mt-3 text-2xl font-bold text-brand-forest">
                        Belum ada barang yang dicatat.
                    </h2>

                    <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-brand-secondary">
                        Tambahkan barang yang tersedia di lokasi untuk mulai memantau stok, modal, dan harga jualnya.
                    </p>

                    <a
                        href="{{ route('admin.inventory.create') }}"
                        class="mt-7 inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-brand-sunshine px-6 text-sm font-bold text-brand-forest transition hover:bg-brand-sunshine/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-forest focus-visible:ring-offset-2"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14m-7-7h14" stroke-linecap="round"/>
                        </svg>
                        Tambah produk pertama
                    </a>
                </div>
            </section>

        @else

            {{-- HEADER DAFTAR --}}
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand-leaf">
                        Daftar inventaris
                    </p>
                    <h2 class="mt-2 text-xl font-bold text-brand-forest">
                        Barang yang tersedia
                    </h2>
                    <p class="mt-1 text-sm text-brand-secondary">
                        Informasi stok dan harga setiap produk.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center rounded-full bg-brand-cream px-4 py-2 text-xs font-bold text-brand-forest">
                    {{ $products->total() }} produk terdaftar
                </span>
            </div>

            {{-- PRODUCT GRID --}}
            <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3" aria-label="Daftar inventaris">
                @foreach ($products as $product)
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-brand-border bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">

                        {{-- CARD HEADER --}}
                        <div class="p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold uppercase tracking-[0.12em] text-brand-secondary">
                                        {{ $product->category }}
                                    </p>

                                    <h3 class="mt-2 break-words text-xl font-bold leading-snug text-brand-forest">
                                        {{ $product->name }}
                                    </h3>
                                </div>

                                @if ($product->is_active)
                                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-brand-leaf/10 px-3 py-1.5 text-xs font-bold text-brand-leaf">
                                        <span class="size-1.5 rounded-full bg-brand-leaf"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-brand-cream px-3 py-1.5 text-xs font-bold text-brand-secondary">
                                        <span class="size-1.5 rounded-full bg-brand-secondary"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </div>

                            @if ($product->description)
                                <p class="mt-4 line-clamp-3 text-sm leading-6 text-brand-secondary">
                                    {{ $product->description }}
                                </p>
                            @endif
                        </div>

                        {{-- PRODUCT DETAILS --}}
                        <div class="mx-5 border-t border-brand-border sm:mx-6"></div>

                        <dl class="grid grid-cols-2 gap-3 p-5 sm:p-6">
                            <div class="rounded-xl bg-brand-cream/70 p-4">
                                <dt class="text-xs font-medium text-brand-secondary">
                                    Stok tersedia
                                </dt>
                                <dd class="mt-2 break-words text-xl font-bold text-brand-forest">
                                    {{ number_format($product->stock_quantity, 0, ',', '.') }}
                                    <span class="text-sm font-semibold">{{ $product->unit }}</span>
                                </dd>
                            </div>

                            <div class="rounded-xl bg-brand-cream/70 p-4">
                                <dt class="text-xs font-medium text-brand-secondary">
                                    Modal / {{ $product->unit }}
                                </dt>
                                <dd class="mt-2 break-words text-base font-bold text-brand-charcoal">
                                    Rp {{ number_format((float) $product->cost_price, 0, ',', '.') }}
                                </dd>
                            </div>

                            <div class="col-span-2 rounded-xl border border-brand-sunshine/50 bg-brand-sunshine/15 p-4">
                                <dt class="text-xs font-semibold text-brand-secondary">
                                    Harga jual / {{ $product->unit }}
                                </dt>
                                <dd class="mt-2 break-words text-xl font-bold text-brand-forest">
                                    Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}
                                </dd>
                            </div>
                        </dl>

                        {{-- CARD ACTIONS --}}
                        <div class="mt-auto flex gap-3 border-t border-brand-border bg-brand-cream/30 p-5 sm:p-6">
                            <a
                                href="{{ route('admin.inventory.edit', $product) }}"
                                class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-xl bg-brand-forest px-4 text-sm font-bold text-white transition hover:bg-brand-leaf focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-forest focus-visible:ring-offset-2"
                            >
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m15 5 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 15v5Z" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Ubah produk
                            </a>

                            @if ($product->stock_quantity === 0)
                                <form
                                    method="POST"
                                    action="{{ route('admin.inventory.destroy', $product) }}"
                                    onsubmit="return confirm('Hapus produk inventaris ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        aria-label="Hapus {{ $product->name }}"
                                        class="inline-flex min-h-11 items-center justify-center rounded-xl border border-red-200 bg-white px-4 text-sm font-bold text-red-700 transition hover:border-red-700 hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-700 focus-visible:ring-offset-2"
                                    >
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M4 7h16m-10 4v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </article>
                @endforeach
            </section>

            {{-- PAGINATION --}}
            @if ($products->hasPages())
                <div class="rounded-2xl border border-brand-border bg-white p-4 sm:p-5">
                    {{ $products->links() }}
                </div>
            @endif

        @endif
    </div>
</x-admin-layout>
