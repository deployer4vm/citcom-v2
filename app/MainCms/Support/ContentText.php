<?php

namespace App\MainCms\Support;

class ContentText
{
    public static function fromHtml(?string $html): string
    {
        $html = preg_replace('/<(script|style|noscript)\b[^>]*>.*?<\/\1>/is', '', $html ?? '') ?? '';
        $html = preg_replace('/<li\b[^>]*>/i', '- ', $html) ?? '';
        $html = preg_replace('/<br\s*\/?>|<\/(?:p|div|h[1-6]|li|ul|ol|blockquote|section|article|tr)>/i', "\n", $html) ?? '';
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace("\xc2\xa0", ' ', $text);

        return trim(preg_replace('/\n[\t ]*\n(?:[\t ]*\n)+/', "\n\n", $text) ?? $text);
    }
}
