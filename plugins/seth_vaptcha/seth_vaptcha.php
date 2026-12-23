<?php
if (!defined('SYSTEM_ROOT')) {
    die('Insufficient Permissions');
}
if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
    $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
}

function login_show()
{
    if (option::xget('seth_vaptcha', 'login') != 0) {
        show();
    }

}

function register_show()
{
    if (option::xget('seth_vaptcha', 'register') != 0) {
        show();
    }

}

function login_check()
{
    if (option::xget('seth_vaptcha', 'login') != 0) {
        if (!check()) {
            redirect('index.php?mod=login&error_msg=' . urlencode('请完成验证！'));
            die;
        }
    }
}

function register_check()
{
    if (option::xget('seth_vaptcha', 'register') != 0) {
        if (!check()) {
            msg('请完成验证！');
        }
    }
}

function check()
{
    $data = $_POST;
    $token = isset($data['vaptcha_token']) ? trim($data['vaptcha_token']) : '';
    if ($token === '') {
        return false;
    }
    $vid = option::xget('seth_vaptcha', 'id');
    $vkey = option::xget('seth_vaptcha', 'key');
    $knock = isset($data['vaptcha_knock']) ? $data['vaptcha_knock'] : '';
    $dfu = isset($data['vaptcha_dfu']) ? $data['vaptcha_dfu'] : '';
    $ip = !empty($data['vaptcha_ip']) ? $data['vaptcha_ip'] : $_SERVER['REMOTE_ADDR'];
    $ttl = 30;
    $passed = false;

    // 方式一：本地 HMAC 校验
    $parts = explode('.', $token);
    if (count($parts) === 3 && abs(time() - intval($parts[0])) <= $ttl) {
        $expected = hash_hmac('sha256', $parts[0] . '.' . $ip . '.' . $dfu . '.' . $knock, $vkey);
        if (hash_equals($expected, $parts[2])) {
            $passed = true;
        }
    }

    // 方式二：官方 verify 接口
    if (!$passed) {
        $server = isset($data['vaptcha_server']) ? $data['vaptcha_server'] : 'https://v41.vaptcha.com';
        $p = parse_url($server);
        if (!empty($p['scheme']) && strtolower($p['scheme']) === 'https' && !empty($p['host']) && preg_match('#(^|\.)vaptcha\.com$#i', $p['host'])) {
            $wcurl = new wcurl(rtrim($server, '/') . '/api/verify');
            $result = $wcurl->post([
                'vid' => $vid,
                'vkey' => $vkey,
                'token' => $token,
                'knock' => $knock,
                'dfu' => $dfu,
                'ip' => $ip
            ]);
            $result = json_decode($result, true);
            $passed = isset($result['data']['result']) && $result['data']['result'] === true;
        }
    }

    if (!$passed) {
        return false;
    }

    // 防重放：同一 token 只放行一次
    $dir = SYSTEM_ROOT . '/source/cache/vaptcha';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $lock = $dir . '/' . md5($token) . '.used';
    if (is_file($lock)) {
        return false;
    }
    @touch($lock);
    if (mt_rand(1, 100) === 1) {
        foreach ((array)glob($dir . '/*.used') as $f) {
            if (time() - filemtime($f) > 86400) {
                @unlink($f);
            }
        }
    }
    return true;
}

function show()
{
    include SYSTEM_ROOT . '/plugins/seth_vaptcha/js.php';
}

addAction('login_page_2', 'login_show');
addAction('reg_page_2', 'register_show');
addAction('admin_login_1', 'login_check');
addAction('admin_reg_1', 'register_check');
