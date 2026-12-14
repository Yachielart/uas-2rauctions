<?php

use App\Models\Auction;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Menyelesaikan lelang yang sudah berakhir secara otomatis
Schedule::call(function () {
    Auction::settleExpired();
})->name('auction-settlement')->everyFiveSeconds();