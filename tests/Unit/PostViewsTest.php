<?php

declare(strict_types=1);

namespace Tests\Unit;

use Illuminate\Http\Request;
use Modules\CmsFrontend\Support\PostViews;
use PHPUnit\Framework\TestCase;

final class PostViewsTest extends TestCase
{
    private const CHROME = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';

    public function test_real_browsers_are_counted(): void
    {
        foreach ([
            self::CHROME,
            'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Mobile/15E148 Safari/604.1',
            'Mozilla/5.0 (Linux; Android 14; SM-S918B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36 Zalo android/12345',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0',
        ] as $agent) {
            $this->assertFalse(PostViews::isBot($agent), $agent);
        }
    }

    public function test_bots_link_previews_and_http_libraries_are_not_counted(): void
    {
        foreach ([
            null, '',
            'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
            'Mozilla/5.0 (compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm)',
            'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)',
            'Mozilla/5.0 (compatible; Google-InspectionTool/1.0)',
            'TelegramBot (like TwitterBot)',
            'Slackbot-LinkExpanding 1.0 (+https://api.slack.com/robots)',
            'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0) Chrome/116.0 Safari/537.36 BingPreview',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/120.0.0.0 Safari/537.36',
            'curl/8.4.0', 'Wget/1.21.4', 'python-requests/2.31.0', 'GuzzleHttp/7 curl/8.4.0 PHP/8.3',
        ] as $agent) {
            $this->assertTrue(PostViews::isBot($agent), (string) $agent);
        }
    }

    public function test_only_plain_get_requests_count(): void
    {
        $get = Request::create('/bai-viet.htm', 'GET', server: ['HTTP_USER_AGENT' => self::CHROME]);
        $this->assertTrue(PostViews::countable($get));

        $this->assertFalse(PostViews::countable(Request::create('/bai-viet.htm', 'HEAD', server: ['HTTP_USER_AGENT' => self::CHROME])));
        $this->assertFalse(PostViews::countable(Request::create('/bai-viet.htm', 'GET', server: ['HTTP_USER_AGENT' => self::CHROME, 'HTTP_SEC_PURPOSE' => 'prefetch'])));
        $this->assertFalse(PostViews::countable(Request::create('/bai-viet.htm', 'GET', server: ['HTTP_USER_AGENT' => self::CHROME, 'HTTP_PURPOSE' => 'prefetch'])));
        $this->assertFalse(PostViews::countable(Request::create('/bai-viet.htm', 'GET', server: ['HTTP_USER_AGENT' => 'curl/8.4.0'])));
    }
}
