<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Services\LocaleManager;
use Illuminate\Http\Request;
use Modules\CmsFrontend\Http\Middleware\EnsureLocaleOffered;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\Feature\Survey\SurveySqliteTestCase;

/**
 * Chinese (zh) is a theme-only language: offered while the public theme is bandean-v2, absent (and its /zh/ addresses 404)
 * on every other theme, so the running sites keep VI/EN only. Its interface files mirror the English ones key by key.
 */
final class ChineseLocaleTest extends SurveySqliteTestCase
{
    private function useTheme(string $theme): LocaleManager
    {
        $this->theme($theme);
        request()->attributes->remove('_cms_theme_locales');
        request()->attributes->remove('_cms_screen_options');

        return app(LocaleManager::class);
    }

    public function test_chinese_is_offered_only_by_bandean_v2(): void
    {
        $locales = $this->useTheme('bandean-v2');
        $this->assertSame(['vi', 'en', 'zh'], array_keys($locales->supported()));
        $this->assertSame(['en', 'zh'], $locales->alternates());

        foreach (['nam-binh-duong', 'ban-de-an', 'default'] as $theme) {
            $locales = $this->useTheme($theme);
            $this->assertSame(['vi', 'en'], array_keys($locales->supported()), "theme $theme must not offer Chinese");
            $this->assertFalse($locales->isSupported('zh'));
        }
        // Routes are registered for every configured language (route cache), the middleware decides per theme.
        $this->assertContains('zh', $locales->configuredAlternates());
    }

    public function test_the_administration_offers_chinese_only_with_bandean_v2(): void
    {
        $locales = $this->useTheme('bandean-v2');
        $this->assertSame(['en', 'vi', 'zh'], array_keys($locales->adminLocales()));
        $this->assertTrue($locales->isAdminLocale('zh'));

        $locales = $this->useTheme('ban-de-an');
        $this->assertSame(['en', 'vi'], array_keys($locales->adminLocales()));
        $this->assertFalse($locales->isAdminLocale('zh'));
    }

    public function test_chinese_administration_files_cover_every_english_key(): void
    {
        $flatten = function (array $tree, string $prefix = '') use (&$flatten): array {
            $out = [];
            foreach ($tree as $key => $value) {
                $path = $prefix === '' ? (string) $key : $prefix.'.'.$key;
                $out += is_array($value) ? $flatten($value, $path) : [$path => (string) $value];
            }

            return $out;
        };
        // admin.php = English base + Chinese parts (lang/zh/admin/*.php): every part key must exist in English, and together they cover it.
        $en = $flatten(require base_path('lang/en/admin.php'));
        $parts = [];
        foreach (glob(base_path('lang/zh/admin/*.php')) as $part) {
            $parts += $flatten(require $part);
        }
        $this->assertSame([], array_keys(array_diff_key($parts, $en)), 'Chinese admin parts contain keys that English does not have');
        $this->assertSame([], array_keys(array_diff_key($en, $parts)), 'English admin keys without a Chinese text');
        foreach (['homepage', 'career', 'features', 'developer_accounts', 'label', 'column-name', 'survey'] as $file) {
            $this->assertSame(array_keys($flatten(require base_path("lang/en/$file.php"))), array_keys($flatten(require base_path("lang/zh/$file.php"))), "lang/zh/$file.php keys");
        }
        // Every Vietnamese JSON key translated for English is translated for Chinese too.
        $enJson = json_decode(file_get_contents(base_path('lang/en.json')), true);
        $zhJson = json_decode(file_get_contents(base_path('lang/zh.json')), true);
        $vietnamese = array_filter(array_keys($enJson), fn ($key) => preg_match('/[àáạảãâầấậẩẫăằắặẳẵèéẹẻẽêềếệểễìíịỉĩòóọỏõôồốộổỗơờớợởỡùúụủũưừứựửữỳýỵỷỹđ]/iu', $key));
        $this->assertSame([], array_values(array_diff($vietnamese, array_keys($zhJson))));
    }

    public function test_zh_addresses_answer_404_on_other_themes(): void
    {
        $this->useTheme('nam-binh-duong');
        $next = fn () => response('ok');
        try {
            (new EnsureLocaleOffered)->handle(Request::create('/zh'), $next, 'zh');
            $this->fail('expected 404 for /zh on nam-binh-duong');
        } catch (NotFoundHttpException) {
            $this->addToAssertionCount(1);
        }
        $this->assertSame('ok', (new EnsureLocaleOffered)->handle(Request::create('/en'), $next, 'en')->getContent());

        $this->useTheme('bandean-v2');
        $this->assertSame('ok', (new EnsureLocaleOffered)->handle(Request::create('/zh'), $next, 'zh')->getContent());
    }

    public function test_chinese_files_mirror_the_english_ones(): void
    {
        $flatten = function (array $tree, string $prefix = '') use (&$flatten): array {
            $out = [];
            foreach ($tree as $key => $value) {
                $path = $prefix === '' ? (string) $key : $prefix.'.'.$key;
                $out += is_array($value) ? $flatten($value, $path) : [$path => (string) $value];
            }

            return $out;
        };
        $placeholders = function (string $text): array {
            preg_match_all('/:[a-z_]+|\{[a-z]+\}/', $text, $m);
            sort($m[0]);

            return $m[0];
        };
        foreach (['frontend', 'pages', 'messages', 'validation', 'pagination', 'passwords', 'auth'] as $file) {
            $en = $flatten(require base_path("lang/en/$file.php"));
            $zh = $flatten(require base_path("lang/zh/$file.php"));
            $this->assertSame(array_keys($en), array_keys($zh), "lang/zh/$file.php must have the keys of lang/en/$file.php, in order");
            foreach ($zh as $key => $value) {
                $this->assertNotSame('', trim($value), "$file.$key is empty");
                $this->assertSame($placeholders($en[$key]), $placeholders($value), "$file.$key: placeholders differ from English");
            }
        }
        app()->setLocale('zh');
        $this->assertSame('首页', __('frontend.ui.trang_chu'));
        $this->assertSame('共显示 5 项', __('frontend.ui.bd2_dang_hien_thi', ['count' => 5]));
    }
}
