<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TicketCheckInController extends Controller
{
    public function show(Registration $registration): View
    {
        $registration->loadMissing(['ticket', 'user', 'checkedInBy']);

        return view('admin.check-in.show', [
            'hasVerifiedPayment' => $registration->payments()
                ->whereNotNull('paid_at')
                ->exists(),
            'isVisitDateToday' => $registration->visit_date?->isToday() ?? false,
            'registration' => $registration,
        ]);
    }

    public function store(Request $request, Registration $registration): RedirectResponse
    {
        $result = DB::transaction(function () use ($registration, $request): string {
            $lockedRegistration = Registration::query()
                ->lockForUpdate()
                ->findOrFail($registration->id);

            if ($lockedRegistration->checked_in_at !== null) {
                return 'already_checked_in';
            }

            if (
                $lockedRegistration->status !== 'confirmed' ||
                $lockedRegistration->issued_at === null ||
                $lockedRegistration->e_ticket_code === null
            ) {
                return 'ticket_not_issued';
            }

            if (! ($lockedRegistration->visit_date?->isToday() ?? false)) {
                return 'wrong_visit_date';
            }

            if (! $lockedRegistration->payments()->whereNotNull('paid_at')->exists()) {
                return 'payment_not_verified';
            }

            $lockedRegistration->update([
                'checked_in_at' => now(),
                'checked_in_by' => $request->user()->id,
            ]);

            return 'checked_in';
        });

        return match ($result) {
            'checked_in' => to_route('admin.check-in.show', $registration->e_ticket_code)
                ->with('success', 'Check-in berhasil. Seluruh pesanan ditandai sudah digunakan.'),
            'already_checked_in' => to_route('admin.check-in.show', $registration->e_ticket_code)
                ->with('info', 'Pesanan ini sudah pernah check-in.'),
            'wrong_visit_date' => to_route('admin.check-in.show', $registration->e_ticket_code)
                ->with('error', 'Tiket hanya berlaku pada tanggal kunjungan yang tercatat.'),
            'payment_not_verified', 'ticket_not_issued' => to_route('admin.check-in.show', $registration->e_ticket_code)
                ->with('error', 'E-ticket hanya dapat digunakan setelah pembayaran terverifikasi.'),
        };
    }
}
