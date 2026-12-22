<?php

/**
 * 贴吧头像定时同步（应用计划任务）
 * 计划任务名称：avatar_sync
 * 执行间隔建议：1799 秒（约 30 分钟）
 */

if (!defined('SYSTEM_ROOT')) {
    die('Insufficient Permissions');
}

function cron_avatar_sync()
{
    $r = sync_all_tieba_avatars();
    return '[' . date('Y-m-d H:i:s') . "] 头像同步完成：成功 {$r['ok']}，失败 {$r['fail']}";
}
