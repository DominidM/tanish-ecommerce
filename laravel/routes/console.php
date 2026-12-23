<?php

use App\Services\QuoteService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('quotes:mark-abandoned', function (): void {
    $count = app(QuoteService::class)->markAbandoned();
    $this->info("Cotizaciones marcadas como abandonadas: {$count}");
})->purpose('Marca como abandonadas las cotizaciones sin actividad reciente');

Schedule::command('quotes:mark-abandoned')
    ->hourly()
    ->withoutOverlapping();
