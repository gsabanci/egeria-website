<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * API'den gelen haber içeriğini izin listesine göre temizler.
 * Haber detayı sitede {!! !!} ile ham HTML olarak basıldığı için script, olay öznitelikleri
 * (onclick vb.), javascript: bağlantıları, iframe/form gibi öğeler kesinlikle geçmemelidir.
 *
 * - İzinli etiketler korunur, yalnızca izinli öznitelikleri kalır (style/class atılır).
 * - Tehlikeli etiketler içerikleriyle birlikte silinir.
 * - Bilinmeyen etiketler kaldırılır ama içindeki metin korunur.
 * - <h1> -> <h2> (sayfada tek h1 olmalı; o da haber başlığı).
 */
class HtmlSanitizer
{
    private const ALLOWED = [
        'p' => [], 'br' => [], 'hr' => [], 'span' => ['style'], 'div' => [],
        'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [], 'sub' => [], 'sup' => [],
        'h2' => [], 'h3' => [], 'h4' => [], 'h5' => [], 'h6' => [],
        'ul' => [], 'ol' => [], 'li' => [],
        'blockquote' => [], 'code' => [], 'pre' => [],
        'a' => ['href', 'title', 'target'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'figure' => [], 'figcaption' => [],
        'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [],
        'th' => ['colspan', 'rowspan'], 'td' => ['colspan', 'rowspan'],
    ];

    private const REMOVE_WITH_CONTENT = [
        'script', 'style', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet', 'form', 'input',
        'button', 'textarea', 'select', 'option', 'svg', 'math', 'noscript', 'template', 'link', 'meta',
        'base', 'head', 'title', 'video', 'audio', 'source', 'canvas',
    ];

    private const RENAME = ['h1' => 'h2'];

    /**
     * <span style="color: …"> için izinli renkler (marketing agent editöründeki marka paleti).
     * Başka hiçbir style değeri geçmez.
     */
    private const ALLOWED_COLORS = ['#12304d', '#347cac', '#c9731f', '#2f855a', '#c53030', '#6b7280'];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML(
            '<?xml encoding="utf-8"?><div id="__sanitizer_root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementById('__sanitizer_root');
        if (!$root) {
            return e(strip_tags($html));
        }

        self::cleanChildren($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }
        return trim($out);
    }

    private static function cleanChildren(DOMNode $parent): void
    {
        // childNodes canlı bir liste; değiştirirken atlama olmaması için kopyası üzerinde dönülür
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node->nodeType === XML_TEXT_NODE || $node->nodeType === XML_CDATA_SECTION_NODE) {
                continue;
            }
            if (!$node instanceof DOMElement) {
                $parent->removeChild($node); // yorumlar, işleme talimatları vb.
                continue;
            }

            $tag = strtolower($node->tagName);

            if (in_array($tag, self::REMOVE_WITH_CONTENT, true)) {
                $parent->removeChild($node);
                continue;
            }

            if (isset(self::RENAME[$tag])) {
                $node = self::rename($node, self::RENAME[$tag]);
                $tag = self::RENAME[$tag];
            }

            if (!array_key_exists($tag, self::ALLOWED)) {
                // bilinmeyen etiket: kendisini at, içeriğini temizleyip yerinde bırak
                self::cleanChildren($node);
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);
                continue;
            }

            self::cleanAttributes($node, self::ALLOWED[$tag]);

            if ($tag === 'img' && !$node->hasAttribute('src')) {
                $parent->removeChild($node);
                continue;
            }

            self::cleanChildren($node);
        }
    }

    private static function cleanAttributes(DOMElement $el, array $allowed): void
    {
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->name);
            $value = trim($attr->value);

            $keep = in_array($name, $allowed, true);
            if ($keep && $name === 'href') {
                $keep = self::safeUrl($value, ['http', 'https', 'mailto', 'tel'], true);
            } elseif ($keep && $name === 'src') {
                $keep = self::safeUrl($value, ['http', 'https'], false);
            } elseif ($keep && in_array($name, ['width', 'height', 'colspan', 'rowspan'], true)) {
                $keep = ctype_digit($value) && (int) $value > 0 && (int) $value <= 4000;
            } elseif ($keep && $name === 'target') {
                $keep = $value === '_blank';
            } elseif ($keep && $name === 'style') {
                $color = self::allowedColor($value);
                $keep = $color !== null;
                if ($keep) {
                    $el->setAttribute('style', 'color: ' . $color);
                }
            }

            if (!$keep) {
                $el->removeAttribute($attr->name);
            }
        }

        if ($el->getAttribute('target') === '_blank') {
            $el->setAttribute('rel', 'noopener noreferrer');
        }
    }

    /** Yalnızca "color: <izinli renk>" kabul edilir; döndürülen değer normalize renktir. */
    private static function allowedColor(string $style): ?string
    {
        if (!preg_match('/^\s*color\s*:\s*(#[0-9a-f]{6})\s*;?\s*$/i', $style, $m)) {
            return null;
        }
        $color = strtolower($m[1]);
        return in_array($color, self::ALLOWED_COLORS, true) ? $color : null;
    }

    /** javascript:, data:, vbscript: vb. şemaları engeller; boşluk/kontrol karakteriyle gizlenmiş hâlleri de yakalar */
    private static function safeUrl(string $url, array $schemes, bool $allowRelative): bool
    {
        $normalized = preg_replace('/[\x00-\x20\x7F]+/', '', html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($normalized === '') {
            return false;
        }
        if (preg_match('/^([a-z][a-z0-9+.\-]*):/i', $normalized, $m)) {
            return in_array(strtolower($m[1]), $schemes, true);
        }
        // şemasız: göreli yol ya da #çapa; "//evil.com" gibi protokolsüz adresler de http(s) sayılır
        return $allowRelative || strpos($normalized, '//') === 0;
    }

    private static function rename(DOMElement $el, string $newTag): DOMElement
    {
        $new = $el->ownerDocument->createElement($newTag);
        while ($el->firstChild) {
            $new->appendChild($el->firstChild);
        }
        foreach (iterator_to_array($el->attributes) as $attr) {
            $new->setAttribute($attr->name, $attr->value);
        }
        $el->parentNode->replaceChild($new, $el);
        return $new;
    }
}
