<?php

namespace App\View\Components;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\View\Component;
use Illuminate\View\View;

class TicketQrCode extends Component
{
    public function __construct(
        public string $value,
        public string $alt = 'QR e-ticket',
    ) {}

    public function render(): View
    {
        $dataUri = Builder::create()
            ->writer(new SvgWriter)
            ->data($this->value)
            ->size(256)
            ->margin(8)
            ->foregroundColor(new Color(24, 54, 48))
            ->build()
            ->getDataUri();

        return view('components.ticket-qr-code', [
            'dataUri' => $dataUri,
            'alt' => $this->alt,
        ]);
    }
}
