<x-app-layout>
    <x-slot name="header">
        <div class="mx-auto max-w-7xl px-5 py-8 sm:px-8 lg:px-12">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-leaf">
                Admin Dashboard / Katalog
            </p>

            <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight text-brand-forest sm:text-4xl">
                        Produk Kunjungan
                    </h1>
                    <p class="mt-2 text-sm text-brand-secondary">
                        Kelola tiket umum dan paket kunjungan sekolah.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center rounded-full bg-brand-cream px-4 py-2 text-sm font-semibold text-brand-forest">
                    {{ $products->total() }} Produk
                </span>
            </div>
        </div>
    </x-slot>

    <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-10 lg:px-12">

        <!-- Notifications -->
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-brand-leaf/20 bg-white p-4 text-sm text-brand-forest shadow-sm" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg border border-red-200 bg-white p-4 text-sm text-red-700" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <!-- Actions -->
        <section class="mb-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
            <a href="{{ route('admin.products.create', ['type' => 'general']) }}"
               class="inline-flex min-h-12 items-center justify-center rounded-lg bg-brand-sunshine px-5 text-sm font-bold text-brand-forest shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                + Tambah Tiket Umum
            </a>

            <a href="{{ route('admin.products.create', ['type' => 'school']) }}"
               class="inline-flex min-h-12 items-center justify-center rounded-lg border border-brand-forest bg-white px-5 text-sm font-bold text-brand-forest transition hover:bg-brand-cream">
                + Tambah Paket Sekolah
            </a>

            <a href="{{ route('admin.applications.index') }}"
               class="inline-flex min-h-12 items-center justify-center rounded-lg border border-brand-border bg-white px-5 text-sm font-semibold text-brand-charcoal transition hover:bg-brand-cream">
                Pengajuan Sekolah
            </a>
        </section>

        <!-- Product List -->
        @if ($products->isEmpty())
            <section class="rounded-xl border border-brand-border bg-white px-6 py-16 text-center shadow-sm">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand-cream text-3xl">
                    🌿
                </div>

                <h2 class="mt-5 text-xl font-bold text-brand-forest">
                    Katalog masih kosong
                </h2>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-brand-secondary">
                    Belum ada produk kunjungan. Tambahkan tiket umum atau paket sekolah untuk mulai mengelola katalog.
                </p>
            </section>
        @else
            <section class="grid gap-5 md:grid-cols-2 xl:grid-cols-3" aria-label="Daftar produk">

                @foreach ($products as $product)
                    <article class="group flex flex-col overflow-hidden rounded-xl border border-brand-border bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

                        <!-- Product Image -->
                        <div class="relative h-52 overflow-hidden bg-brand-cream">
                            @if ($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                >
                            @else
                                <div class="flex h-full items-center justify-center bg-brand-cream">
                                    <span class="text-5xl"></span>
                                </div>
                            @endif

                            <div class="absolute left-4 top-4">
                                <span class="rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-brand-forest shadow-sm">
                                    {{ $product->type === 'school' ? 'Paket Sekolah' : 'Tiket Umum' }}
                                </span>
                            </div>

                            <div class="absolute right-4 top-4">
                                <span class="rounded-full px-3 py-1.5 text-xs font-bold shadow-sm {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-700' }}">
                                    {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                        </div>

                        <!-- Product Information -->
                        <div class="flex flex-1 flex-col p-5">

                            <h2 class="text-xl font-bold text-brand-forest">
                                {{ $product->name }}
                            </h2>

                            @if ($product->description)
                                <p class="mt-2 line-clamp-3 text-sm leading-6 text-brand-secondary">
                                    {{ $product->description }}
                                </p>
                            @endif

                            <!-- Price -->
                            <div class="mt-5 rounded-lg bg-brand-cream p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-brand-secondary">
                                    Harga {{ $product->type === 'school' ? 'per pengajuan' : 'per tiket' }}
                                </p>

                                <p class="mt-1 text-2xl font-extrabold text-brand-forest">
                                    Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                </p>

                                @if ($product->discount_type)
                                    <p class="mt-2 text-sm font-semibold text-brand-leaf">
                                        Diskon:
                                        @if ($product->discount_type === 'percentage')
                                            {{ number_format((float) $product->discount_value, 0, ',', '.') }}%
                                        @else
                                            Rp {{ number_format((float) $product->discount_value, 0, ',', '.') }}
                                        @endif
                                    </p>

                                    <p class="mt-1 text-xs text-brand-secondary">
                                        {{ $product->discount_is_active ? 'Pengaturan diskon aktif' : 'Pengaturan diskon nonaktif' }}
                                    </p>
                                @endif
                            </div>

                            <!-- Additional Information -->
                            <dl class="mt-5 grid grid-cols-2 gap-4 border-b border-brand-border pb-5 text-sm">
                                <div>
                                    <dt class="text-brand-secondary">Kuota per tanggal</dt>
                                    <dd class="mt-1 font-bold text-brand-forest">
                                        {{ number_format($product->quota, 0, ',', '.') }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-brand-secondary">Total pesanan</dt>
                                    <dd class="mt-1 font-bold text-brand-forest">
                                        {{ number_format($product->registrations_count, 0, ',', '.') }}
                                    </dd>
                                </div>
                            </dl>

                            <!-- Actions -->
                            <div class="mt-auto flex gap-2 pt-5">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="inline-flex min-h-11 flex-1 items-center justify-center rounded-lg bg-brand-forest px-4 text-sm font-bold text-white transition hover:bg-brand-leaf">
                                    Edit Produk
                                </a>

                                @if ($product->registrations_count === 0)
                                    <form method="POST"
                                          action="{{ route('admin.products.destroy', $product) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-red-200 px-4 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="inline-flex min-h-11 items-center rounded-lg border border-brand-border px-3 text-xs font-medium text-brand-secondary">
                                        Memiliki riwayat
                                    </span>
                                @endif
                            </div>

                        </div>
                    </article>
                @endforeach

            </section>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif

    </main>
</x-app-layout>
