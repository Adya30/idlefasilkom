<?php

namespace App\Support;

class PostContentSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'del', 'ins',
        'ul', 'ol', 'li', 'a', 'img', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'blockquote', 'pre', 'code', 'span', 'div', 'hr', 'figure', 'figcaption',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
    ];

    private const DROP_TAGS = [
        'script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button',
        'textarea', 'select', 'link', 'meta', 'base', 'svg', 'math', 'template',
    ];

    private const ALLOWED_ATTRS = [
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'td' => ['colspan', 'rowspan'],
        'th' => ['colspan', 'rowspan'],
        'ol' => ['start'],
    ];

    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $previous = libxml_use_internal_errors(true);
        $doc = new \DOMDocument('1.0', 'UTF-8');
        $wrapped = '<?xml encoding="UTF-8"><div id="__idle_root">' . $html . '</div>';
        $doc->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $xpath = new \DOMXPath($doc);
        $root = $doc->getElementById('__idle_root');
        if (!$root) {
            return e(strip_tags($html));
        }

        // Hapus total tag berbahaya beserta isinya.
        foreach (self::DROP_TAGS as $tag) {
            foreach (iterator_to_array($xpath->query('.//' . $tag, $root)) as $node) {
                if ($node->parentNode) {
                    $node->parentNode->removeChild($node);
                }
            }
        }

        // Bersihkan elemen: unwrap tag tak dikenal, bersihkan atribut.
        $elements = iterator_to_array($xpath->query('.//*', $root));
        foreach ($elements as $el) {
            /** @var \DOMElement $el */
            $tag = strtolower($el->tagName);

            if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($el->firstChild) {
                    $el->parentNode->insertBefore($el->firstChild, $el);
                }
                $el->parentNode->removeChild($el);
                continue;
            }

            $allowed = self::ALLOWED_ATTRS[$tag] ?? [];
            foreach (iterator_to_array($el->attributes) as $attr) {
                $name = strtolower($attr->name);
                $value = trim($attr->value);

                if (!in_array($name, $allowed, true)) {
                    $el->removeAttribute($attr->name);
                    continue;
                }

                if ($name === 'href' && !self::isSafeUrl($value, false)) {
                    $el->removeAttribute($attr->name);
                }

                if ($name === 'src' && !self::isSafeUrl($value, true)) {
                    $el->removeAttribute($attr->name);
                }
            }

            if ($tag === 'a' && $el->getAttribute('target') === '_blank') {
                $el->setAttribute('rel', 'noopener noreferrer');
            }
        }

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        return trim($out);
    }

    private static function isSafeUrl(string $url, bool $allowDataImage): bool
    {
        $url = preg_replace('/[\x00-\x1F\x7F]+/', '', $url);
        if ($url === '' || str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return true;
        }

        if (preg_match('#^(https?|mailto|tel):#i', $url)) {
            return true;
        }

        if ($allowDataImage && preg_match('#^data:image/(png|jpe?g|gif|webp);base64,#i', $url)) {
            return true;
        }

        return false;
    }
}
