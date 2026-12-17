<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Ticket;
use App\Services\PromoCodeService;
use App\Services\TicketPricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PromoCodePreviewController extends Controller
{
    public function general(
        Request $request,
        Ticket $ticket,
        PromoCodeService $promoCodes,
        TicketPricingService $pricing,
    ): JsonResponse {
        abort_unless($ticket->is_active && $ticket->type === 'general', 404);

        $data = $request->validate([
            'redeem_code' => ['required', 'string', 'max:32'],
            'quantity' => ['required', 'integer', 'min:1', 'max:'.$ticket->quota],
        ]);
        $quote = $pricing->quote(
            $ticket,
            (int) $data['quantity'],
            $promoCodes->previewAvailable($data['redeem_code']),
        );

        return response()->json([
            'discount_amount' => $quote['discount_amount'],
            'gross_amount' => $quote['gross_amount'],
        ]);
    }

    public function school(
        Request $request,
        Registration $registration,
        PromoCodeService $promoCodes,
        TicketPricingService $pricing,
    ): JsonResponse {
        abort_unless($registration->user_id === $request->user()->id, 403);
        abort_unless($registration->status === 'approved', 404);

        $ticket = $registration->ticket;
        abort_unless($ticket->is_active && $ticket->type === 'school', 404);

        $data = $request->validate([
            'redeem_code' => ['required', 'string', 'max:32'],
        ]);
        $quote = $pricing->quote(
            $ticket,
            1,
            $promoCodes->previewAvailable($data['redeem_code']),
        );

        return response()->json([
            'discount_amount' => $quote['discount_amount'],
            'gross_amount' => $quote['gross_amount'],
        ]);
    }
}
