<?php

namespace App\Http\Controllers;

use App\Services\BlogService;
use App\Models\Contact;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class BlogController extends Controller
{
    public function index()
    {
        $featured = BlogService::getFeaturedPosts();
        $posts = BlogService::getLatestPosts(6);
        $categories = BlogService::getCategories();
        $tags = collect(BlogService::getTags())->take(8);
        $gallery = collect(BlogService::getGallery())->take(6);
        $quote = BlogService::getRandomQuote();

        return view('blog.home', compact('featured', 'posts', 'categories', 'tags', 'gallery', 'quote'));
    }

    public function post($slug)
    {
        $post = BlogService::getPost($slug);
        if (!$post) {
            abort(404);
        }

        $post->content = html_entity_decode((string) $post->content, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $related = BlogService::getRelatedPosts($post, 3);
        $comments = BlogService::getCommentsForPost($post->id);
        $quote = BlogService::getRandomQuote();
        $tags = BlogService::getTags();

        // Calculate simple headings for table of contents
        preg_match_all('/<h3[^>]*>(.*?)<\/h3>/i', $post->content, $matches);
        $headings = $matches[1] ?? [];

        // Modify content to inject IDs to h3 tags for TOC anchors
        $content = $post->content;
        foreach ($headings as $index => $heading) {
            $id = 'heading-' . ($index + 1);
            $content = preg_replace(
                '/<h3([^>]*)>' . preg_quote($heading, '/') . '<\/h3>/i',
                '<h3$1 id="' . $id . '">' . $heading . '</h3>',
                $content,
                1
            );
        }
        $post->content = $content;

        // Next and previous posts
        $allPosts = BlogService::getPosts()->values();
        $currentIndex = $allPosts->search(fn($p) => $p->slug === $post->slug);
        $prevPost = ($currentIndex !== false && $currentIndex > 0) ? $allPosts[$currentIndex - 1] : null;
        $nextPost = ($currentIndex !== false && $currentIndex < $allPosts->count() - 1) ? $allPosts[$currentIndex + 1] : null;

        return view('blog.post', compact('post', 'related', 'comments', 'headings', 'quote', 'tags', 'prevPost', 'nextPost'));
    }

    public function categories(Request $request)
    {
        $categories = BlogService::getCategories();
        // Count posts per category
        foreach ($categories as &$cat) {
            $cat['posts_count'] = BlogService::getPostsByCategory($cat['slug'])->count();
        }
        unset($cat);

        $selectedCategory = $request->query('category', 'all');
        $searchQuery = $request->query('search');

        $filterCategory = ($selectedCategory === 'all') ? null : $selectedCategory;
        $posts = BlogService::searchPosts($searchQuery, $filterCategory);

        return view('blog.categories', compact('categories', 'posts', 'selectedCategory', 'searchQuery'));
    }

    public function category($slug)
    {
        $category = BlogService::getCategory($slug);
        if (!$category) {
            abort(404);
        }

        $posts = BlogService::getPostsByCategory($slug)->paginate(6); // We will manually simulate pagination in blade
        $allPosts = BlogService::getPostsByCategory($slug);

        return view('blog.category', compact('category', 'allPosts'));
    }

    public function tag($slug)
    {
        $tag = BlogService::getTag($slug);
        if (!$tag) {
            abort(404);
        }

        $posts = BlogService::getPostsByTag($slug);

        return view('blog.tag', compact('tag', 'posts'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $cat = $request->input('category');
        $tag = $request->input('tag');

        $posts = BlogService::searchPosts($query, $cat, $tag);
        $categories = BlogService::getCategories();
        
        // Count posts per category to avoid Undefined array key error in view
        foreach ($categories as &$category) {
            $category['posts_count'] = BlogService::getPostsByCategory($category['slug'])->count();
        }
        unset($category);

        $tags = BlogService::getTags();

        return view('blog.search', compact('posts', 'query', 'cat', 'tag', 'categories', 'tags'));
    }


    public function contact()
    {
        return view('blog.contact');
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'message' => 'required|string|min:10',
        ]);

        Contact::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'message' => $request->input('message'),
        ]);

        return redirect()->route('blog.contact')->with('success', '🌸 Cảm ơn tin nhắn ngọt ngào của bạn! Hana sẽ phản hồi lại bạn qua email sớm nhất có thể nhé!');
    }

    public function submitComment(Request $request, $slug)
    {
        $post = BlogService::getPost($slug);
        if (!$post) {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'content' => 'required|string|min:3',
        ]);

        $avatars = ['??', '??', '??', '??', '??', '??', '??', '??'];
        $randomAvatar = $avatars[array_rand($avatars)];

        Comment::create([
            'post_id' => $post->id,
            'author' => $request->input('name'),
            'email' => $request->input('email'),
            'content' => $request->input('content'),
            'avatar' => $randomAvatar,
            'approved' => false,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'C?m on b?n! B�nh lu?n d� du?c g?i v� dang ch? duy?t.',
            ]);
        }

        return redirect()->route('blog.post', $slug)->with('comment_success', 'C?m on b?n! B�nh lu?n d? thuong c?a b?n d� du?c g?i v� dang ch? duy?t d? hi?n th? nha ??!');
    }

    public function sitemap()
    {
        $posts = BlogService::getPosts();
        $categories = BlogService::getCategories();
        $tags = BlogService::getTags();
        $lastModified = now()->format('Y-m-d');

        if ($posts->isNotEmpty()) {
            $latestPost = $posts->sortByDesc(fn ($post) => $post->updated_at ?? $post->created_at)->first();
            $lastModified = optional($latestPost->updated_at ?? $latestPost->created_at)->format('Y-m-d') ?? $lastModified;
        }

        $content = view('blog.sitemap', [
            'posts' => $posts,
            'categories' => $categories,
            'tags' => $tags,
            'lastModified' => $lastModified,
        ])->render();

        return Response::make($content, 200, [
            'Content-Type' => 'application/xml',
            'X-Robots-Tag' => 'noindex, follow',
        ]);
    }

    public function feed()
    {
        $posts = BlogService::getLatestPosts(10);
        $content = view('blog.rss', compact('posts'))->render();

        return Response::make($content, 200, [
            'Content-Type' => 'application/rss+xml; charset=utf-8'
        ]);
    }
}

