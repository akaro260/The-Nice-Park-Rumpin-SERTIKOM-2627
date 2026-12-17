
<x-admin-layout :title="$product->exists ? 'Ubah produk lokasi' : 'Tambah produk lokasi'">
    <x-slot name="header">
        <div class="mx-auto max-w-3xl px-5 py-8 sm:px-8">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-leaf">
                Admin / Inventaris
            </p>

            <div class="mt-3 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-brand-forest sm:text-4xl">
                        {{ $product->exists ? 'Ubah produk lokasi' : 'Tambah produk lokasi' }}
                    </h1>
                    <p class="mt-2 text-sm text-brand-secondary">
                        {{ $product->exists
                            ? 'Perbarui informasi dan data stok produk inventaris.'
                            : 'Lengkapi informasi produk untuk menambah inventaris lokasi.' }}
                    </p>
                </div>

                <span class="inline-flex w-fit items-center rounded-full bg-brand-cream px-3 py-1.5 text-xs font-semibold text-brand-forest">
                    {{ $product->exists ? 'Mode edit' : 'Produk baru' }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl px-5 py-8 sm:px-8 sm:py-10">

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-800" role="alert">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 size-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v3m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                    </svg>

                    <div>
                        <p class="font-bold">Periksa kembali data produk.</p>
                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form
            method="POST"
            action="{{ $product->exists ? route('admin.inventory.update', $product) : route('admin.inventory.store') }}"
            class="overflow-hidden rounded-2xl border border-brand-border bg-white shadow-sm"
        >
            @csrf

            @if ($product->exists)
                @method('PATCH')
            @endif

            <div class="border-b border-brand-border bg-brand-cream/40 px-5 py-5 sm:px-8">
                <h2 class="text-lg font-bold text-brand-forest">Informasi produk</h2>
                <p class="mt-1 text-sm text-brand-secondary">
                    Masukkan identitas dan keterangan produk inventaris.
                </p>
            </div>

            <div class="space-y-6 p-5 sm:p-8">
                <div>
                    <label for="name" class="block text-sm font-semibold text-brand-charcoal">
                        Nama barang <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $product->name) }}"
                        maxlength="255"
                        required
                        placeholder="Contoh: Air mineral"
                        class="mt-2 min-h-12 w-full rounded-xl border-brand-border bg-white text-sm text-brand-charcoal placeholder:text-brand-secondary/70 focus:border-brand-forest focus:ring-brand-forest"
                    >
                    @error('name')
                        <p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="category" class="block text-sm font-semibold text-brand-charcoal">
                            Kategori <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="category"
                            name="category"
                            type="text"
                            value="{{ old('category', $product->category) }}"
                            maxlength="100"
                            required
                            placeholder="Contoh: Minuman"
                            class="mt-2 min-h-12 w-full rounded-xl border-brand-border bg-white text-sm text-brand-charcoal placeholder:text-brand-secondary/70 focus:border-brand-forest focus:ring-brand-forest"
                        >
                        @error('category')
                            <p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="unit" class="block text-sm font-semibold text-brand-charcoal">
                            Satuan stok <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="unit"
                            name="unit"
                            type="text"
                            value="{{ old('unit', $product->unit) }}"
                            maxlength="32"
                            required
                            placeholder="Contoh: pcs, botol, porsi"
                            class="mt-2 min-h-12 w-full rounded-xl border-brand-border bg-white text-sm text-brand-charcoal placeholder:text-brand-secondary/70 focus:border-brand-forest focus:ring-brand-forest"
                        >
                        @error('unit')
                            <p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-brand-charcoal">
                        Keterangan <span class="font-normal text-brand-secondary">(opsional)</span>
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        maxlength="5000"
                        placeholder="Tambahkan informasi produk jika diperlukan..."
                        class="mt-2 w-full rounded-xl border-brand-border bg-white text-sm text-brand-charcoal placeholder:text-brand-secondary/70 focus:border-brand-forest focus:ring-brand-forest"
                    >{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="border-y border-brand-border bg-brand-cream/40 px-5 py-5 sm:px-8">
                <h2 class="text-lg font-bold text-brand-forest">Stok dan harga</h2>
                <p class="mt-1 text-sm text-brand-secondary">
                    Tentukan jumlah persediaan, modal, dan harga jual produk.
                </p>
            </div>

            <div class="grid gap-5 p-5 sm:grid-cols-3 sm:p-8">
                <div>
                    <label for="stock_quantity" class="block text-sm font-semibold text-brand-charcoal">
                        Jumlah stok <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="stock_quantity"
                        name="stock_quantity"
                        type="number"
                        value="{{ old('stock_quantity', $product->stock_quantity) }}"
                        min="0"
                        max="2147483647"
                        step="1"
                        required
                        placeholder="0"
                        class="mt-2 min-h-12 w-full rounded-xl border-brand-border bg-white text-sm text-brand-charcoal focus:border-brand-forest focus:ring-brand-forest"
                    >
                    @error('stock_quantity')
                        <p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cost_price" class="block text-sm font-semibold text-brand-charcoal">
                        Modal / unit <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="cost_price"
                        name="cost_price"
                        type="number"
                        value="{{ old('cost_price', $product->exists ? (int) $product->cost_price : '') }}"
                        min="0"
                        max="9999999999"
                        step="1"
                        required
                        placeholder="0"
                        class="mt-2 min-h-12 w-full rounded-xl border-brand-border bg-white text-sm text-brand-charcoal focus:border-brand-forest focus:ring-brand-forest"
                    >
                    <p class="mt-1.5 text-xs text-brand-secondary">Dalam Rupiah (Rp)</p>
                    @error('cost_price')
                        <p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="selling_price" class="block text-sm font-semibold text-brand-charcoal">
                        Harga jual / unit <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="selling_price"
                        name="selling_price"
                        type="number"
                        value="{{ old('selling_price', $product->exists ? (int) $product->selling_price : '') }}"
                        min="0"
                        max="9999999999"
                        step="1"
                        required
                        placeholder="0"
                        class="mt-2 min-h-12 w-full rounded-xl border-brand-border bg-white text-sm text-brand-charcoal focus:border-brand-forest focus:ring-brand-forest"
                    >
                    <p class="mt-1.5 text-xs text-brand-secondary">Dalam Rupiah (Rp)</p>
                    @error('selling_price')
                        <p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="border-t border-brand-border px-5 py-6 sm:px-8">
                <h2 class="text-lg font-bold text-brand-forest">Status produk</h2>
                <p class="mt-1 text-sm text-brand-secondary">
                    Atur apakah produk tersedia untuk digunakan di lokasi.
                </p>

                <input type="hidden" name="is_active" value="0">

                <label
                    for="is_active"
                    class="mt-4 flex cursor-pointer items-center gap-3 rounded-xl border border-brand-border bg-brand-cream/40 p-4 transition hover:bg-brand-cream"
                >
                    <input
                        id="is_active"
                        name="is_active"
                        type="checkbox"
                        value="1"
                        @checked(old('is_active', $product->exists ? $product->is_active : true))
                        class="size-5 rounded-md border-brand-border text-brand-forest focus:ring-brand-forest"
                    >

                    <span>
                        <span class="block text-sm font-semibold text-brand-charcoal">
                            Produk tersedia di lokasi
                        </span>
                        <span class="mt-0.5 block text-xs text-brand-secondary">
                            Aktifkan jika produk dapat digunakan atau dijual.
                        </span>
                    </span>
                </label>

                @error('is_active')
                    <p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-brand-border bg-brand-cream/30 p-5 sm:flex-row sm:justify-end sm:px-8 sm:py-6">
                <a
                    href="{{ route('admin.inventory.index') }}"
                    class="inline-flex min-h-12 items-center justify-center rounded-xl border border-brand-forest bg-white px-6 text-sm font-semibold text-brand-forest transition hover:bg-brand-cream focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-forest focus-visible:ring-offset-2"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-brand-sunshine px-6 text-sm font-bold text-brand-forest shadow-sm transition hover:brightness-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-forest focus-visible:ring-offset-2"
                >
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ $product->exists ? 'Simpan perubahan' : 'Tambah produk' }}
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
