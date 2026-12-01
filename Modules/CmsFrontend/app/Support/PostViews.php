<?php

declare(strict_types=1);

namespace Modules\CmsFrontend\Support;

use App\Models\Post;
use Illuminate\Http\Request;

/**
 * Lượt xem chi tiết của một bài (cột posts.views), cộng 1 cho mỗi phiên trình duyệt. Đây KHÔNG phải lượt truy cập toàn trang (footer) và
 * không phải thống kê của Facebook/Zalo.
 *
 * Cộng bằng một câu UPDATE trực tiếp (query builder) thay vì $post->increment(): increment của Eloquent đổi updated_at và phát sự kiện
 * "updated", nên mỗi lượt xem từng bị coi là một lần sửa bài (ngày cập nhật, nhật ký "Cập nhật Bài viết", sitemap lastmod,
 * article:modified_time, ảnh chia sẻ ?v= và bộ nhớ đệm trang chủ đều đổi theo). Không đếm bot/trình xem trước link, yêu cầu HEAD và tải trước.
 */
final class PostViews
{
    /** Dấu hiệu User-Agent của bot, trình thu thập, công cụ xem trước link và thư viện HTTP (không phân biệt hoa thường). */
    private const BOT_PATTERN = '/bot\b|bot\/|crawl|spider|slurp|scrap|preview|facebookexternalhit|facebookcatalog|mediapartners-google|google-inspectiontool|apis-google|feedfetcher|lighthouse|pagespeed|headlesschrome|phantomjs|python-requests|python-urllib|curl\/|wget\/|httpclient|okhttp|go-http-client|java\/|libwww|axios\/|node-fetch|uptime|pingdom|monitor/i';

    /** Cộng 1 lượt xem cho bài nếu yêu cầu đến từ người xem thật và phiên này chưa xem bài; trả về số lượt xem để hiển thị. */
    public static function record(Request $request, Post $post): int
    {
        $views = (int) $post->views;
        if (! self::countable($request)) {
            return $views;
        }
        $sessionKey = 'post_'.$post->getKey().'_viewed';
        if ($request->hasSession() && $request->session()->has($sessionKey)) {
            return $views;
        }
        Post::query()->whereKey($post->getKey())->toBase()->increment('views');
        if ($request->hasSession()) {
            $request->session()->put($sessionKey, true);
        }
        // Hiển thị số đã cộng nhưng không làm model "bẩn" (không ai vô tình save() lại cột views/updated_at).
        $post->setRawAttributes(['views' => $views + 1] + $post->getAttributes(), true);

        return $views + 1;
    }

    /** Yêu cầu có được tính là một lượt xem không: chỉ GET, không phải tải trước, không phải bot. */
    public static function countable(Request $request): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }
        $purpose = strtolower((string) ($request->headers->get('Sec-Purpose') ?? $request->headers->get('Purpose') ?? ''));
        if (str_contains($purpose, 'prefetch') || str_contains($purpose, 'prerender')) {
            return false;
        }

        return ! self::isBot($request->userAgent());
    }

    public static function isBot(?string $userAgent): bool
    {
        $userAgent = trim((string) $userAgent);

        return $userAgent === '' || preg_match(self::BOT_PATTERN, $userAgent) === 1;
    }
}
