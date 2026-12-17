<?php

use App\Models\Ticket;
use App\Models\User;
use App\Models\VenueProduct;

it('renders page-specific titles across admin and customer pages', function (): void {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    $ticket = Ticket::query()->create([
        'name' => 'Tiket Judul Test',
        'type' => 'general',
        'price' => 100000,
        'quota' => 50,
        'available_quota' => 50,
        'is_active' => true,
    ]);

    $venueProduct = VenueProduct::query()->create([
        'name' => 'Produk Judul Test',
        'category' => 'Minuman',
        'unit' => 'botol',
        'stock_quantity' => 1,
        'cost_price' => 5000,
        'selling_price' => 8000,
        'is_active' => true,
    ]);

    $guestPages = [
        [route('login'), 'Masuk | The Nice Park Rumpin'],
        [route('register'), 'Daftar | The Nice Park Rumpin'],
        [route('password.request'), 'Lupa Kata Sandi | The Nice Park Rumpin'],
        [route('password.reset', 'page-title-test-token'), 'Atur Ulang Kata Sandi | The Nice Park Rumpin'],
    ];

    foreach ($guestPages as [$url, $title]) {
        $this->get($url)
            ->assertOk()
            ->assertSee("<title>{$title}</title>", false);
    }

    $adminPages = [
        [route('admin.products.index'), 'Produk Kunjungan'],
        [route('admin.products.create', ['type' => 'general']), 'Tambah Produk'],
        [route('admin.products.edit', $ticket), 'Ubah Produk'],
        [route('admin.finance.index'), 'Keuangan'],
        [route('admin.inventory.index'), 'Produk di lokasi'],
        [route('admin.inventory.create'), 'Tambah produk lokasi'],
        [route('admin.inventory.edit', $venueProduct), 'Ubah produk lokasi'],
        [route('admin.promo-codes.index'), 'Kode redeem'],
        [route('admin.applications.index'), 'Pengajuan Paket Sekolah'],
    ];
    $appName = config('app.name', 'The Nice Park Rumpin');

    $this->actingAs($admin);

    foreach ($adminPages as [$url, $title]) {
        $this->get($url)
            ->assertOk()
            ->assertSee("{$title} | Admin | {$appName}");
    }

    $customer = User::factory()->unverified()->create();
    $customer->forceFill(['role' => 'customer'])->save();

    $this->actingAs($customer)
        ->get(route('verification.notice'))
        ->assertOk()
        ->assertSee('<title>Verifikasi Email | The Nice Park Rumpin</title>', false);

    $this->actingAs($customer)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee("Dashboard | {$appName}");

    $this->get(route('profile.edit'))
        ->assertOk()
        ->assertSee("Pengaturan Profil | {$appName}")
        ->assertSeeText('Pengaturan Profil');

    $this->get(route('password.confirm'))
        ->assertOk()
        ->assertSee('<title>Konfirmasi Kata Sandi | The Nice Park Rumpin</title>', false);
});
