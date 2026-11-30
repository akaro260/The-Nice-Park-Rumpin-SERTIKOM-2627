<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialEntry;
use App\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinanceController extends Controller
{
    /**
     * Menampilkan laporan keuangan.
     */
    public function index(Request $request): View
    {
        ['from' => $fromDate, 'to' => $toDate] = $this->validatedPeriod($request);

        $paymentsQuery = $this->paymentsForPeriod($fromDate, $toDate);
        $entriesQuery = $this->entriesForPeriod($fromDate, $toDate);

        $midtransIncome = (int) (clone $paymentsQuery)->sum('gross_amount');

        $manualIncome = (int) (clone $entriesQuery)
            ->where('type', 'income')
            ->sum('amount');

        $expenses = (int) (clone $entriesQuery)
            ->where('type', 'expense')
            ->sum('amount');

        $payments = (clone $paymentsQuery)
            ->latest('paid_at')
            ->paginate(10, ['*'], 'payments_page')
            ->withQueryString();

        $entries = (clone $entriesQuery)
            ->latest('occurred_on')
            ->latest('id')
            ->paginate(10, ['*'], 'entries_page')
            ->withQueryString();

        return view('admin.finance.index', [
            'entries' => $entries,
            'expenses' => $expenses,
            'fromDate' => $fromDate,
            'income' => $midtransIncome + $manualIncome,
            'manualIncome' => $manualIncome,
            'midtransIncome' => $midtransIncome,
            'netTotal' => $midtransIncome + $manualIncome - $expenses,
            'payments' => $payments,
            'toDate' => $toDate,
        ]);
    }

    /**
     * Export laporan keuangan ke Excel.
     */
    public function export(Request $request): StreamedResponse
    {
        ['from' => $fromDate, 'to' => $toDate] = $this->validatedPeriod($request);

        $paymentsQuery = $this->paymentsForPeriod($fromDate, $toDate);
        $entriesQuery = $this->entriesForPeriod($fromDate, $toDate);

        $midtransIncome = (int) (clone $paymentsQuery)->sum('gross_amount');

        $manualIncome = (int) (clone $entriesQuery)
            ->where('type', 'income')
            ->sum('amount');

        $expenses = (int) (clone $entriesQuery)
            ->where('type', 'expense')
            ->sum('amount');

        $totalIncome = $midtransIncome + $manualIncome;
        $netTotal = $totalIncome - $expenses;

        $spreadsheet = new Spreadsheet();

        // ==================================================
        // SHEET 1: RINGKASAN
        // ==================================================

        $summary = $spreadsheet->getActiveSheet();
        $summary->setTitle('Ringkasan');

        $this->writeText(
            $summary,
            'A1',
            'LAPORAN KEUANGAN THE NICE PARK RUMPIN'
        );

        $this->writeText($summary, 'A2', 'Periode laporan');
        $this->writeText($summary, 'B2', "{$fromDate} sampai {$toDate}");

        $summaryData = [
            ['Total pemasukan', $totalIncome],
            ['Pemasukan Midtrans terverifikasi', $midtransIncome],
            ['Pemasukan manual', $manualIncome],
            ['Total pengeluaran', $expenses],
            ['Selisih pemasukan dan pengeluaran', $netTotal],
        ];

        foreach ($summaryData as $index => [$label, $amount]) {
            $row = $index + 4;

            $this->writeText($summary, "A{$row}", $label);
            $summary->setCellValue("B{$row}", $amount);
        }

        $this->writeText($summary, 'A10', 'Dibuat pada');
        $this->writeText(
            $summary,
            'B10',
            now()->format('d-m-Y H:i:s')
        );

        // ==================================================
        // SHEET 2: PEMBAYARAN MIDTRANS
        // ==================================================

        $paymentsSheet = $spreadsheet->createSheet();
        $paymentsSheet->setTitle('Pembayaran Midtrans');

        $paymentHeadings = [
            'Waktu dibayar',
            'Order ID',
            'Produk',
            'Kode pendaftaran',
            'Tanggal kunjungan',
            'Jumlah (Rp)',
        ];

        $paymentsSheet->fromArray($paymentHeadings, null, 'A1');

        $paymentRow = 2;

        foreach (
            $paymentsQuery
                ->oldest('paid_at')
                ->oldest('id')
                ->lazy(500) as $payment
        ) {
            $registration = $payment->registration;

            $this->writeText(
                $paymentsSheet,
                "A{$paymentRow}",
                $payment->paid_at?->format('d-m-Y H:i:s') ?? ''
            );

            $this->writeText(
                $paymentsSheet,
                "B{$paymentRow}",
                $payment->order_id
            );

            $this->writeText(
                $paymentsSheet,
                "C{$paymentRow}",
                $registration?->ticket?->name ?? 'Produk tidak tersedia'
            );

            $this->writeText(
                $paymentsSheet,
                "D{$paymentRow}",
                $registration?->registration_code ?? ''
            );

            $this->writeText(
                $paymentsSheet,
                "E{$paymentRow}",
                $registration?->visit_date?->toDateString() ?? ''
            );

            $paymentsSheet->setCellValue(
                "F{$paymentRow}",
                (float) $payment->gross_amount
            );

            $paymentRow++;
        }

        // ==================================================
        // SHEET 3: CATATAN MANUAL
        // ==================================================

        $entriesSheet = $spreadsheet->createSheet();
        $entriesSheet->setTitle('Catatan manual');

        $entryHeadings = [
            'Tanggal',
            'Jenis',
            'Kategori',
            'Keterangan',
            'ID catatan',
            'Dicatat oleh',
            'Jumlah (Rp)',
        ];

        $entriesSheet->fromArray($entryHeadings, null, 'A1');

        $entryRow = 2;

        foreach (
            $entriesQuery
                ->with('creator')
                ->orderBy('occurred_on')
                ->orderBy('id')
                ->lazy(500) as $entry
        ) {
            $this->writeText(
                $entriesSheet,
                "A{$entryRow}",
                $entry->occurred_on->toDateString()
            );

            $this->writeText(
                $entriesSheet,
                "B{$entryRow}",
                $entry->type === 'income' ? 'Pemasukan' : 'Pengeluaran'
            );

            $this->writeText(
                $entriesSheet,
                "C{$entryRow}",
                $entry->category
            );

            $this->writeText(
                $entriesSheet,
                "D{$entryRow}",
                $entry->description ?? ''
            );

            $this->writeText(
                $entriesSheet,
                "E{$entryRow}",
                (string) $entry->id
            );

            $this->writeText(
                $entriesSheet,
                "F{$entryRow}",
                $entry->creator?->name ?? 'Tidak tersedia'
            );

            $entriesSheet->setCellValue(
                "G{$entryRow}",
                (float) $entry->amount
            );

            $entryRow++;
        }

        // ==================================================
        // DESAIN EXCEL
        // ==================================================

        $this->styleSummarySheet($summary);

        $this->styleTableSheet(
            $paymentsSheet,
            'A',
            'F',
            'F',
            $paymentRow - 1
        );

        $this->styleTableSheet(
            $entriesSheet,
            'A',
            'G',
            'G',
            $entryRow - 1
        );

        // Lebar kolom pembayaran
        $paymentWidths = [
            'A' => 22,
            'B' => 32,
            'C' => 32,
            'D' => 26,
            'E' => 22,
            'F' => 20,
        ];

        foreach ($paymentWidths as $column => $width) {
            $paymentsSheet
                ->getColumnDimension($column)
                ->setWidth($width);
        }

        // Lebar kolom catatan manual
        $entryWidths = [
            'A' => 17,
            'B' => 18,
            'C' => 26,
            'D' => 50,
            'E' => 16,
            'F' => 26,
            'G' => 20,
        ];

        foreach ($entryWidths as $column => $width) {
            $entriesSheet
                ->getColumnDimension($column)
                ->setWidth($width);
        }

        // Keterangan panjang otomatis membungkus teks
        $entriesSheet
            ->getStyle('D:D')
            ->getAlignment()
            ->setWrapText(true);

        // ==================================================
        // DOWNLOAD EXCEL
        // ==================================================

        $filename = "laporan-keuangan-{$fromDate}-sampai-{$toDate}.xlsx";

        return response()->streamDownload(
            static function () use ($spreadsheet): void {
                try {
                    $writer = new Xlsx($spreadsheet);
                    $writer->save('php://output');
                } finally {
                    $spreadsheet->disconnectWorksheets();
                }
            },
            $filename,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }

    /**
     * Mengatur tampilan sheet ringkasan.
     */
    private function styleSummarySheet(Worksheet $sheet): void
    {
        $forest = '174B2D';
        $cream = 'FFF9E8';
        $white = 'FFFFFF';
        $border = 'E5DFC9';
        $charcoal = '26332F';
        $muted = '64716B';

        $sheet->getDefaultRowDimension()->setRowHeight(25);

        $sheet->getColumnDimension('A')->setWidth(43);
        $sheet->getColumnDimension('B')->setWidth(34);

        // Judul
        $sheet->mergeCells('A1:B1');
        $sheet->getRowDimension(1)->setRowHeight(42);

        $sheet->getStyle('A1:B1')->applyFromArray([
            'font' => [
                'name' => 'Aptos Display',
                'bold' => true,
                'size' => 15,
                'color' => ['rgb' => $white],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => $forest],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
                'indent' => 1,
            ],
        ]);

        // Periode
        $sheet->getStyle('A2:B2')->applyFromArray([
            'font' => [
                'size' => 10,
                'color' => ['rgb' => $charcoal],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => $cream],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getStyle('A2')->getFont()->setBold(true);
        $sheet->getStyle('B2')->getFont()->setBold(true);

        // Jarak sebelum ringkasan
        $sheet->getRowDimension(3)->setRowHeight(12);

        // Ringkasan
        $sheet->getStyle('A4:B8')->applyFromArray([
            'font' => [
                'size' => 10,
                'color' => ['rgb' => $charcoal],
            ],
            'borders' => [
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => $border],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getStyle('A4:A8')->getFont()->setBold(true);

        // Format Rupiah
        $sheet->getStyle('B4:B8')->applyFromArray([
            'numberFormat' => [
                'formatCode' => '"Rp" #,##0;[Red]-"Rp" #,##0',
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Warna selang-seling
        foreach ([5, 7] as $row) {
            $sheet->getStyle("A{$row}:B{$row}")
                ->getFill()
                ->setFillType(Fill::FILL_SOLID);

            $sheet->getStyle("A{$row}:B{$row}")
                ->getFill()
                ->getStartColor()
                ->setRGB('F5F7F3');
        }

        // Total pemasukan
        $sheet->getStyle('A4:B4')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => $forest],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E8F1E9'],
            ],
        ]);

        // Selisih bersih
        $sheet->getStyle('A8:B8')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => $forest],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFF4CC'],
            ],
        ]);

        $sheet->getRowDimension(8)->setRowHeight(30);

        // Informasi pembuatan laporan
        $sheet->getRowDimension(9)->setRowHeight(12);

        $sheet->getStyle('A10:B10')->applyFromArray([
            'font' => [
                'size' => 9,
                'color' => ['rgb' => $muted],
            ],
            'borders' => [
                'top' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => $border],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->freezePane('A4');
    }

    /**
     * Mengatur tampilan tabel transaksi.
     */
    private function styleTableSheet(
        Worksheet $sheet,
        string $firstColumn,
        string $lastColumn,
        string $currencyColumn,
        int $lastRow
    ): void {
        $forest = '174B2D';
        $white = 'FFFFFF';
        $border = 'E5DFC9';

        $sheet->getDefaultRowDimension()->setRowHeight(24);
        $sheet->getRowDimension(1)->setRowHeight(34);

        $headerRange = "{$firstColumn}1:{$lastColumn}1";

        // Header tabel
        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 10,
                'color' => ['rgb' => $white],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => $forest],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);

        $sheet->freezePane('A2');

        if ($lastRow < 2) {
            return;
        }

        $dataRange = "{$firstColumn}2:{$lastColumn}{$lastRow}";

        // Isi tabel
        $sheet->getStyle($dataRange)->applyFromArray([
            'font' => [
                'size' => 10,
                'color' => ['rgb' => '26332F'],
            ],
            'borders' => [
                'bottom' => [
                    'borderStyle' => Border::BORDER_HAIR,
                    'color' => ['rgb' => $border],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Warna baris selang-seling
        for ($row = 3; $row <= $lastRow; $row += 2) {
            $sheet->getStyle("{$firstColumn}{$row}:{$lastColumn}{$row}")
                ->getFill()
                ->applyFromArray([
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F5F7F3'],
                ]);
        }

        // Format Rupiah
        $sheet->getStyle(
            "{$currencyColumn}2:{$currencyColumn}{$lastRow}"
        )->applyFromArray([
            'numberFormat' => [
                'formatCode' => '"Rp" #,##0;[Red]-"Rp" #,##0',
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Filter tabel
        $sheet->setAutoFilter($headerRange . ':' . $lastColumn . $lastRow);
    }

    /**
     * Memvalidasi periode laporan.
     *
     * @return array{from: string, to: string}
     */
    private function validatedPeriod(Request $request): array
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $fromDate = $filters['from']
            ?? (
                isset($filters['to'])
                    ? CarbonImmutable::parse($filters['to'])
                        ->startOfMonth()
                        ->toDateString()
                    : now()->startOfMonth()->toDateString()
            );

        $toDate = $filters['to']
            ?? ($filters['from'] ?? today()->toDateString());

        if ($fromDate > $toDate) {
            throw ValidationException::withMessages([
                'to' => 'Tanggal akhir tidak boleh sebelum tanggal mulai.',
            ]);
        }

        return [
            'from' => $fromDate,
            'to' => $toDate,
        ];
    }

    /**
     * Query pembayaran yang sudah memiliki tanggal pembayaran.
     */
    private function paymentsForPeriod(
        string $fromDate,
        string $toDate
    ): Builder {
        return Payment::query()
            ->with(['registration.ticket'])
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [
                CarbonImmutable::parse($fromDate)->startOfDay(),
                CarbonImmutable::parse($toDate)->endOfDay(),
            ]);
    }

    /**
     * Query catatan keuangan manual.
     */
    private function entriesForPeriod(
        string $fromDate,
        string $toDate
    ): Builder {
        return FinancialEntry::query()
            ->where('occurred_on', '>=', $fromDate)
            ->where(
                'occurred_on',
                '<',
                CarbonImmutable::parse($toDate)
                    ->addDay()
                    ->toDateString()
            );
    }

    /**
     * Menulis teks sebagai string agar tidak dianggap formula Excel.
     */
    private function writeText(
        Worksheet $sheet,
        string $cell,
        string $value
    ): void {
        $sheet->setCellValueExplicit(
            $cell,
            $value,
            DataType::TYPE_STRING
        );
    }
}
