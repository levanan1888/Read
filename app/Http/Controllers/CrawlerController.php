<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Services\Crawler\ArticleCrawlerService;
use App\Services\Crawler\OpenAIModerationService;
use App\Services\Crawler\TranslationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Throwable;

class CrawlerController extends Controller
{
    public function __construct(
        private readonly ArticleCrawlerService $articleCrawlerService,
        private readonly OpenAIModerationService $moderationService,
        private readonly TranslationService $translationService,
    ) {
    }

    public function index()
    {
        return view('admin.crawler.index', [
            'sources' => app(\App\Services\Crawler\SourceDiscoveryService::class)->discover(),
            'feedsByTopic' => app(\App\Services\Crawler\SourceDiscoveryService::class)->feedsByTopic(),
            'categories' => Category::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    public function fetch(Request $request)
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
        ]);

        try {
            $html = $this->articleCrawlerService->fetchUrl($validated['url']);
            if (blank($html)) {
                return back()->withErrors(['url' => 'Không thể tải trang này. Vui lòng thử nguồn khác.'])->withInput();
            }

            $parsed = $this->articleCrawlerService->parseHtml($html, $validated['url']);
            if (! $this->articleCrawlerService->hasMeaningfulContent($parsed)) {
                return back()->withErrors(['url' => 'Không crawl được nội dung đủ tốt từ trang này.'])->withInput();
            }

            $moderation = $this->moderationService->moderate([
                'title' => $parsed['title'],
                'summary' => $parsed['summary'],
                'content' => $parsed['content'],
                'source_url' => $validated['url'],
            ]);

            if (! $moderation['approved']) {
                return back()->withErrors(['url' => 'Bài viết bị từ chối bởi bộ lọc nội dung: ' . $moderation['reason']])->withInput();
            }

            $parsed = $this->translationService->translate($parsed);
            if (! $this->articleCrawlerService->hasMeaningfulContent($parsed)) {
                return back()->withErrors(['url' => 'Nội dung sau dịch không đủ tốt để đăng.'])->withInput();
            }

            $parsed['moderation_reason'] = $moderation['reason'];

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'url' => $validated['url'],
                        'title' => $parsed['title'],
                        'summary' => $parsed['summary'],
                        'content' => $parsed['content'],
                        'image' => $parsed['image'],
                        'word_count' => $parsed['word_count'],
                        'read_time' => $parsed['read_time'],
                        'moderation_reason' => $parsed['moderation_reason'] ?? '',
                    ],
                ]);
            }

            return view('admin.crawler.preview', [
                'parsed' => $parsed,
                'url' => $validated['url'],
                'categories' => Category::query()->orderBy('name')->get(),
                'tags' => Tag::query()->orderBy('name')->get(),
            ]);
        } catch (Throwable $throwable) {
            report($throwable);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lỗi khi tải hoặc kiểm duyệt nguồn: ' . $throwable->getMessage(),
                ], 422);
            }

            return back()->withErrors(['url' => 'Lỗi khi tải hoặc kiểm duyệt nguồn: ' . $throwable->getMessage()])->withInput();
        }
    }

    public function import(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'summary' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'image' => ['nullable', 'url', 'max:2048'],
            'source_url' => ['nullable', 'url', 'max:2048'],
            'author' => ['required', 'string', 'max:100'],
            'date' => ['required', 'date'],
            'read_time' => ['required', 'string', 'max:50'],
        ]);

        if (Str::contains($validated['content'], 'Không thể trích xuất nội dung từ trang này')) {
            return back()->withErrors(['content' => 'Nội dung crawl không đủ tốt, hệ thống đã chặn tạo bài.'])->withInput();
        }

        $slug = Str::slug($validated['title']);
        $baseSlug = $slug;
        $index = 1;

        while (Post::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $index++;
        }

        $post = Post::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category_id' => $validated['category_id'],
            'summary' => $validated['summary'],
            'content' => $validated['content'],
            'image' => $validated['image'] ?? 'https://images.unsplash.com/photo-1547082299-de196ea013d6?auto=format&fit=crop&w=800&q=80',
            'date' => $validated['date'],
            'read_time' => $validated['read_time'],
            'author' => $validated['author'],
            'featured' => $request->boolean('featured'),
            'post_type' => Post::TYPE_CRAWLED,
            'source_url' => $validated['source_url'] ?? null,
        ]);

        $post->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.posts.edit', $post->id)
            ->with('success', 'Đã nhập bài viết thành công.');
    }
}
