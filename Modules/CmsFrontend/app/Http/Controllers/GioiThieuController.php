<?php

declare(strict_types=1);

namespace Modules\CmsFrontend\Http\Controllers;

use App\Enums\PostStatus;
use App\Enums\PostType;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Modules\CmsBackend\Services\ScreenTheme;

/**
 * Trang "Giới thiệu" dạng tab: mỗi tab là một trang (Quản lý trang, soạn được bảng/hình ảnh/văn bản), thứ tự theo danh sách đường dẫn
 * `about_tabs` của theme trong config/screens.php. Theme không khai báo danh sách thì trang này không có (404). Trang chưa đăng hoặc đã hết hạn
 * thì không hiện tab của nó; menu "Giới thiệu" trỏ tới /gioi-thieu#<đường dẫn trang> để mở đúng tab.
 */
class GioiThieuController extends Controller
{
    public function index(ScreenTheme $screens)
    {
        $slugs = array_values(array_filter((array) config('cmsbackend.screens.themes.'.$screens->key('public').'.about_tabs', []), 'is_string'));
        abort_if($slugs === [], 404);

        $now = now();
        $pages = Post::query()
            ->where('post_type', PostType::PAGE->value)
            ->where('status', PostStatus::PUBLISHED->value)
            ->whereNull('deleted_at')
            ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', $now))
            ->where(fn ($query) => $query->whereNull('publication_date_expires')->orWhere('publication_date_expires', '>=', $now))
            ->whereIn('slug', $slugs)
            ->get()
            ->keyBy('slug');
        $tabs = collect($slugs)->map(fn ($slug) => $pages->get($slug))->filter()->values();

        return view('cmsfrontend::screens.pages.frontend.gioi-thieu.index', ['tabs' => $tabs]);
    }
}
