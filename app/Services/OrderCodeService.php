<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use Carbon\CarbonInterface;
use RuntimeException;

class OrderCodeService
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    /**
     * Menghasilkan kode tiket unik berformat YJ-YYYYMMDD-XXXX.
     */
    public function generate(?CarbonInterface $date = null, int $maxAttempts = 20): string
    {
        $prefix = 'YJ-'.($date ?? now('Asia/Jakarta'))->format('Ymd').'-';
        $alphabetLength = strlen(self::ALPHABET);

        for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
            $suffix = '';
            for ($i = 0; $i < 4; $i++) {
                $suffix .= self::ALPHABET[random_int(0, $alphabetLength - 1)];
            }

            $code = $prefix.$suffix;

            if (! Order::query()->where('ticket_code', $code)->exists()) {
                return $code;
            }
        }

        throw new RuntimeException('Gagal menghasilkan kode tiket unik setelah beberapa percobaan.');
    }
}
