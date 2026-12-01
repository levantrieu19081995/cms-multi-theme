<?php

declare(strict_types=1);

namespace Modules\CmsFrontend\Homepage\Themes;

/**
 * Ban Đề án v2 (`bandean-v2`). Bản chép độc lập của `ban-de-an` để thiết kế lại: bắt đầu giống hệt, rồi đổi tự do mà không ảnh hưởng theme `ban-de-an` đang chạy.
 * Thứ tự mặc định của trang chủ như Ban Đề án, trừ: banner hero theo thiết kế bannerSBUT (không có dải con số; cụm
 * `statistics` không nằm trong bố cục mặc định, vẫn bật lại được trong Bố cục trang chủ), bỏ hẳn dải lối tắt chức năng `quick-links`
 * (Văn bản, Thư viện ảnh, Dịch vụ, Hỏi đáp; 2026-12-01), thêm cụm "Thông báo quan trọng" (`important-notices`, ngay dưới menu; chưa chọn chuyên mục thì không hiện) và bỏ dải lối tắt "01 Đề án - Dự án / 02 Tin tức / 03 Tra cứu" (`proposal-quick-links`). Khai báo độc lập: không phụ thuộc theme nào khác.
 */
final class BandeanV2HomepageLayout extends AbstractThemeLayout
{
    public function themeKey(): string
    {
        return 'bandean-v2';
    }

    public function zones(): array
    {
        return ['hero' => 'homepage.zones.hero', 'main' => 'homepage.zones.main', 'after-main' => 'homepage.zones.after_main'];
    }

    public function blocks(): array
    {
        $body = ['main', 'after-main'];

        return [
            'hero' => self::block('hero', ['hero'], self::standard('university-hero', ['reveal'])),
            'shortcuts' => self::block('shortcuts', $body, self::standard('shortcuts')),
            'important-notices' => self::block('important-notices', $body, self::standard('important-notices', ['reveal'])),
            'introduction' => self::block('section', $body, self::standard('introduction', ['reveal'])),
            'programs' => self::block('section', $body, self::standard('programs', ['reveal'])),
            'statistics' => self::block('statistics', $body, self::standard('statistics', ['count-up'])),
            'research' => self::block('section', $body, self::standard('research', ['reveal'])),
            'news' => self::block('article-list', $body, self::standard('news', ['reveal'])),
            'projects' => self::block('section', $body, self::standard('proposal-projects', ['reveal'])),
            'admissions' => self::block('section', $body, self::standard('admissions', ['reveal'])),
            'recruitment' => self::block('recruitment', $body, self::standard('recruitment', ['reveal'])),
            'audience-links' => self::block('audience-links', $body, self::standard('audience-links', ['stagger'])),
            'media' => self::block('media', $body, self::standard('media', ['reveal'])),
            'documents' => self::block('documents', $body, ['featured' => ['renderer' => 'proposal-documents', 'effects' => ['reveal']]]),
            'partners-support' => self::block('partners-support', $body, self::standard('partners-support', ['reveal'])),
            'cta' => self::block('cta', $body, self::standard('blocks.cta', ['reveal'])),
            'contact' => self::block('contact', $body, self::standard('blocks.contact', ['reveal'])),
        ];
    }

    /**
     * Cụm có mục trong menu "trên trang" (đầu trang + cột mục lục bên phải, Support\SectionMenu): instance => neo (id của section trong
     * renderer) và khóa chữ. Thứ tự và việc ẩn/hiện theo bố cục đang áp dụng; mọi cụm nội dung đều có mục (đầu trang hiện HEADER_INLINE mục đầu, phần còn lại trong nút "Thêm").
     *
     * @return array<string, array{id: string, label: string}>
     */
    public function sectionMenu(): array
    {
        return [
            'introduction' => ['id' => 'gioi-thieu', 'label' => 'pages.gioi_thieu'],
            'important-notices' => ['id' => 'thong-bao', 'label' => 'pages.thong_bao'],
            'programs' => ['id' => 'dao-tao', 'label' => 'pages.dao_tao'],
            'research' => ['id' => 'nghien-cuu', 'label' => 'pages.nghien_cuu'],
            'news' => ['id' => 'tin-tuc', 'label' => 'pages.tin_tuc'],
            'projects' => ['id' => 'de-an', 'label' => 'frontend.ui.bd2_menu_de_an'],
            'admissions' => ['id' => 'tuyen-sinh', 'label' => 'pages.tuyen_sinh'],
            'audience-links' => ['id' => 'lien-ket-nhanh', 'label' => 'frontend.ui.bd2_menu_lien_ket'],
            'media' => ['id' => 'video-gioi-thieu', 'label' => 'frontend.ui.bd2_menu_video'],
            'documents' => ['id' => 'van-ban', 'label' => 'frontend.ui.bd2_menu_van_ban'],
            'partners-support' => ['id' => 'doi-tac', 'label' => 'frontend.ui.bd2_menu_doi_tac'],
            'statistics' => ['id' => 'con-so-noi-bat', 'label' => 'frontend.ui.bd2_menu_con_so'],
            'recruitment' => ['id' => 'tuyen-dung-nhan-su', 'label' => 'frontend.ui.bd2_tuyen_dung'],
        ];
    }

    public function defaultLayout(): array
    {
        return $this->layoutFrom([
            'hero' => ['hero'],
            'main' => ['shortcuts', 'important-notices', 'introduction', 'programs', 'research', 'news', 'projects', 'admissions', 'recruitment', 'audience-links', 'media', 'documents', 'partners-support'],
            'after-main' => ['cta', 'contact'],
        ]);
    }
}
