{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('blog.home') }}</loc>
        <lastmod>{{ $lastModified }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ route('blog.categories') }}</loc>
        <lastmod>{{ $lastModified }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('blog.contact') }}</loc>
        <lastmod>{{ $lastModified }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.5</priority>
    </url>

    @foreach($categories as $category)
    <url>
        <loc>{{ route('blog.category', $category['slug']) }}</loc>
        <lastmod>{{ $lastModified }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

    @foreach($tags as $tag)
    <url>
        <loc>{{ route('blog.tag', $tag['slug']) }}</loc>
        <lastmod>{{ $lastModified }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
    @endforeach

    @foreach($posts as $post)
    <url>
        <loc>{{ route('blog.post', $post->slug) }}</loc>
        <lastmod>{{ optional($post->updated_at ?? $post->created_at)->format('Y-m-d') ?? $lastModified }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
    @endforeach
</urlset>
