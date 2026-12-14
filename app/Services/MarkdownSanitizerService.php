<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use League\CommonMark\CommonMarkConverter;

class MarkdownSanitizerService
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'hr',
        'h1', 'h2', 'h3', 'h4',
        'ul', 'ol', 'li',
        'strong', 'b', 'em', 'i',
        'blockquote', 'code', 'pre',
        'a', 'img',
    ];

    private CommonMarkConverter $converter;

    public function __construct()
    {
        $this->converter = new CommonMarkConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 20,
        ]);
    }

    /**
     * Convert Markdown to sanitized semantic HTML safe for server-side rendering.
     */
    public function toSafeHtml(string $markdown): string
    {
        $rawHtml = (string) $this->converter->convert($markdown);

        return $this->sanitizeHtml($rawHtml);
    }

    private function sanitizeHtml(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previousErrorState = libxml_use_internal_errors(true);

        $wrapped = '<?xml encoding="utf-8" ?><div id="sanitizer-root">' . $html . '</div>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorState);

        $root = $dom->getElementById('sanitizer-root');
        if (! $root) {
            return '';
        }

        $this->sanitizeNodeChildren($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    private function sanitizeNodeChildren(DOMNode $parent): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($node->tagName);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                $parent->removeChild($node);
                continue;
            }

            $this->sanitizeAttributes($node, $tag);
            $this->sanitizeNodeChildren($node);
        }
    }

    private function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $allowedAttrs = match ($tag) {
            'a' => ['href', 'title'],
            'img' => ['src', 'alt', 'title'],
            default => [],
        };

        $toRemove = [];
        foreach ($element->attributes as $attribute) {
            $attrName = strtolower($attribute->nodeName);
            if (! in_array($attrName, $allowedAttrs, true) || str_starts_with($attrName, 'on')) {
                $toRemove[] = $attribute->nodeName;
            }
        }

        foreach ($toRemove as $name) {
            $element->removeAttribute($name);
        }

        if ($tag === 'a' && $element->hasAttribute('href')) {
            $href = trim($element->getAttribute('href'));
            if (! $this->isSafeUrl($href, allowHash: true)) {
                $element->removeAttribute('href');
            } elseif (str_starts_with($href, 'http://') || str_starts_with($href, 'https://')) {
                $element->setAttribute('rel', 'noopener noreferrer');
            }
        }

        if ($tag === 'img' && $element->hasAttribute('src')) {
            $src = trim($element->getAttribute('src'));
            if (! $this->isSafeUrl($src, allowHash: false)) {
                $element->parentNode?->removeChild($element);
            } else {
                $element->setAttribute('loading', 'lazy');
                $element->setAttribute('decoding', 'async');
            }
        }
    }

    private function isSafeUrl(string $url, bool $allowHash): bool
    {
        if ($url === '') {
            return false;
        }

        if ($allowHash && str_starts_with($url, '#')) {
            return true;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return true;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);

        return is_string($scheme) && in_array(strtolower($scheme), ['http', 'https'], true);
    }
}
