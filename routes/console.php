<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\CrawlSourceJob;
use App\Services\Crawler\SourceDiscoveryService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('crawler:run', function () {
    $service = app(SourceDiscoveryService::class);

    foreach ($service->discover() as $source) {
        CrawlSourceJob::dispatch($source['url'], $source['topic'], $source['source']);
    }

    $this->info('Đã đẩy các nguồn crawl vào queue.');
})->purpose('Queue crawls for tech and anime sources');

Schedule::command('crawler:run')->hourly();
