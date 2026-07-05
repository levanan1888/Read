{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" 
     xmlns:content="http://purl.org/rss/1.0/modules/content/" 
     xmlns:wfw="http://wellformedweb.org/CommentAPI/" 
     xmlns:dc="http://purl.org/dc/elements/1.1/" 
     xmlns:atom="http://www.w3.org/2005/Atom" 
     xmlns:sy="http://purl.org/rss/1.0/modules/syndication/" 
     xmlns:slash="http://purl.org/rss/1.0/modules/slash/">
    <channel>
        <title>Hana's Corner | Anime Cozy Blog</title>
        <atom:link href="{{ route('blog.feed') }}" rel="self" type="application/rss+xml" />
        <link>{{ route('blog.home') }}</link>
        <description>Góc nhỏ của Hana - Nơi chia sẻ về lập trình frontend, cảm nhận anime chữa lành và những mẩu chuyện cozy life ngọt ngào.</description>
        <lastBuildDate>{{ date('D, d M Y H:i:s O') }}</lastBuildDate>
        <language>vi</language>
        <sy:updatePeriod>hourly</sy:updatePeriod>
        <sy:updateFrequency>1</sy:updateFrequency>

        @foreach($posts as $post)
        <item>
            <title>{{ $post->title }}</title>
            <link>{{ route('blog.post', $post->slug) }}</link>
            <dc:creator><![CDATA[{{ $post->author }}]]></dc:creator>
            <pubDate>{{ date('D, d M Y H:i:s O', strtotime($post->date)) }}</pubDate>
            <category><![CDATA[{{ $post->category['name'] }}]]></category>
            <guid isPermaLink="false">{{ route('blog.post', $post->slug) }}</guid>
            <description><![CDATA[{{ $post->summary }}]]></description>
            <content:encoded><![CDATA[{!! $post->content !!}]]></content:encoded>
        </item>
        @endforeach
    </channel>
</rss>
