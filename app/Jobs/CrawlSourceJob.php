<?php

namespace App\Jobs;

use App\Models\Category;
use App\Models\Post;
use App\Services\Crawler\ArticleCrawlerService;
use App\Services\Crawler\OpenAIModerationService;
use App\Services\Crawler\TranslationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use Throwable;

class CrawlSourceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public string $url,
        public string $topic,
        public string $sourceName,
    ) {
    }

    public function handle(
        ArticleCrawlerService $articleCrawlerService,
        OpenAIModerationService $moderationService,
        TranslationService $translationService,
    ): void
    {
        if (Post::query()->where('source_url', $this->url)->exists()) {
            return;
        }

        $html = $articleCrawlerService->fetchUrl($this->url);
        if (blank($html)) {
            return;
        }

        $parsed = $articleCrawlerService->parseHtml($html, $this->url);
        if (! $articleCrawlerService->hasMeaningfulContent($parsed)) {
            return;
        }

        $moderation = $moderationService->moderate([
            'title' => $parsed['title'],
            'summary' => $parsed['summary'],
            'content' => $parsed['content'],
            'source_url' => $this->url,
        ]);

        if (! $moderation['approved']) {
            return;
        }

        $parsed = $translationService->translate($parsed);
        if (! $articleCrawlerService->hasMeaningfulContent($parsed)) {
            return;
        }

        $categoryId = $this->resolveCategoryId();
        if (! $categoryId) {
            return;
        }

        $slug = Str::slug($parsed['title']);
        $baseSlug = $slug;
        $index = 1;
        while (Post::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $index++;
        }

        Post::create([
            'title' => $parsed['title'],
            'slug' => $slug,
            'category_id' => $categoryId,
            'summary' => $parsed['summary'],
            'content' => $parsed['content'],
            'image' => $parsed['image'] ?: 'https://images.unsplash.com/photo-1547082299-de196ea013d6?auto=format&fit=crop&w=800&q=80',
            'date' => now()->toDateString(),
            'read_time' => $parsed['read_time'],
            'author' => $this->sourceName,
            'featured' => false,
            'post_type' => Post::TYPE_CRAWLED,
            'source_url' => $this->url,
        ]);
    }

    private function resolveCategoryId(): ?int
    {
        $keywords = match ($this->topic) {
            'anime' => ['anime', 'manga', 'game'],
            default => ['tech', 'technology', 'công nghệ', 'cong nghe'],
        };

        $query = Category::query();
        foreach ($keywords as $keyword) {
            $category = (clone $query)
                ->where('slug', 'like', '%' . $keyword . '%')
                ->orWhere('name', 'like', '%' . $keyword . '%')
                ->first();
            if ($category) {
                return $category->id;
            }
        }

        $defaultCategory = Category::query()->orderBy('id')->first();
        if ($defaultCategory) {
            return $defaultCategory->id;
        }

        return Category::query()->create([
            'slug' => $this->topic === 'anime' ? 'anime-review' : 'technology',
            'name' => $this->topic === 'anime' ? 'Anime Review' : 'Technology',
            'icon' => $this->topic === 'anime' ? 'tv' : 'code',
            'color' => $this->topic === 'anime' ? 'bg-sakura-100 text-sakura-700' : 'bg-peach-100 text-peach-700',
            'raw_color' => $this->topic === 'anime' ? '#FDA4AF' : '#FDBA74',
            'description' => $this->topic === 'anime' ? 'Bài viết anime được crawl tự động.' : 'Bài viết công nghệ được crawl tự động.',
        ])->id;
    }
}

