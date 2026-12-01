<?php

declare(strict_types=1);

namespace Modules\CmsFrontend\Support;

/**
 * Đổi giá trị ô "Link bản đồ" (option `web_location`, Cài đặt chung) thành địa chỉ an toàn để nhúng vào <iframe>.
 * Nhận: link nhúng Google Maps (https://www.google.com/maps/embed?pb=...), cả đoạn mã <iframe ...> dán nguyên từ Google Maps,
 * link địa điểm có toạ độ (https://www.google.com/maps/place/...@lat,lng,...) hoặc link có tham số q=. Chỉ trả về địa chỉ https của
 * Google Maps; mọi giá trị khác (link rút gọn maps.app.goo.gl, trang web khác, mã lạ) trả null để theme không nhúng gì.
 */
final class MapEmbed
{
    private const HOSTS = ['www.google.com', 'google.com', 'maps.google.com'];

    public static function src(?string $value): ?string
    {
        $value = trim(html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5));
        if ($value === '') {
            return null;
        }
        if (stripos($value, '<iframe') !== false) {
            if (preg_match('/\ssrc\s*=\s*(["\'])(.*?)\1/is', $value, $match) !== 1) {
                return null;
            }
            $value = trim($match[2]);
        }
        $url = parse_url($value);
        if (! is_array($url) || strtolower($url['scheme'] ?? '') !== 'https' || ! in_array(strtolower($url['host'] ?? ''), self::HOSTS, true)) {
            return null;
        }
        $path = (string) ($url['path'] ?? '');
        parse_str((string) ($url['query'] ?? ''), $query);
        if (! str_starts_with($path, '/maps')) {
            return null;
        }
        if (str_starts_with($path, '/maps/embed') || ($query['output'] ?? null) === 'embed') {
            return $value;
        }
        if (preg_match('/@(-?\d{1,2}(?:\.\d+)?),(-?\d{1,3}(?:\.\d+)?)/', $path, $at) === 1) {
            return 'https://maps.google.com/maps?'.http_build_query(['q' => $at[1].','.$at[2], 'z' => 16, 'output' => 'embed']);
        }
        $place = $query['q'] ?? $query['query'] ?? null;
        if (is_string($place) && trim($place) !== '') {
            return 'https://maps.google.com/maps?'.http_build_query(['q' => trim($place), 'z' => 16, 'output' => 'embed']);
        }

        return null;
    }
}
