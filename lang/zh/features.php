<?php

// System feature names/descriptions (Feature Registry, menu picker), Simplified Chinese.
return [
    'survey' => [
        'name' => '问卷',
        'description' => '创建多部分问卷，收集公开答卷，查看统计并导出 Excel。',
        'targets' => [
            'index' => '问卷列表',
        ],
    ],
    'career' => [
        'name' => '职业方向（RIASEC）',
        'description' => '独立的功能模块（基于问卷引擎）：RIASEC 问卷、霍兰德代码结果、推荐专业、统计和 Excel 导出。关闭后管理后台和公共页面均停止工作（数据保留）；不依赖“问卷”功能。',
        'targets' => [
            'index' => '职业方向列表',
        ],
    ],
    'contact' => [
        'name' => '联系',
        'description' => '接收公共表单的联系消息并在管理后台中管理。',
        'targets' => [
            'index' => '联系页面',
        ],
    ],
    'multilingual' => [
        'name' => '多语言（越南语/英语/中文）',
        'description' => '让公共内容拥有其他语言：语言切换按钮、管理后台中的翻译标签和字段。关闭后只保留越南语；已录入的译文会保留。',
    ],
];
