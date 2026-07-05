<?php

namespace App\Services\Crawler;

use Illuminate\Support\Str;

class ArticleCrawlerService
{
    private array $blockedPhrases = [
        'ad blocker',
        'adblock',
        'subscriber',
        'subscribe',
        'support ann without any ads',
        'you\'re using an ad blocker',
        'already a subscriber',
        'maybe later',
        'quảng cáo',
        'đăng ký',
        'subscriber only',
        'members only',
    ];

    public function fetchUrl(string $url): ?string
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => implode("\r\n", [
                    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                    'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                    'Accept-Language: vi,en-US;q=0.9,en;q=0.8',
                    'Accept-Encoding: identity',
                    'Connection: close',
                ]),
                'timeout' => 15,
                'follow_location' => true,
                'max_redirects' => 5,
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]);

        $html = @file_get_contents($url, false, $context);

        return $html ?: null;
    }

    public function parseHtml(string $html, string $baseUrl): array
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);

        $title = $this->extractMeta($xpath, "//meta[@property='og:title']/@content")
            ?: $this->extractNodeText($xpath, '//title')
            ?: $this->extractNodeText($xpath, '//h1')
            ?: 'Không tìm thấy tiêu đề';

        $summary = $this->extractMeta($xpath, "//meta[@property='og:description']/@content")
            ?: $this->extractMeta($xpath, "//meta[@name='description']/@content")
            ?: '';

        $image = $this->extractMeta($xpath, "//meta[@property='og:image']/@content");
        if ($image && ! str_starts_with($image, 'http')) {
            $image = rtrim($this->getBaseOrigin($baseUrl), '/') . '/' . ltrim($image, '/');
        }

        $content = $this->extractContentBySelectors($xpath);
        if (strlen(strip_tags($content)) < 100) {
            $content = $this->fallbackParagraphs($xpath);
        }

        if (blank($summary) && filled($content)) {
            $summary = Str::limit(strip_tags($content), 300);
        }

        $wordCount = str_word_count(strip_tags($content));
        $readTime = max(1, (int) ceil($wordCount / 200)) . ' phút đọc';

        return [
            'title' => $title,
            'summary' => Str::limit($summary, 500),
            'content' => $content ?: '<p>Không thể trích xuất nội dung từ trang này.</p>',
            'image' => $image,
            'word_count' => $wordCount,
            'read_time' => $readTime,
        ];
    }

    public function hasMeaningfulContent(array $parsed): bool
    {
        $content = trim(strip_tags($parsed['content'] ?? ''));
        $summary = trim(strip_tags($parsed['summary'] ?? ''));
        $title = trim((string) ($parsed['title'] ?? ''));
        $haystack = mb_strtolower($title . ' ' . $summary . ' ' . $content);

        if ($title === '' || $content === '') {
            return false;
        }

        foreach ($this->blockedPhrases as $phrase) {
            if (Str::contains($haystack, $phrase)) {
                return false;
            }
        }

        if (Str::contains($content, 'Không thể trích xuất nội dung') || Str::contains($summary, 'Không thể trích xuất')) {
            return false;
        }

        return mb_strlen($content) >= 300;
    }

    private function extractContentBySelectors(\DOMXPath $xpath): string
    {
        $selectors = [
            '//article',
            '//*[@class="post-content"]',
            '//*[@class="entry-content"]',
            '//*[@class="article-content"]',
            '//*[@class="content"]',
            '//*[@itemprop="articleBody"]',
            '//main',
            '//div[@class="post-body"]',
            '//*[contains(@class,"article-body")]',
            '//*[contains(@class,"post-detail")]',
        ];

        foreach ($selectors as $selector) {
            $nodes = $xpath->query($selector);
            if ($nodes && $nodes->length > 0) {
                $node = $nodes->item(0);
                $this->cleanNode($node);
                $this->pruneBlockedText($node);

                return $this->extractContent($node);
            }
        }

        return '';
    }

    private function cleanNode(\DOMNode $node): void
    {
        $removeTagNames = ['script', 'style', 'nav', 'footer', 'aside', 'noscript', 'iframe', 'form', 'button', 'input'];
        foreach ($removeTagNames as $tagName) {
            $elements = $node->getElementsByTagName($tagName);
            $toRemove = [];
            foreach ($elements as $element) {
                $toRemove[] = $element;
            }
            foreach ($toRemove as $element) {
                $element->parentNode?->removeChild($element);
            }
        }
    }

    private function pruneBlockedText(\DOMNode $node): void
    {
        $document = $node instanceof \DOMDocument ? $node : $node->ownerDocument;
        if (! $document) {
            return;
        }

        $xpath = new \DOMXPath($document);
        $candidates = $xpath->query('.//*[self::p or self::div or self::span or self::section][contains(translate(normalize-space(.), "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz"), "ad blocker") or contains(translate(normalize-space(.), "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz"), "subscribe") or contains(translate(normalize-space(.), "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz"), "advertisement") or contains(translate(normalize-space(.), "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz"), "maybe later")]');
        if (! $candidates) {
            return;
        }

        $toRemove = [];
        foreach ($candidates as $candidate) {
            $toRemove[] = $candidate;
        }

        foreach ($toRemove as $candidate) {
            $candidate->parentNode?->removeChild($candidate);
        }
    }

    private function fallbackParagraphs(\DOMXPath $xpath): string
    {
        $paragraphs = $xpath->query('//body//p[string-length(normalize-space()) > 30]');
        $parts = [];

        if ($paragraphs) {
            foreach ($paragraphs as $paragraph) {
                $text = trim($paragraph->textContent);
                $lower = mb_strtolower($text);
                if ($text === '' || $this->containsBlockedPhrase($lower)) {
                    continue;
                }
                if (strlen($text) > 30) {
                    $parts[] = '<p>' . e($text) . '</p>';
                }
            }
        }

        return implode("\n\n", $parts);
    }

    private function containsBlockedPhrase(string $text): bool
    {
        foreach ($this->blockedPhrases as $phrase) {
            if (Str::contains($text, $phrase)) {
                return true;
            }
        }

        return false;
    }

    private function extractContent(\DOMNode $node): string
    {
        $html = '';
        $allowedTags = ['p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'ul', 'ol', 'li', 'blockquote', 'pre', 'code', 'strong', 'em', 'a', 'img'];

        foreach ($node->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                $text = trim($child->textContent);
                if ($text !== '' && ! $this->containsBlockedPhrase(mb_strtolower($text))) {
                    $html .= '<p>' . e($text) . '</p>';
                }
                continue;
            }

            if ($child->nodeType !== XML_ELEMENT_NODE) {
                continue;
            }

            $tag = strtolower($child->nodeName);
            if (in_array($tag, $allowedTags, true)) {
                $inner = trim($child->textContent);
                if ($inner !== '' && ! $this->containsBlockedPhrase(mb_strtolower($inner))) {
                    $html .= '<' . $tag . '>' . e($inner) . '</' . $tag . '>' . "\n";
                }
                continue;
            }

            if (in_array($tag, ['div', 'section', 'article', 'main'], true)) {
                $html .= $this->extractContent($child);
            }
        }

        return $html;
    }

    private function extractMeta(\DOMXPath $xpath, string $query): string
    {
        $nodes = $xpath->query($query);

        return $nodes && $nodes->length > 0 ? trim($nodes->item(0)->nodeValue) : '';
    }

    private function extractNodeText(\DOMXPath $xpath, string $query): string
    {
        $nodes = $xpath->query($query);

        return $nodes && $nodes->length > 0 ? trim($nodes->item(0)->textContent) : '';
    }

    private function getBaseOrigin(string $url): string
    {
        $parts = parse_url($url);

        return ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? '');
    }
}
