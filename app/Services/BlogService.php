<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Tag;
use App\Models\Post;
use App\Models\Comment;

class BlogService
{
    private static $quotes = [
        "Cuộc sống giống như một ly trà ấm, đôi khi đắng nhẹ nhưng hậu vị sẽ ngọt ngào khôn nguôi.",
        "Đừng vội vã. Đến cả những đóa hoa anh đào rực rỡ nhất cũng cần thời gian ngủ đông trước khi bung nở dưới nắng ấm.",
        "Phép thuật thực sự không nằm ở những câu chú ngữ to tát, mà nằm ở cách bạn trân trọng từng khoảnh khắc bình yên bé nhỏ.",
        "Cứ gõ code và mỉm cười. Mọi bug trên đời rồi cũng sẽ được giải quyết sau một tách trà ấm thôi!",
        "Chúng ta là những viên ngọc thô. Nỗ lực mài giũa mỗi ngày chính là cách ta tự yêu thương chính mình."
    ];

    private static $gallery = [
        ['title' => 'Chiều bình yên ở Kamakura', 'url' => 'https://images.unsplash.com/photo-1503899036084-c55cdd92da26?auto=format&fit=crop&w=800&q=80', 'desc' => 'Nắng nhuộm vàng đường ray xe điện ven biển.'],
        ['title' => 'Tách Matcha chiều mưa', 'url' => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?auto=format&fit=crop&w=800&q=80', 'desc' => 'Góc nhỏ ấm cúng trong quán cà phê gỗ.'],
        ['title' => 'Mèo lười sưởi nắng', 'url' => 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=800&q=80', 'desc' => 'Em mèo mướp ngủ quên bên hiên nhà Ghibli.'],
        ['title' => 'Hoa anh đào nở rộ', 'url' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=800&q=80', 'desc' => 'Sắc hồng lãng mạn phủ dọc con kênh nhỏ.'],
        ['title' => 'Bàn làm việc đêm muộn', 'url' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=80', 'desc' => 'Chỉ có ánh đèn ấm và tiếng lofi nhẹ trôi.'],
        ['title' => 'Cửa hàng manga cũ', 'url' => 'https://images.unsplash.com/photo-1560942485-b2a11cc13456?auto=format&fit=crop&w=800&q=80', 'desc' => 'Nơi cất giữ những kho báu tuổi thơ đầy sắc màu.'],
    ];

    public static function getCategories()
    {
        return Category::all()->toArray();
    }

    public static function getCategory($slug)
    {
        $category = Category::where('slug', $slug)->first();
        return $category ? $category->toArray() : null;
    }

    public static function getTags()
    {
        return Tag::all()->toArray();
    }

    public static function getTag($slug)
    {
        $tag = Tag::where('slug', $slug)->first();
        return $tag ? $tag->toArray() : null;
    }

    public static function getPosts()
    {
        return Post::with(['category', 'tags'])
            ->orderBy('date', 'desc')
            ->get()
            ->map(function ($post) {
                // Convert tags relationship to array of string slugs to maintain compatibility with view templates
                $tagSlugs = $post->tags->pluck('slug')->toArray();
                $post->tags_relation = $post->tags;
                $post->tags = $tagSlugs;
                $post->category_slug = $post->category?->slug;
                return $post;
            });
    }

    public static function getFeaturedPosts()
    {
        return self::getPosts()->filter(fn($p) => $p->featured);
    }

    public static function getLatestPosts($limit = 5)
    {
        return self::getPosts()->take($limit);
    }

    public static function getPostsByCategory($categorySlug)
    {
        return self::getPosts()->filter(fn($p) => $p->category_slug === $categorySlug);
    }

    public static function getPostsByTag($tagSlug)
    {
        return self::getPosts()->filter(fn($p) => in_array($tagSlug, $p->tags));
    }

    public static function getPost($slug)
    {
        return self::getPosts()->firstWhere('slug', $slug);
    }

    public static function getRelatedPosts($currentPost, $limit = 3)
    {
        return self::getPosts()
            ->filter(fn($p) => $p->slug !== $currentPost->slug && ($p->category_slug === $currentPost->category_slug || count(array_intersect($p->tags, $currentPost->tags)) > 0))
            ->take($limit);
    }

    public static function searchPosts($query, $category = null, $tag = null)
    {
        $posts = self::getPosts();

        if ($query) {
            $query = mb_strtolower($query);
            $posts = $posts->filter(function ($p) use ($query) {
                return mb_strpos(mb_strtolower($p->title), $query) !== false ||
                       mb_strpos(mb_strtolower($p->summary), $query) !== false ||
                       mb_strpos(mb_strtolower($p->content), $query) !== false;
            });
        }

        if ($category) {
            $posts = $posts->filter(fn($p) => $p->category_slug === $category);
        }

        if ($tag) {
            $posts = $posts->filter(fn($p) => in_array($tag, $p->tags));
        }

        return $posts;
    }

    public static function getGallery()
    {
        return self::$gallery;
    }

    public static function getRandomQuote()
    {
        return self::$quotes[array_rand(self::$quotes)];
    }

    public static function getCommentsForPost($postId)
    {
        return Comment::where('post_id', $postId)
            ->where('approved', true)
            ->whereNull('parent_id')
            ->with(['replies' => function($q) {
                $q->where('approved', true)->orderBy('created_at', 'asc');
            }])
            ->orderBy('created_at', 'asc')
            ->get();
    }
}
