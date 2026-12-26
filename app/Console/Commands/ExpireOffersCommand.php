<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\OrderRoutingService;
use Illuminate\Console\Command;

class ExpireOffersCommand extends Command
{
    protected $signature = 'yajasa:expire-offers';

    protected $description = 'Kedaluwarsakan penawaran mitra yang melewati batas waktu dan rotasi otomatis ke kandidat berikutnya.';

    public function handle(OrderRoutingService $routingService): int
    {
        $summary = $routingService->expireOffers();

        $this->info(sprintf(
            'Selesai: %d kedaluwarsa, %d dirotasi, %d kandidat habis.',
            $summary['expired'],
            $summary['rotated'],
            $summary['exhausted'],
        ));

        return self::SUCCESS;
    }
}
