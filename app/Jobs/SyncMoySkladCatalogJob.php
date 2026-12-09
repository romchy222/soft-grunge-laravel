<?php

namespace App\Jobs;

use App\Services\MoySkladService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncMoySkladCatalogJob implements ShouldQueue
{
    use Queueable;

    public function handle(MoySkladService $moysklad): void
    {
        $moysklad->syncCatalog();
    }
}
