<?php

declare(strict_types=1);

namespace Modules\CmsFrontend\Homepage\Definitions;

use Modules\CmsFrontend\Services\HomeBlocks;

/**
 * "Thông báo quan trọng": bài của MỘT chuyên mục chọn ở Cài đặt trang chủ. Ba ô lớn ưu tiên bài bật "Hiển thị trang chủ", cột bên cạnh là các
 * thông báo mới nhất còn lại (HomeBlocks::importantNotices()). Chưa chọn chuyên mục thì cụm không hiện trên trang công khai.
 */
final class ImportantNoticesBlock extends AbstractBlockDefinition
{
    protected string $key = 'important-notices';

    protected string $icon = 'ri-notification-badge-line';

    protected ?string $route = 'cms.dashboard.cdn.bai-viet.index';

    public function __construct()
    {
        $this->schema = [
            'category_id' => ['type' => 'category', 'label' => 'homepage.fields.important_notices_category', 'help' => 'homepage.fields.important_notices_category_help', 'needed' => true],
            'news_link' => self::link('cms.dashboard.cdn.bai-viet.index', 'homepage.fields.important_notices_link'),
        ];
    }

    public function resolve(array $settings, array $data): array
    {
        $category = (int) ($settings['category_id'] ?? 0);

        return ['importantNotices' => $category > 0 ? app(HomeBlocks::class)->importantNotices($category) : null];
    }
}
