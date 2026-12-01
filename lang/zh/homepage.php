<?php

// Homepage Layout Manager (Developer Settings + Homepage settings) and the public block messages, Simplified Chinese.
return [
    'blocks' => [
        'hero' => ['name' => '顶部横幅', 'description' => '页面顶部板块（横幅/主视觉）。内容在“横幅”页面管理。'],
        'notice-ticker' => ['name' => '最新通知滚动条', 'description' => '横幅下方的最新通知，取自首页通知栏目。'],
        'article-list' => ['name' => '重点新闻', 'description' => '在新闻列表中开启“在首页显示”的文章。'],
        'information' => ['name' => '通知', 'description' => '通知栏目的最新文章。'],
        'important-notices' => ['name' => '重要通知', 'description' => '一大两中三条通知（优先“在首页显示”的文章），外加一个栏目的最新通知列表。'],
        'documents' => ['name' => '文件', 'description' => '独立的大板块文件，按文件类型或分组筛选。'],
        'schedules-trace' => ['name' => '工作日程', 'description' => '两个工作日程栏目（厅领导、领导班子）。'],
        'trace' => ['name' => '溯源查询', 'description' => '两个溯源门户：标题、说明、链接和图片。'],
        'activities' => ['name' => '精选栏目', 'description' => '“首页设置”中选择的每个栏目显示为一行文章。'],
        'events' => ['name' => '重点活动', 'description' => '开启在首页显示的活动。'],
        'examples' => ['name' => '先进典型', 'description' => '已发布的先进典型（农业推广主题中名为“数字推广”）。'],
        'services' => ['name' => '服务', 'description' => '启用中的服务。'],
        'media' => ['name' => '图片库与视频', 'description' => '开启在首页显示的相册和视频。'],
        'gallery' => ['name' => '图片库', 'description' => '开启在首页显示的相册。'],
        'videos' => ['name' => '视频', 'description' => '开启在首页显示的视频。'],
        'partners-support' => ['name' => '合作伙伴与链接', 'description' => '在首页显示的合作伙伴/链接。'],
        'partners' => ['name' => '合作单位', 'description' => '在首页显示的合作伙伴/链接。'],
        'support' => ['name' => '支持与咨询', 'description' => '提问（问答）和咨询联系（“联系”功能开启时）。'],
        'statistics' => ['name' => '重点数据', 'description' => '在“首页设置”中填写的四个重点数据。'],
        'shortcuts' => ['name' => '顶部快捷入口', 'description' => '取自网站主菜单的快捷入口。'],
        'recruitment' => ['name' => '招聘', 'description' => '招聘栏目的最新文章（最多 4 个职位），以及在学校工作的三个理由。'],
        'section' => ['name' => '栏目板块', 'description' => '某一栏目的最新文章（简介、培养项目、科研、招生、项目……）。'],
        'audience-links' => ['name' => '用户群链接', 'description' => '各用户群的链接，在主题配置中声明。'],
        'quick-links' => ['name' => '功能快捷入口', 'description' => '通往文件、图片库、服务和问答的快捷条。'],
        'cta' => ['name' => '联系号召', 'description' => '链接到联系页面的号召（仅在“联系”功能开启时）。'],
        'contact' => ['name' => '联系板块', 'description' => '页面底部的联系板块（仅在“联系”功能开启时）。'],
    ],

    'zones' => ['hero' => '页面顶部', 'before_main' => '主要内容之前', 'main' => '主要内容', 'after_main' => '主要内容之后'],

    'fields' => [
        'notice_ticker_help' => '通知栏目在“通知”板块中选择', 'schedule_department_title' => '厅领导日程标题', 'schedule_board_title' => '领导班子日程标题', 'trace_market_title' => '溯源市场标题', 'trace_market_caption' => '溯源市场简短文字', 'trace_portal_title' => '溯源门户标题', 'trace_portal_caption' => '溯源门户简短文字', 'banner_link' => '管理横幅', 'notice_category' => '通知栏目', 'news_link' => '管理新闻（在列表中开启“在首页显示”）',
        'document_filter' => '显示的文件', 'documents_link' => '管理文件', 'schedule_department' => '厅领导日程栏目',
        'schedule_board' => '领导班子日程栏目', 'trace_market_url' => '溯源市场链接', 'trace_market_image' => '溯源市场图片',
        'trace_portal_url' => '溯源门户链接', 'trace_portal_image' => '溯源门户图片', 'featured_categories' => '精选栏目（标签顺序）',
        'events_link' => '管理活动', 'examples_link' => '管理先进典型', 'gallery_link' => '管理图片库', 'video_link' => '管理视频',
        'partners_link' => '管理合作伙伴', 'services_link' => '管理服务', 'support_link' => '管理问答', 'statistics_link' => '填写重点数据', 'menu_link' => '管理菜单',
        'section_category' => '栏目', 'section_category_help' => '留空则使用主题默认栏目。',
        'important_notices_category' => '通知栏目', 'important_notices_category_help' => '未选择 = 首页不显示该板块。三个大位置优先显示“在首页显示”的文章。',
        'recruitment_category' => '招聘栏目', 'recruitment_category_help' => '留空则使用别名为“tuyen-dung-nhan-su”的栏目。',
        'important_notices_link' => '管理文章（开启“在首页显示”可将通知放入大位置）',
    ],

    'settings' => [
        'title' => '首页板块内容', 'intro' => '只显示当前主题已开启的板块。板块的开关和排序由开发者负责。',
        'none' => '没有已开启的板块。', 'manage' => '前往管理页面', 'managed_by' => '内容由其专属功能管理。',
        'missing' => '栏目已被删除（ID :ids），请重新选择。', 'choose' => '-- 请选择 --', 'no_settings' => '此板块没有内容设置。',
        'document_latest' => '最新（全部类型）', 'document_type' => '类型', 'document_group' => '分组', 'saved' => '首页板块设置已保存。',
        'ordered_hint' => '您选择的顺序即显示顺序。',
    ],

    'variants' => ['standard' => '标准', 'featured' => '突出'],

    'effects' => ['reveal' => '逐行显示文字', 'stagger' => '逐个升起', 'count-up' => '数字递增', 'crossfade-slider' => '淡入淡出轮播', 'gallery-orbit' => '3D 图片环'],

    'ui' => [
        'apply_now' => '立即应用', 'apply_now_confirm' => '不预览，直接保存并将此布局应用到公共首页？', 'applied_now' => '布局已应用到首页（:count 个板块）。',
        'effect' => '效果', 'effect_default' => '主题默认', 'effect_none' => '无效果', 'effect_reveal' => '逐行显示文字', 'effect_stagger' => '逐个升起', 'effect_not_ready' => '效果列尚不存在（未运行迁移 add_effect_key_to_homepage_theme_blocks）：板块使用主题默认效果，无法更改。', 'tab' => '首页布局', 'theme' => '主题', 'layout_state' => '布局', 'state_live' => '已安装到数据库', 'state_default' => '未安装（显示默认布局）',
        'note' => '工作布局 = 下方表单（未保存）。预览会在服务器上创建临时副本，不会更改首页。只有在预览页点击“应用”才会更改正式布局。旧模式保留现有首页。',
        'not_ready' => '功能数据表尚不存在（未运行迁移）。所有主题保持旧模式。',
        'registry_errors' => '代码中的声明不一致：', 'no_theme' => '此构建中没有支持布局的主题。',
        'install' => '安装默认布局', 'installed' => '已安装 :count 个板块。', 'reset' => '恢复默认', 'confirm_reset' => '恢复此主题的默认布局？位置、样式和开关将重置；内容设置保留。',
        'reset_done' => '已恢复默认布局。', 'drag' => '拖动以排序', 'enabled' => '开',
        'variant' => '样式', 'zone' => '区域', 'move_up' => '上移', 'move_down' => '下移', 'missing_definition' => '缺少定义', 'missing_renderer' => '缺少渲染器',
        'preview' => '预览', 'preview_hint' => '应用前使用正式页面的渲染器、数据和效果进行检查。',
        'review_title' => '首页布局预览', 'preview_mode' => '预览模式', 'snapshot_at' => '快照时间', 'not_applied' => '未应用', 'same_as_live' => '与当前布局相同',
        'device' => '屏幕尺寸', 'desktop' => '桌面', 'tablet' => '平板', 'mobile' => '手机', 'replay' => '重播效果', 'back_to_config' => '返回配置',
        'apply' => '应用布局', 'confirm_apply' => '将此布局作为主题的正式布局？', 'cannot_apply' => '无法应用：', 'applied' => '布局已应用（:count 个板块）。',
    ],

    'errors' => [
        'preview_invalid' => '布局无效（主题不支持的区域、样式或板块）。', 'preview_expired' => '预览已过期或不属于此会话。请重新创建。',
        'apply_blocked' => '部分板块缺少渲染器/资源或设置无效，因此无法应用布局。', 'not_ready' => '此功能的迁移尚未运行。',
        'theme_unknown' => '不支持的主题。', 'unknown_instance' => '未知板块。', 'unexpected' => '意外错误，请查看日志。',
        'theme_not_in_build' => '此主题在当前构建中没有资源，无法预览。',
        'required' => '必填。', 'category_invalid' => '栏目不存在。', 'number_invalid' => '数字无效或超出范围。',
        'too_long' => '文字过长。', 'option_invalid' => '选择无效。', 'url_invalid' => '链接无效（http/https 或以 / 开头）。',
    ],

    'issues' => [
        'missing_definition' => '缺少定义', 'invalid_zone' => '区域无效', 'invalid_effect' => '效果无效', 'missing_effect' => '缺少效果/资源', 'invalid_variant' => '样式无效', 'missing_renderer' => '缺少渲染器',
        'unknown_instance' => '主题未声明的板块', 'duplicate' => '板块重复', 'theme_unknown' => '主题无效', 'payload' => '数据无效',
    ],

    'render' => [
        'block_error' => '此板块暂时无法显示。', 'missing_settings' => '此板块尚未选择必需的内容来源：',
    ],
];
