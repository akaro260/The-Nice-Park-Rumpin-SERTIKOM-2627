<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'date' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'period' => ['sometimes', 'in:today,tomorrow,next_week'],
        ]);
        $selectedDate = $data['date'] ?? null;
        $today = CarbonImmutable::today(config('app.timezone'));

        if ($selectedDate) {
            $startDate = CarbonImmutable::createFromFormat('!Y-m-d', $selectedDate, config('app.timezone'));
            $endDate = $startDate;
            $period = 'date';
        } else {
            $period = $data['period'] ?? 'today';
            $nextWeekStart = $today->startOfWeek(CarbonImmutable::MONDAY)->addWeek();

            [$startDate, $endDate] = match ($period) {
                'tomorrow' => [$today->addDay(), $today->addDay()],
                'next_week' => [$nextWeekStart, $nextWeekStart->endOfWeek(CarbonImmutable::SUNDAY)],
                default => [$today, $today],
            };
        }

        $registrations = Registration::query()
            ->with([
                'ticket',
                'user',
                'payments' => fn ($query) => $query->latest()->limit(1),
            ])
            ->whereDate('visit_date', '>=', $startDate->toDateString())
            ->whereDate('visit_date', '<=', $endDate->toDateString())
            ->orderBy('visit_date')
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.bookings.index', compact(
            'registrations',
            'period',
            'selectedDate',
            'startDate',
            'endDate',
        ));
    }
}
