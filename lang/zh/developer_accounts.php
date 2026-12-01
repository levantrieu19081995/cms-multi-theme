<?php

// Developer Settings → Accounts tab, Simplified Chinese.
return [
    'tab' => '账户',
    'title' => '账户',
    'hint' => '系统的所有账户。重置密码会使该账户在所有设备上退出登录；密码从不写入日志。',
    'search' => '按姓名、用户名、邮箱搜索……',
    'truncated' => '仅显示前 1000 个账户（按姓名排序）。',
    'col_name' => '姓名', 'col_username' => '用户名', 'col_email' => '电子邮箱', 'col_roles' => '角色', 'col_status' => '状态', 'col_edit_published' => '编辑已发布内容', 'edit_published_hint' => '开启后，该账户可直接编辑已发布的文章（文章保持发布状态）。每次编辑都会记录日志。只有开发者可以切换，不属于任何角色。', 'edit_published_not_ready' => '缺少 users.can_edit_published 列：使用此开关前请运行迁移。', 'edit_published_switch' => '允许 :name 直接编辑已发布的文章', 'col_created' => '创建时间', 'col_actions' => '操作',
    'active' => '有效', 'inactive' => '已锁定', 'no_role' => '无角色', 'empty' => '没有匹配的账户。',
    'btn_password' => '修改密码', 'btn_roles' => '角色', 'btn_lock' => '锁定', 'btn_unlock' => '激活', 'btn_cancel' => '取消', 'btn_save' => '保存',
    'confirm_lock' => '锁定此账户？它将在所有设备上退出登录且无法登录。',
    'confirm_unlock' => '重新激活此账户？',
    'password_title' => '重置密码', 'password_new' => '新密码（至少 8 个字符）', 'password_confirm' => '再次输入新密码',
    'roles_title' => '账户的角色', 'roles_hint' => '取消全部勾选即可移除所有角色。',
    'roles_section' => '角色与权限', 'roles_section_hint' => '设置每个角色的权限。权限标签中未允许的权限不会列出。',
    'col_role' => '角色', 'col_users' => '账户', 'col_permissions' => '权限', 'btn_permissions' => '设置权限',
    'permissions_title' => '角色的权限', 'permissions_search' => '搜索权限……', 'permissions_all' => '全选', 'permissions_none' => '全不选',
    'password_saved' => '密码已重置。', 'status_on' => '账户已激活。', 'edit_published_on' => '该账户现在可以直接编辑已发布的文章。', 'edit_published_off' => '已撤销直接编辑已发布文章的权限。', 'status_off' => '账户已锁定。', 'roles_saved' => '角色已更新。', 'permissions_saved' => '角色权限已更新。',
    'error_password_length' => '密码必须为 8 到 128 个字符。',
    'error_password_mismatch' => '两次输入的密码不一致。',
    'error_user_unknown' => '未找到账户。',
    'error_edit_published_unavailable' => '缺少 users.can_edit_published 列：请先运行迁移。',
    'error_role_unknown' => '角色无效。',
    'error_permission_unknown' => '权限无效。',
    'error_permission_unavailable' => '某项权限在此项目中不被允许。',
];
