<?php

namespace App\Support;

class SafeProfileHtml
{
    private const ALLOWED_TAGS = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'blockquote'];

    public static function sanitize(?string $html): string
    {
        $html = str_replace("\0", '', (string) $html);
        // Strip script/style/iframe/object blocks including their inner content
        $html = preg_replace('/<(script|style|iframe|object|embed|svg)\b[^>]*>.*?<\/\1>/is', '', $html) ?? '';
        $html = strip_tags($html, '<' . implode('><', self::ALLOWED_TAGS) . '>');

        return preg_replace_callback(
            '/<(\/?)(' . implode('|', self::ALLOWED_TAGS) . ')\b[^>]*>/i',
            static fn (array $match): string => '<' . $match[1] . strtolower($match[2]) . '>',
            $html
        ) ?? '';
    }
}
