<?php

use App\Models\Payment;
use App\Models\Registration;
use App\Models\Ticket;
use App\Models\User;
use Carbon\CarbonImmutable;

function createAdminBookingScheduleCustomer(string $name): User
{
    $customer = User::factory()->create(['name' => $name]);
    $customer->forceFill(['role' => 'customer'])->save();

    return $customer;
}

function createAdminBookingScheduleRegistration(
    User $customer,
    Ticket $ticket,
    string $registrationCode,
    CarbonImmutable $visitDate,
    string $status = 'awaiting_payment',
): Registration {
    return Registration::query()->create([
        'user_id' => $customer->id,
        'ticket_id' => $ticket->id,
        'registration_code' => $registrationCode,
        'visit_date' => $visitDate->toDateString(),
        'quantity' => 2,
        'total_price' => $ticket->price * 2,
        'status' => $status,
        'registered_at' => now(),
    ]);
}

it('filters admin bookings by today tomorrow and the next Monday to Sunday week', function (): void {
    $this->travelTo(now()->setTime(12, 0));
    $today = CarbonImmutable::today(config('app.timezone'));
    $nextWeekStart = $today->startOfWeek(CarbonImmutable::MONDAY)->addWeek();
    $nextWeekEnd = $nextWeekStart->endOfWeek(CarbonImmutable::SUNDAY);

    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $ticket = Ticket::query()->create([
        'name' => 'Tiket Jadwal',
        'type' => 'general',
        'description' => 'Tiket untuk pengujian jadwal.',
        'price' => 75000,
        'quota' => 100,
        'available_quota' => 100,
        'is_active' => true,
    ]);

    $todayRegistration = createAdminBookingScheduleRegistration(
        createAdminBookingScheduleCustomer('Pesanan hari ini'),
        $ticket,
        'TNR-SCHEDULE-TODAY',
        $today,
    );
    $currentTime = now();
    $this->travelTo($currentTime->copy()->subMinute());
    Payment::query()->create([
        'registration_id' => $todayRegistration->id,
        'user_id' => $todayRegistration->user_id,
        'order_id' => 'TNR-SCHEDULE-TODAY-OLD',
        'gross_amount' => 150000,
        'transaction_status' => 'expire',
    ]);
    $this->travelTo($currentTime->copy()->addMinute());
    Payment::query()->create([
        'registration_id' => $todayRegistration->id,
        'user_id' => $todayRegistration->user_id,
        'order_id' => 'TNR-SCHEDULE-TODAY-PAY',
        'gross_amount' => 150000,
        'transaction_status' => 'capture',
        'fraud_status' => 'accept',
    ]);
    createAdminBookingScheduleRegistration(
        createAdminBookingScheduleCustomer('Pesanan besok'),
        $ticket,
        'TNR-SCHEDULE-TOMORROW',
        $today->addDay(),
    );
    createAdminBookingScheduleRegistration(
        createAdminBookingScheduleCustomer('Pesanan pekan Senin'),
        $ticket,
        'TNR-SCHEDULE-MONDAY',
        $nextWeekStart,
    );
    createAdminBookingScheduleRegistration(
        createAdminBookingScheduleCustomer('Pesanan pekan Minggu'),
        $ticket,
        'TNR-SCHEDULE-SUNDAY',
        $nextWeekEnd,
    );
    createAdminBookingScheduleRegistration(
        createAdminBookingScheduleCustomer('Pesanan di luar pekan'),
        $ticket,
        'TNR-SCHEDULE-OUTSIDE',
        $nextWeekEnd->addDay(),
    );
    $customDate = $today->addDays(3);
    createAdminBookingScheduleRegistration(
        createAdminBookingScheduleCustomer('Pesanan tanggal pilihan'),
        $ticket,
        'TNR-SCHEDULE-CUSTOM-DATE',
        $customDate,
    );

    $this->actingAs($admin)
        ->get(route('admin.bookings.index', ['period' => 'today']))
        ->assertOk()
        ->assertSeeText('Pesanan hari ini')
        ->assertSeeText('Lunas')
        ->assertDontSeeText('Kedaluwarsa')
        ->assertDontSeeText('Pesanan besok')
        ->assertDontSeeText('Pesanan pekan Senin');

    $this->get(route('admin.bookings.index', ['period' => 'tomorrow']))
        ->assertOk()
        ->assertSeeText('Pesanan besok')
        ->assertDontSeeText('Pesanan hari ini');

    $this->get(route('admin.bookings.index', ['period' => 'next_week']))
        ->assertOk()
        ->assertSeeText('Pesanan pekan Senin')
        ->assertSeeText('Pesanan pekan Minggu')
        ->assertDontSeeText('Pesanan di luar pekan');

    $this->get(route('admin.bookings.index', ['date' => $customDate->toDateString()]))
        ->assertOk()
        ->assertSeeText('Pesanan tanggal pilihan')
        ->assertDontSeeText('Pesanan besok')
        ->assertDontSeeText('Pesanan pekan Senin');
});

it('restricts the booking schedule to admins and rejects unknown periods', function (): void {
    $this->get(route('admin.bookings.index'))
        ->assertRedirect(route('login'));

    $customer = createAdminBookingScheduleCustomer('Pelanggan');

    $this->actingAs($customer)
        ->get(route('admin.bookings.index'))
        ->assertForbidden();

    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    $this->actingAs($admin)
        ->get(route('admin.bookings.index'))
        ->assertOk()
        ->assertSeeText('Belum ada pesanan untuk periode ini.');

    $this->get(route('admin.bookings.index', ['period' => 'last_year']))
        ->assertSessionHasErrors('period');

    $this->get(route('admin.bookings.index', ['date' => '02/12/2026']))
        ->assertSessionHasErrors('date');
});
