<?php

/**
 * 贴吧头像定时同步（仅缓存，不修改用户的头像设置）
 * 用法：php84 /var/www/sync_avatars.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}

define('SYSTEM_NO_CHECK_LOGIN', true);
define('SYSTEM_NO_PLUGIN', true);
require dirname(__FILE__) . '/init.php';

$r = sync_all_tieba_avatars();

echo date('Y-m-d H:i:s') . " avatar sync: ok={$r['ok']} fail={$r['fail']}" . PHP_EOL;
