<?php

use App\Models\FinancialEntry;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Ticket;
use App\Models\User;
use App\Models\VenueProduct;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;

function createFinanceInventoryUser(string $role = 'customer'): User
{
    $user = User::factory()->create();
    $user->forceFill(['role' => $role])->save();

    return $user;
}

function createFinanceInventoryTicket(): Ticket
{
    return Ticket::query()->create([
        'name' => 'Tiket Finance Test',
        'type' => 'general',
        'price' => 100000,
        'quota' => 50,
        'available_quota' => 50,
        'is_active' => true,
    ]);
}

function createFinanceInventoryRegistration(User $user, Ticket $ticket, string $code): Registration
{
    return Registration::query()->create([
        'user_id' => $user->id,
        'ticket_id' => $ticket->id,
        'registration_code' => $code,
        'visit_date' => today()->toDateString(),
        'quantity' => 1,
        'total_price' => 100000,
        'status' => 'confirmed',
    ]);
}

it('shows verified Midtrans income with manual income and expenses for the selected period', function () {
    $admin = createFinanceInventoryUser('admin');
    $customer = createFinanceInventoryUser();
    $ticket = createFinanceInventoryTicket();
    $registration = createFinanceInventoryRegistration($customer, $ticket, 'TNR-FINANCE-001');

    Payment::query()->create([
        'registration_id' => $registration->id,
        'user_id' => $customer->id,
        'order_id' => 'TNR-FINANCE-PAID',
        'gross_amount' => 125000,
        'transaction_status' => 'settlement',
        'paid_at' => now(),
    ]);
    Payment::query()->create([
        'registration_id' => $registration->id,
        'user_id' => $customer->id,
        'order_id' => 'TNR-FINANCE-PENDING',
        'gross_amount' => 900000,
        'transaction_status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.finance.entries.store'), [
            'type' => 'income',
            'category' => 'Pemasukan lokasi',
            'description' => 'Transaksi di luar website',
            'amount' => 20000,
            'occurred_on' => today()->toDateString(),
        ])
        ->assertRedirect(route('admin.finance.index'))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('financial_entries', [
        'type' => 'income',
        'category' => 'Pemasukan lokasi',
        'amount' => 20000,
    ]);

    $this->post(route('admin.finance.entries.store'), [
        'type' => 'expense',
        'category' => 'Operasional',
        'amount' => 50000,
        'occurred_on' => today()->toDateString(),
    ])->assertRedirect(route('admin.finance.index'))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('financial_entries', [
        'type' => 'expense',
        'category' => 'Operasional',
        'amount' => 50000,
    ]);

    $this->get(route('admin.finance.index'))
        ->assertOk()
        ->assertSeeText('Rp 145.000')
        ->assertSeeText('Rp 50.000')
        ->assertSeeText('Rp 95.000')
        ->assertSeeText('Tiket Finance Test')
        ->assertDontSeeText('TNR-FINANCE-PENDING');

    $this->assertDatabaseHas('financial_entries', [
        'type' => 'income',
        'category' => 'Pemasukan lokasi',
        'amount' => 20000,
        'created_by' => $admin->id,
    ]);
});

it('validates, updates, and deletes manual finance entries', function () {
    $admin = createFinanceInventoryUser('admin');
    $entry = FinancialEntry::query()->create([
        'type' => 'expense',
        'category' => 'Perawatan',
        'amount' => 40000,
        'occurred_on' => today()->toDateString(),
        'created_by' => $admin->id,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.finance.entries.store'), [
            'type' => 'expense',
            'category' => 'Perawatan',
            'amount' => -1,
            'occurred_on' => today()->toDateString(),
        ])
        ->assertSessionHasErrors('amount');

    $this->patch(route('admin.finance.entries.update', $entry), [
        'type' => 'income',
        'category' => 'Koreksi kas',
        'description' => 'Koreksi catatan',
        'amount' => 45000,
        'occurred_on' => today()->toDateString(),
    ])->assertRedirect(route('admin.finance.index'));

    $this->assertDatabaseHas('financial_entries', [
        'id' => $entry->id,
        'type' => 'income',
        'category' => 'Koreksi kas',
        'amount' => 45000,
    ]);

    $this->delete(route('admin.finance.entries.destroy', $entry))
        ->assertRedirect(route('admin.finance.index'));

    $this->assertDatabaseMissing('financial_entries', ['id' => $entry->id]);
});

