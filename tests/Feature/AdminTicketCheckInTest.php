<?php

use App\Models\Payment;
use App\Models\Registration;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Str;

function createTicketCheckInAdmin(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    return $admin;
}

function createTicketCheckInRegistration(array $overrides = []): Registration
{
    $customer = User::factory()->create();
    $ticket = Ticket::query()->create([
        'name' => 'Tiket Check-in Test',
        'type' => 'general',
        'price' => 50000,
        'quota' => 20,
        'available_quota' => 20,
        'is_active' => true,
    ]);

    $registration = Registration::query()->create(array_merge([
        'user_id' => $customer->id,
        'ticket_id' => $ticket->id,
        'registration_code' => 'TNR-CHECKIN-'.Str::upper(Str::random(8)),
        'visit_date' => today()->toDateString(),
        'quantity' => 4,
        'total_price' => 200000,
        'status' => 'confirmed',
        'e_ticket_code' => Str::upper(Str::random(20)),
        'issued_at' => now(),
    ], $overrides));

    Payment::query()->create([
        'registration_id' => $registration->id,
        'user_id' => $customer->id,
        'order_id' => 'TNR-CHECKIN-'.Str::upper(Str::random(12)),
        'gross_amount' => 200000,
        'transaction_status' => 'settlement',
        'paid_at' => now(),
    ]);

    return $registration;
}

it('shows a QR on the customer e-ticket that opens the admin check-in page', function () {
    $this->freezeTime();
    $customer = User::factory()->create();
    $ticket = Ticket::query()->create([
        'name' => 'Tiket QR Test',
        'type' => 'general',
        'price' => 50000,
        'quota' => 20,
        'available_quota' => 20,
        'is_active' => true,
    ]);
    $registration = Registration::query()->create([
        'user_id' => $customer->id,
        'ticket_id' => $ticket->id,
        'registration_code' => 'TNR-CHECKIN-QR',
        'visit_date' => today()->toDateString(),
        'quantity' => 1,
        'total_price' => 50000,
        'status' => 'confirmed',
        'e_ticket_code' => 'QRTEST'.Str::upper(Str::random(14)),
        'issued_at' => now(),
    ]);

    Payment::query()->create([
        'registration_id' => $registration->id,
        'user_id' => $customer->id,
        'order_id' => 'TNR-CHECKIN-QR-ORDER',
        'gross_amount' => 50000,
        'transaction_status' => 'settlement',
        'paid_at' => now(),
    ]);

    $this->actingAs($customer)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('data:image/svg+xml;base64,', false)
        ->assertSee('alt="QR e-ticket untuk pesanan TNR-CHECKIN-QR"', false)
        ->assertSeeText('Satu QR berlaku untuk seluruh pesanan.');
});

it('lets an admin check in a paid registration once for the whole order', function () {
    $this->freezeTime();
    $admin = createTicketCheckInAdmin();
    $registration = createTicketCheckInRegistration();
    $checkInUrl = route('admin.check-in.show', $registration->e_ticket_code);

    $this->actingAs($admin)
        ->get($checkInUrl)
        ->assertOk()
        ->assertSeeText('Pembayaran terverifikasi')
        ->assertSeeText('4');

    expect($registration->fresh()->checked_in_at)->toBeNull();

    $this->post(route('admin.check-in.store', $registration->e_ticket_code))
        ->assertRedirect($checkInUrl)
        ->assertSessionHas('success', 'Check-in berhasil. Seluruh pesanan ditandai sudah digunakan.');

    $registration->refresh();
    $firstCheckInAt = $registration->checked_in_at;

    $this->get($checkInUrl)
        ->assertOk()
        ->assertSeeText('Pesanan sudah check-in')
        ->assertSeeText($admin->name);

    expect($registration->quantity)->toBe(4)
        ->and($registration->checked_in_at)->not->toBeNull()
        ->and($registration->checked_in_by)->toBe($admin->id);

    $this->post(route('admin.check-in.store', $registration->e_ticket_code))
        ->assertRedirect($checkInUrl)
        ->assertSessionHas('info', 'Pesanan ini sudah pernah check-in.');

    expect($registration->fresh()->checked_in_at->equalTo($firstCheckInAt))->toBeTrue();
});

it('does not check in a registration whose payment is unverified', function () {
    $this->freezeTime();
    $admin = createTicketCheckInAdmin();
    $registration = createTicketCheckInRegistration();
    $registration->payments()->update([
        'paid_at' => null,
        'transaction_status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.check-in.store', $registration->e_ticket_code))
        ->assertRedirect()
        ->assertSessionHas('error', 'E-ticket hanya dapat digunakan setelah pembayaran terverifikasi.');

    expect($registration->fresh()->checked_in_at)->toBeNull();
});

it('does not check in a registration outside its visit date', function () {
    $this->freezeTime();
    $admin = createTicketCheckInAdmin();
    $registration = createTicketCheckInRegistration([
        'visit_date' => today()->subDay()->toDateString(),
    ]);

    $this->actingAs($admin)
        ->post(route('admin.check-in.store', $registration->e_ticket_code))
        ->assertRedirect()
        ->assertSessionHas('error', 'Tiket hanya berlaku pada tanggal kunjungan yang tercatat.');

    expect($registration->fresh()->checked_in_at)->toBeNull();
});

it('does not check in an e-ticket that has not been issued', function () {
    $this->freezeTime();
    $admin = createTicketCheckInAdmin();
    $registration = createTicketCheckInRegistration(['issued_at' => null]);

    $this->actingAs($admin)
        ->post(route('admin.check-in.store', $registration->e_ticket_code))
        ->assertRedirect()
        ->assertSessionHas('error', 'E-ticket hanya dapat digunakan setelah pembayaran terverifikasi.');

    expect($registration->fresh()->checked_in_at)->toBeNull();
});

it('restricts check-in routes to admins', function () {
    $registration = createTicketCheckInRegistration();
    $checkInUrl = route('admin.check-in.show', $registration->e_ticket_code);

    $this->get($checkInUrl)->assertRedirect(route('login'));

    $customer = User::factory()->create();

    $this->actingAs($customer)
        ->get($checkInUrl)
        ->assertForbidden();

    $this->post(route('admin.check-in.store', $registration->e_ticket_code))
        ->assertForbidden();

    expect($registration->fresh()->checked_in_at)->toBeNull();
});
