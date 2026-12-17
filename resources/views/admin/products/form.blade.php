
<x-admin-layout :title="$product->exists ? 'Ubah Produk' : 'Tambah Produk'">
    <x-slot name="header">
        <div class="mx-auto max-w-4xl px-5 py-8 sm:px-8">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-leaf">
                Admin Dashboard / Pengelolaan Katalog
            </p>

            <div class="mt-3">
                <h1 class="text-3xl font-extrabold tracking-tight text-brand-forest sm:text-4xl">
                    {{ $product->exists ? 'Ubah Produk' : 'Tambah Produk' }}
                </h1>

                <p class="mt-2 text-sm leading-6 text-brand-secondary">
                    {{ $product->exists
                        ? 'Perbarui informasi, harga, gambar, dan pengaturan produk kunjungan.'
                        : 'Lengkapi informasi produk untuk menampilkannya di katalog The Nice Park Rumpin.' }}
                </p>
            </div>
        </div>
    </x-slot>

    <main class=" max-w-4xl px-5 py-8 sm:px-8 sm:py-10 lg:py-12">

        <!-- Breadcrumb -->
        <div class="mb-6 flex flex-wrap items-center gap-2 text-sm text-brand-secondary">
            <a href="{{ route('admin.products.index') }}" class="font-medium transition hover:text-brand-forest">
                Katalog Produk
            </a>
            <span aria-hidden="true">/</span>
            <span class="font-semibold text-brand-forest">
                {{ $product->exists ? 'Edit Produk' : 'Produk Baru' }}
            </span>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-white p-5 shadow-sm" role="alert">
                <div class="flex gap-3">
                    <span class="text-xl" aria-hidden="true">!</span>

                    <div>
                        <p class="font-bold text-red-700">
                            Periksa kembali data produk.
                        </p>

                        <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-brand-leaf/20 bg-white p-4 text-sm font-medium text-brand-forest shadow-sm" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($product->type === null && $product->exists)
            <div class="mb-6 rounded-xl border border-brand-sunshine bg-brand-cream p-5 text-sm leading-6 text-brand-charcoal" role="status">
                <p class="font-bold text-brand-forest">Jenis produk belum ditentukan.</p>
                <p class="mt-1">
                    Produk lama ini belum memiliki jenis. Pilih jenis produk sebelum menyimpannya agar dapat ditampilkan di katalog publik.
                </p>
            </div>
        @endif

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
            class="space-y-6"
        >
            @csrf

            @if ($product->exists)
                @method('PATCH')
            @endif

            <!-- Basic Information -->
            <section class="overflow-hidden rounded-2xl border border-brand-border bg-white shadow-sm">
                <div class="border-b border-brand-border bg-brand-cream/70 px-5 py-5 sm:px-7">
                    <div class="flex items-center gap-3">
                        <div class="flex size-10 items-center justify-center rounded-xl bg-brand-forest text-lg text-white">
                            01
                        </div>

                        <div>
                            <h2 class="font-bold text-brand-forest">Informasi Produk</h2>
                            <p class="mt-1 text-xs text-brand-secondary">
                                Informasi utama yang dilihat pengunjung.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="space-y-5 p-5 sm:p-7">

                    <!-- Product Type -->
                    <div>
                        <label for="type" class="block text-sm font-bold text-brand-charcoal">
                            Jenis Produk <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="type"
                            name="type"
                            required
                            class="mt-2 min-h-12 w-full rounded-lg border-brand-border bg-white text-sm text-brand-charcoal focus:border-brand-forest focus:ring-2 focus:ring-brand-forest/20"
                        >
                            <option value="">Pilih jenis produk</option>
                            <option value="general" @selected(old('type', $product->type) === 'general')>
                                Tiket Umum
                            </option>
                            <option value="school" @selected(old('type', $product->type) === 'school')>
                                Paket Sekolah
                            </option>
                        </select>

                        @error('type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Product Name -->
                    <div>
                        <label for="name" class="block text-sm font-bold text-brand-charcoal">
                            Nama Produk <span class="text-red-500">*</span>
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $product->name) }}"
                            maxlength="255"
                            placeholder="Contoh: Tiket Reguler"
                            required
                            class="mt-2 min-h-12 w-full rounded-lg border-brand-border bg-white text-sm text-brand-charcoal placeholder:text-brand-secondary/60 focus:border-brand-forest focus:ring-2 focus:ring-brand-forest/20"
                        >

                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-bold text-brand-charcoal">
                            Deskripsi Produk
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            maxlength="10000"
                            placeholder="Jelaskan fasilitas, pengalaman, atau informasi produk..."
                            class="mt-2 w-full rounded-lg border-brand-border bg-white text-sm leading-6 text-brand-charcoal placeholder:text-brand-secondary/60 focus:border-brand-forest focus:ring-2 focus:ring-brand-forest/20"
                        >{{ old('description', $product->description) }}</textarea>

                        @error('description')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <!-- Product Image -->
            <section class="overflow-hidden rounded-2xl border border-brand-border bg-white shadow-sm">
                <div class="border-b border-brand-border bg-brand-cream/70 px-5 py-5 sm:px-7">
                    <div class="flex items-center gap-3">
                        <div class="flex size-10 items-center justify-center rounded-xl bg-brand-forest text-lg text-white">
                            02
                        </div>

                        <div>
                            <h2 class="font-bold text-brand-forest">Gambar Produk</h2>
                            <p class="mt-1 text-xs text-brand-secondary">
                                Gunakan gambar yang mewakili pengalaman kunjungan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-5 sm:p-7">
                    <label for="image" class="block text-sm font-bold text-brand-charcoal">
                        Upload Gambar
                    </label>

                    <div class="mt-3 overflow-hidden rounded-xl border border-dashed border-brand-secondary/50 bg-brand-cream">
                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="Gambar {{ $product->name }}"
                                class="h-56 w-full object-cover sm:h-72"
                            >
                        @else
                            <div class="flex h-48 flex-col items-center justify-center px-5 text-center">
                                <span class="text-4xl" aria-hidden="true"></span>
                                <p class="mt-3 text-sm font-bold text-brand-forest">
                                    Belum ada gambar produk
                                </p>
                                <p class="mt-1 text-xs text-brand-secondary">
                                    Pilih gambar untuk ditampilkan di sini.
                                </p>
                            </div>
                        @endif
                    </div>

                    <input
                        id="image"
                        name="image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="mt-4 block w-full cursor-pointer rounded-lg border border-brand-border bg-white text-sm text-brand-charcoal file:mr-4 file:cursor-pointer file:border-0 file:bg-brand-forest file:px-5 file:py-3 file:font-bold file:text-white hover:file:bg-brand-leaf"
                    >

                    <p class="mt-2 text-xs leading-5 text-brand-secondary">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti gambar saat ini.
                    </p>

                    @error('image')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            <!-- Price and Quota -->
            <section class="overflow-hidden rounded-2xl border border-brand-border bg-white shadow-sm">
                <div class="border-b border-brand-border bg-brand-cream/70 px-5 py-5 sm:px-7">
                    <div class="flex items-center gap-3">
                        <div class="flex size-10 items-center justify-center rounded-xl bg-brand-forest text-lg text-white">
                            03
                        </div>

                        <div>
                            <h2 class="font-bold text-brand-forest">Harga dan Kuota</h2>
                            <p class="mt-1 text-xs text-brand-secondary">
                                Atur harga produk dan kapasitas kunjungan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">

                    <div>
                        <label for="price" class="block text-sm font-bold text-brand-charcoal">
                            Harga (Rupiah) <span class="text-red-500">*</span>
                        </label>

                        <div class="mt-2 flex overflow-hidden rounded-lg border border-brand-border focus-within:border-brand-forest focus-within:ring-2 focus-within:ring-brand-forest/20">
                            <span class="flex items-center border-r border-brand-border bg-brand-cream px-4 text-sm font-bold text-brand-forest">
                                Rp
                            </span>

                            <input
                                id="price"
                                name="price"
                                type="number"
                                value="{{ old('price', $product->price) }}"
                                min="1"
                                max="9999999999"
                                step="1"
                                required
                                inputmode="numeric"
                                placeholder="50000"
                                class="min-h-12 w-full border-0 bg-white text-sm text-brand-charcoal focus:ring-0"
                            >
                        </div>

                        <p class="mt-2 text-xs leading-5 text-brand-secondary">
                            Masukkan angka tanpa titik atau koma, misalnya 75000. Harga disimpan sebagai Rupiah utuh.
                            Tiket umum dihitung per tiket. Paket sekolah dihitung per pengajuan.
                        </p>

                        @error('price')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="quota" class="block text-sm font-bold text-brand-charcoal">
                            Kuota per Tanggal <span class="text-red-500">*</span>
                        </label>

                        <input
                            id="quota"
                            name="quota"
                            type="number"
                            value="{{ old('quota', $product->quota) }}"
                            min="1"
                            max="2147483647"
                            step="1"
                            required
                            inputmode="numeric"
                            placeholder="100"
                            class="mt-2 min-h-12 w-full rounded-lg border-brand-border bg-white text-sm text-brand-charcoal focus:border-brand-forest focus:ring-2 focus:ring-brand-forest/20"
                        >

                        @error('quota')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <!-- Discount -->
            <section class="overflow-hidden rounded-2xl border border-brand-border bg-white shadow-sm">
                <div class="border-b border-brand-border bg-brand-cream/70 px-5 py-5 sm:px-7">
                    <div class="flex items-center gap-3">
                        <div class="flex size-10 items-center justify-center rounded-xl bg-brand-forest text-lg text-white">
                            04
                        </div>

                        <div>
                            <h2 class="font-bold text-brand-forest">Pengaturan Diskon</h2>
                            <p class="mt-1 text-xs text-brand-secondary">
                                Buat promo untuk produk kunjungan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="space-y-5 p-5 sm:p-7">
                    <div class="rounded-lg border border-brand-sunshine/70 bg-brand-cream p-4 text-sm leading-6 text-brand-charcoal">
                        Masukkan persentase sebagai angka 1 sampai 99. Untuk nominal, isi jumlah Rupiah utuh tanpa titik atau koma.
                        Diskon nominal berlaku per tiket atau sekali untuk satu pengajuan sekolah.
                        Tanggal mulai dan akhir termasuk dalam periode promo.
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="discount_type" class="block text-sm font-bold text-brand-charcoal">
                                Jenis Diskon
                            </label>

                            <select
                                id="discount_type"
                                name="discount_type"
                                class="mt-2 min-h-12 w-full rounded-lg border-brand-border bg-white text-sm text-brand-charcoal focus:border-brand-forest focus:ring-2 focus:ring-brand-forest/20"
                            >
                                <option value="">Tidak Ada Diskon</option>
                                <option value="percentage" @selected(old('discount_type', $product->discount_type) === 'percentage')>
                                    Persentase (%)
                                </option>
                                <option value="fixed" @selected(old('discount_type', $product->discount_type) === 'fixed')>
                                    Nominal Tetap (Rp)
                                </option>
                            </select>

                            @error('discount_type')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="discount_value" class="block text-sm font-bold text-brand-charcoal">
                                Nilai Diskon
                            </label>

                            <input
                                id="discount_value"
                                name="discount_value"
                                type="number"
                                value="{{ old('discount_value', $product->discount_value) }}"
                                min="1"
                                max="9999999999"
                                step="1"
                                inputmode="numeric"
                                placeholder="10"
                                class="mt-2 min-h-12 w-full rounded-lg border-brand-border bg-white text-sm text-brand-charcoal focus:border-brand-forest focus:ring-2 focus:ring-brand-forest/20"
                            >

                            @error('discount_value')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="discount_starts_on" class="block text-sm font-bold text-brand-charcoal">
                                Tanggal Mulai
                            </label>

                            <input
                                id="discount_starts_on"
                                name="discount_starts_on"
                                type="date"
                                value="{{ old('discount_starts_on', $product->discount_starts_on?->format('Y-m-d')) }}"
                                class="mt-2 min-h-12 w-full rounded-lg border-brand-border bg-white text-sm text-brand-charcoal focus:border-brand-forest focus:ring-2 focus:ring-brand-forest/20"
                            >

                            @error('discount_starts_on')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="discount_ends_on" class="block text-sm font-bold text-brand-charcoal">
                                Tanggal Berakhir
                            </label>

                            <input
                                id="discount_ends_on"
                                name="discount_ends_on"
                                type="date"
                                value="{{ old('discount_ends_on', $product->discount_ends_on?->format('Y-m-d')) }}"
                                class="mt-2 min-h-12 w-full rounded-lg border-brand-border bg-white text-sm text-brand-charcoal focus:border-brand-forest focus:ring-2 focus:ring-brand-forest/20"
                            >

                            @error('discount_ends_on')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="rounded-lg border border-brand-border bg-brand-cream/60 p-4">
                        <input type="hidden" name="discount_is_active" value="0">

                        <label for="discount_is_active" class="flex cursor-pointer items-center gap-3">
                            <input
                                id="discount_is_active"
                                name="discount_is_active"
                                type="checkbox"
                                value="1"
                                @checked(old('discount_is_active', $product->exists ? $product->discount_is_active : false))
                                class="size-5 rounded border-brand-secondary text-brand-forest focus:ring-brand-forest"
                            >

                            <span>
                                <span class="block text-sm font-bold text-brand-forest">
                                    Aktifkan Diskon
                                </span>
                                <span class="mt-1 block text-xs text-brand-secondary">
                                    Diskon akan berlaku sesuai periode yang ditentukan.
                                </span>
                            </span>
                        </label>

                        @error('discount_is_active')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <!-- Product Status -->
            <section class="rounded-2xl border border-brand-border bg-white p-5 shadow-sm sm:p-7">
                <input type="hidden" name="is_active" value="0">

                <label for="is_active" class="flex cursor-pointer items-center gap-3">
                    <input
                        id="is_active"
                        name="is_active"
                        type="checkbox"
                        value="1"
                        @checked(old('is_active', $product->exists ? $product->is_active : true))
                        class="size-5 rounded border-brand-secondary text-brand-forest focus:ring-brand-forest"
                    >

                    <span>
                        <span class="block text-sm font-bold text-brand-forest">
                            Tampilkan Produk di Katalog Publik
                        </span>
                        <span class="mt-1 block text-xs text-brand-secondary">
                            Produk aktif dapat dilihat oleh pengunjung website.
                        </span>
                    </span>
                </label>

                @error('is_active')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </section>

            <!-- Submit Actions -->
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('admin.products.index') }}"
                    class="inline-flex min-h-12 items-center justify-center rounded-lg border border-brand-border bg-white px-6 text-sm font-bold text-brand-charcoal transition hover:bg-brand-cream"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="inline-flex min-h-12 items-center justify-center rounded-lg bg-brand-sunshine px-7 text-sm font-extrabold text-brand-forest shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-brand-forest focus:ring-offset-2"
                >
                    {{ $product->exists ? 'Simpan Perubahan' : 'Tambah Produk' }}
                </button>
            </div>

        </form>
    </main>
</x-admin-layout>