it('exports a date-filtered xlsx workbook with verified payments and manual entries', function () {
    $admin = createFinanceInventoryUser('admin');
    $customer = createFinanceInventoryUser();
    $ticket = createFinanceInventoryTicket();
    $registration = createFinanceInventoryRegistration($customer, $ticket, 'TNR-FINANCE-EXPORT');
    $fromDate = today()->subDays(7)->toDateString();
    $toDate = today()->toDateString();

    Payment::query()->create([
        'registration_id' => $registration->id,
        'user_id' => $customer->id,
        'order_id' => 'TNR-FINANCE-EXPORT-PAID',
        'gross_amount' => 125000,
        'transaction_status' => 'settlement',
        'paid_at' => now(),
    ]);
    Payment::query()->create([
        'registration_id' => $registration->id,
        'user_id' => $customer->id,
        'order_id' => 'TNR-FINANCE-EXPORT-PENDING',
        'gross_amount' => 900000,
        'transaction_status' => 'pending',
    ]);
    Payment::query()->create([
        'registration_id' => $registration->id,
        'user_id' => $customer->id,
        'order_id' => 'TNR-FINANCE-EXPORT-OUTSIDE-PERIOD',
        'gross_amount' => 700000,
        'transaction_status' => 'settlement',
        'paid_at' => today()->subDays(8),
    ]);
    FinancialEntry::query()->create([
        'type' => 'income',
        'category' => '=HYPERLINK("https://example.test")',
        'description' => '=1+1',
        'amount' => 20000,
        'occurred_on' => $fromDate,
        'created_by' => $admin->id,
    ]);
    FinancialEntry::query()->create([
        'type' => 'expense',
        'category' => 'Operasional',
        'amount' => 50000,
        'occurred_on' => $fromDate,
        'created_by' => $admin->id,
    ]);
    FinancialEntry::query()->create([
        'type' => 'income',
        'category' => 'Di luar periode',
        'amount' => 800000,
        'occurred_on' => today()->subDays(8)->toDateString(),
        'created_by' => $admin->id,
    ]);

    $filename = "laporan-keuangan-{$fromDate}-sampai-{$toDate}.xlsx";
    $response = $this->actingAs($admin)
        ->get(route('admin.finance.export', ['from' => $fromDate, 'to' => $toDate]));

    $response->assertOk()
        ->assertDownload($filename)
        ->assertStreamed();

    $temporaryFile = tempnam(sys_get_temp_dir(), 'finance-export-');
    file_put_contents($temporaryFile, $response->streamedContent());

    try {
        $workbook = IOFactory::load($temporaryFile);
        $summary = $workbook->getSheetByName('Ringkasan');
        $payments = $workbook->getSheetByName('Pembayaran Midtrans');
        $entries = $workbook->getSheetByName('Catatan manual');

        expect($summary?->getCell('B4')->getValue())->toBe(145000)
            ->and($summary?->getCell('B5')->getValue())->toBe(125000)
            ->and($summary?->getCell('B6')->getValue())->toBe(20000)
            ->and($summary?->getCell('B7')->getValue())->toBe(50000)
            ->and($summary?->getCell('B8')->getValue())->toBe(95000)
            ->and($payments?->getCell('B2')->getValue())->toBe('TNR-FINANCE-EXPORT-PAID')
            ->and($payments?->getHighestRow())->toBe(2)
            ->and($entries?->getHighestRow())->toBe(3)
            ->and($entries?->getCell('C2')->getDataType())->toBe(DataType::TYPE_STRING)
            ->and($entries?->getCell('D2')->getDataType())->toBe(DataType::TYPE_STRING);
    } finally {
        if (is_file($temporaryFile)) {
            unlink($temporaryFile);
        }
    }

    $this->get(route('admin.finance.export', ['from' => $toDate, 'to' => $fromDate]))
        ->assertSessionHasErrors('to');
});

