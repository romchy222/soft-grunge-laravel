<?php

use App\Jobs\SyncMoySkladCatalogJob;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new SyncMoySkladCatalogJob)->everyFiveMinutes();
