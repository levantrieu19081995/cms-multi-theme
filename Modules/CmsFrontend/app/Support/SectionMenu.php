<?php

declare(strict_types=1);

namespace Modules\CmsFrontend\Support;

use Modules\CmsFrontend\Homepage\HomepageBlockRegistry;
use Modules\CmsFrontend\Homepage\HomepageLayoutService;

/**
 * Danh sách mục "trên trang" (liên kết tới các cụm của trang chủ) dùng CHUNG cho menu ở đầu trang và cột mục lục bên phải của theme.
 * Lấy từ bố cục trang chủ đang áp dụng (HomepageLayoutService::live): chỉ các cụm đang bật, đúng thứ tự hiển thị; cụm nào có trong menu và
 * nhãn/neo của nó do Theme Layout khai báo (sectionMenu()). Cụm cần cấu hình mới hiện (Thông báo quan trọng chưa chọn chuyên mục) thì bỏ qua.
 */
final class SectionMenu
{
    /** @return list<array{id: string, label: string}> */
    public static function forTheme(string $theme): array
    {
        $memo = (array) request()->attributes->get('_section_menu', []);
        if (array_key_exists($theme, $memo)) {
            return $memo[$theme];
        }
        $items = [];
        $layout = app(HomepageBlockRegistry::class)->layout($theme);
        $map = $layout !== null && method_exists($layout, 'sectionMenu') ? $layout->sectionMenu() : [];
        if ($map !== []) {
            $plan = app(HomepageLayoutService::class)->live($theme);
            foreach ((array) ($plan['zones'] ?? []) as $blocks) {
                foreach ($blocks as $block) {
                    $entry = $map[$block['instance']] ?? null;
                    if ($entry === null || ! self::renders($block)) {
                        continue;
                    }
                    $items[] = ['id' => $entry['id'], 'label' => (string) __($entry['label'])];
                }
            }
        }
        $memo[$theme] = $items;
        request()->attributes->set('_section_menu', $memo);

        return $items;
    }

    /** Cụm có hiện trên trang công khai không (một số cụm cần chọn nguồn mới hiện). */
    private static function renders(array $block): bool
    {
        return match ($block['definition'] ?? null) {
            'important-notices' => (int) ($block['settings']['category_id'] ?? 0) > 0,
            default => true,
        };
    }
}