it('lets admins manage venue inventory and protects items with remaining stock from deletion', function () {
    $admin = createFinanceInventoryUser('admin');
    $product = null;

    $this->actingAs($admin)
        ->post(route('admin.inventory.store'), [
            'name' => 'Produk inventaris test',
            'category' => 'Minuman',
            'unit' => 'botol',
            'stock_quantity' => 12,
            'cost_price' => 5000,
            'selling_price' => 8000,
            'is_active' => 1,
        ])
        ->assertRedirect();

    $product = VenueProduct::query()->where('name', 'Produk inventaris test')->firstOrFail();

    $this->get(route('admin.inventory.index'))
        ->assertOk()
        ->assertSeeText('Produk inventaris test')
        ->assertSeeText('12 botol')
        ->assertSeeText('Rp 8.000')
        ->assertDontSeeText('Hapus');

    $this->get(route('admin.inventory.edit', $product))
        ->assertOk()
        ->assertSee('value="5000"', false)
        ->assertSee('value="8000"', false)
        ->assertDontSee('value="5000.00"', false);

    $this->assertDatabaseHas('venue_products', [
        'id' => $product->id,
        'description' => null,
    ]);

    $this->delete(route('admin.inventory.destroy', $product))
        ->assertRedirect(route('admin.inventory.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('venue_products', [
        'id' => $product->id,
        'stock_quantity' => 12,
    ]);

    $this->patch(route('admin.inventory.update', $product), [
        'name' => $product->name,
        'category' => $product->category,
        'description' => $product->description,
        'unit' => $product->unit,
        'stock_quantity' => 0,
        'cost_price' => 5000,
        'selling_price' => 8000,
        'is_active' => 0,
    ])->assertRedirect(route('admin.inventory.index'));

    $this->assertDatabaseHas('venue_products', [
        'id' => $product->id,
        'stock_quantity' => 0,
        'is_active' => false,
    ]);

    $this->delete(route('admin.inventory.destroy', $product))
        ->assertRedirect(route('admin.inventory.index'));

    $this->assertDatabaseMissing('venue_products', ['id' => $product->id]);

    $this->post(route('admin.inventory.store'), [
        'name' => 'Stok tidak valid',
        'category' => 'Lainnya',
        'unit' => 'pcs',
        'stock_quantity' => -1,
        'cost_price' => 1000,
        'selling_price' => 1500,
        'is_active' => 1,
    ])->assertSessionHasErrors('stock_quantity');
});

it('keeps finance and inventory routes behind admin authorization', function () {
    $customer = createFinanceInventoryUser();

    $this->get(route('admin.finance.index'))
        ->assertRedirect(route('login'));

    $this->get(route('admin.finance.export'))
        ->assertRedirect(route('login'));

    $this->get(route('admin.inventory.index'))
        ->assertRedirect(route('login'));

    $this->actingAs($customer)
        ->get(route('admin.finance.index'))
        ->assertForbidden();

    $this->get(route('admin.finance.export'))
        ->assertForbidden();

    $this->get(route('admin.inventory.index'))
        ->assertForbidden();

    $this->post(route('admin.finance.entries.store'), [
        'type' => 'income',
        'category' => 'Tidak berwenang',
        'amount' => 1000,
        'occurred_on' => today()->toDateString(),
    ])->assertForbidden();

    $this->assertDatabaseCount('financial_entries', 0);
});
