<?php

namespace App\Console;

use App\Jobs\CrawlSourceJob;
use App\Services\Crawler\SourceDiscoveryService;
use Illuminate\Console\Command;

class CrawlSourcesCommand extends Command
{
    protected $signature = 'crawler:run';
    protected $description = 'Crawl sources for tech and anime and queue them for moderation/import';

    public function handle(SourceDiscoveryService $sourceDiscoveryService): int
    {
        foreach ($sourceDiscoveryService->discover() as $source) {
            CrawlSourceJob::dispatch(
                $source['url'],
                $source['topic'],
                $source['source']
            );
        }

        $this->info('Đã đẩy các nguồn crawl vào queue.');

        return self::SUCCESS;
    }
}
