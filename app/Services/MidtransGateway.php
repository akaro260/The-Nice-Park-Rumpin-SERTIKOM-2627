<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use RuntimeException;

class MidtransGateway
{
    /**
     * Membuat transaksi Snap menggunakan Server Key Write.
     */
    public function createSnapTransaction(array $parameters): object
    {
        $this->configure('server_key');

        return Snap::createTransaction($parameters);
    }

    /**
     * Mengambil status transaksi menggunakan Server Key Read.
     */
    public function transactionStatus(string $orderId): object
    {
        $this->configure('read_server_key');

        return Transaction::status($orderId);
    }

    /**
     * Memverifikasi Signature Key dari notifikasi Midtrans.
     */
    public function verifyNotificationSignature(array $notification): bool
    {
        $signatureKey = config('services.midtrans.signature_key');
        $orderId = $notification['order_id'] ?? null;
        $statusCode = $notification['status_code'] ?? null;
        $grossAmount = $notification['gross_amount'] ?? null;
        $receivedSignature = $notification['signature_key'] ?? null;

        if (
            ! is_string($signatureKey) ||
            $signatureKey === '' ||
            ! is_string($orderId) ||
            ! is_string($statusCode) ||
            ! is_string($grossAmount) ||
            ! is_string($receivedSignature)
        ) {
            return false;
        }

        $expectedSignature = hash(
            'sha512',
            $orderId.$statusCode.$grossAmount.$signatureKey
        );

        return hash_equals($expectedSignature, $receivedSignature);
    }

    /**
     * Mengatur Server Key berdasarkan jenis operasi.
     */
    private function configure(string $keyName): void
    {
        $serverKey = config("services.midtrans.{$keyName}");
        $isProduction = (bool) config(
            'services.midtrans.is_production',
            false
        );

        $expectedPrefix = $isProduction
            ? 'Mid-server-'
            : 'SB-Mid-server-';

        if (
            ! is_string($serverKey) ||
            ! str_starts_with($serverKey, $expectedPrefix)
        ) {
            throw new RuntimeException(
                "Server Key Midtrans ({$keyName}) tidak sesuai dengan environment."
            );
        }

        Config::$serverKey = $serverKey;
        Config::$isProduction = $isProduction;
    }
}
