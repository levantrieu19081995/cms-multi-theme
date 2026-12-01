<?php

declare(strict_types=1);

namespace Modules\CmsFrontend\Homepage\Definitions;

use Modules\CmsFrontend\Services\HomeBlocks;

/**
 * "Tuyển dụng nhân sự": bài mới nhất của MỘT chuyên mục chọn ở Cài đặt trang chủ (tối đa 4 bài, cùng quy tắc công khai với cụm theo chuyên mục).
 * Loại cụm riêng (không dùng chung `section`) để Developer Settings và Cài đặt trang chủ hiện đúng tên. Chưa chọn chuyên mục thì dùng chuyên mục
 * theo slug `home_sections.recruitment` trong screens.php (mặc định `tuyen-dung-nhan-su`). Dữ liệu ghi vào $homeSections[<instance>] như `section`.
 */
final class RecruitmentBlock extends AbstractBlockDefinition
{
    protected string $key = 'recruitment';

    protected string $icon = 'ri-briefcase-4-line';

    protected ?string $route = 'cms.dashboard.cdn.bai-viet.index';

    protected array $schema = [
        'category_id' => ['type' => 'category', 'label' => 'homepage.fields.recruitment_category', 'help' => 'homepage.fields.recruitment_category_help'],
    ];

    public function prefetch(array $allSettings): void
    {
        $ids = array_values(array_filter(array_map(fn ($settings) => (int) ($settings['category_id'] ?? 0), $allSettings)));
        if ($ids !== []) {
            app(HomeBlocks::class)->sectionsByCategories($ids);
        }
    }

    public function resolve(array $settings, array $data): array
    {
        $category = (int) ($settings['category_id'] ?? 0);
        $instance = (string) ($data['_instance'] ?? '');
        if ($category <= 0 || $instance === '') {
            return [];
        }

        return ['homeSections' => array_merge((array) ($data['homeSections'] ?? []), [$instance => app(HomeBlocks::class)->sectionByCategory($category)])];
    }
}
