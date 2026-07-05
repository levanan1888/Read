<?php

namespace App\Services\Crawler;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SourceDiscoveryService
{
    private const CACHE_TTL_SECONDS = 600;

    public function discover(): array
    {
        return Cache::remember('crawler.discovered_sources', self::CACHE_TTL_SECONDS, function () {
            $sources = [];

            foreach ($this->feedsByTopic() as $topic => $feeds) {
                foreach ($feeds as $feed) {
                    foreach ($this->parseFeed($feed['feed_url']) as $item) {
                        $sources[] = [
                            'topic' => $topic,
                            'source' => $feed['name'],
                            'title' => $item['title'],
                            'url' => $item['url'],
                            'published_at' => $item['published_at'],
                        ];
                    }
                }
            }

            usort($sources, fn (array $left, array $right) => strcmp($right['published_at'] ?? '', $left['published_at'] ?? ''));

            return array_slice($sources, 0, 24);
        });
    }

    public function feedsByTopic(): array
    {
        return [
            'tech' => [
                ['name' => 'The Verge', 'feed_url' => 'https://www.theverge.com/rss/index.xml'],
                ['name' => 'TechCrunch', 'feed_url' => 'https://techcrunch.com/feed/'],
                ['name' => 'Ars Technica', 'feed_url' => 'https://feeds.arstechnica.com/arstechnica/index'],
                ['name' => 'VnExpress Số Hóa', 'feed_url' => 'https://vnexpress.net/rss/so-hoa.rss'],
                ['name' => 'GenK', 'feed_url' => 'https://genk.vn/rss/home.rss'],
            ],
            'anime' => [
                ['name' => 'Anime News Network', 'feed_url' => 'https://www.animenewsnetwork.com/all/rss.xml?ann-edition=vn'],
                ['name' => 'Crunchyroll News', 'feed_url' => 'https://www.crunchyroll.com/newsrss'],
                ['name' => 'Manga.Tokyo', 'feed_url' => 'https://manga.tokyo/feed/'],
            ],
        ];
    }

    private function parseFeed(string $feedUrl): array
    {
        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; WebBlogCrawler/1.0)',
                    'Accept' => 'application/rss+xml, application/xml, text/xml;q=0.9, */*;q=0.8',
                ])
                ->get($feedUrl);

            if (! $response->successful()) {
                return [];
            }

            $xml = @simplexml_load_string($response->body(), 'SimpleXMLElement', LIBXML_NOCDATA);
            if (! $xml) {
                return [];
            }

            $items = [];

            if (isset($xml->channel->item)) {
                foreach ($xml->channel->item as $item) {
                    $items[] = [
                        'title' => trim((string) $item->title),
                        'url' => trim((string) $item->link),
                        'published_at' => $this->normalizeDate((string) ($item->pubDate ?? '')),
                    ];
                }
            } elseif (isset($xml->entry)) {
                foreach ($xml->entry as $item) {
                    $link = '';
                    foreach ($item->link as $linkNode) {
                        if ((string) ($linkNode['rel'] ?? '') !== 'alternate') {
                            continue;
                        }
                        $link = (string) $linkNode['href'];
                        break;
                    }

                    $items[] = [
                        'title' => trim((string) $item->title),
                        'url' => trim($link),
                        'published_at' => $this->normalizeDate((string) ($item->updated ?? $item->published ?? '')),
                    ];
                }
            }

            return array_values(array_filter($items, fn (array $item) => filled($item['title']) && filled($item['url'])));
        } catch (\Throwable) {
            return [];
        }
    }

    private function normalizeDate(string $value): string
    {
        $timestamp = strtotime($value);

        return $timestamp ? date('c', $timestamp) : '';
    }
}
