<?php if (!defined('SYSTEM_ROOT')) {
    die('Insufficient Permissions');
}
global $m,$i;

if (isset($_GET['ok'])) {
    echo '<div class="alert alert-success">设置保存成功</div>';
}

function addset($name, $type, $x, $other = '', $text = '')
{
    if ($type == 'checkbox') {
        if (option::uget($x) == 1) {
            $other .= ' checked="checked"';
        }
        $value = '1';
    } else {
        $value = option::uget($x);
    }
    echo '<tr><td>' . $name . '</td><td><input type="' . $type . '" name="' . $x . '" value="' . $value . '" ' . $other . '>' . $text . '</td>';
}
?><form action="setting.php?mod=set" method="post" enctype="multipart/form-data">
<?php doAction('set_1'); ?>
<div class="table-responsive">
<table class="table table-hover">
    <thead>
        <tr>
            <th style="width:40%">参数</th>
            <th>值</th>
        </tr>
    </thead>
    <tbody>
        <?php doAction('set_3'); ?>
        <?php
        $faceUrlVal = (string)option::uget('face_url');
        $faceImgVal = option::uget('face_img');
        $faceCustom = trim($faceUrlVal) !== '';
        ?>
        <tr>
            <td>头像设置<br/>使用Gravatar头像或贴吧头像<br/>自定义头像url：</td>
            <td>
                <input type="radio" name="face_img" value="0" <?php if (!$faceCustom && $faceImgVal != '1') {
                    echo 'checked';
                                                              } ?>> 使用Gravatar头像（推荐）<br/>
                <input type="radio" name="face_img" value="1" <?php if (!$faceCustom && $faceImgVal == '1') {
                    echo 'checked';
                                                              } ?>> 使用贴吧头像<br/>
                <input type="text" name="face_url" id="face_url_input" value="<?php echo htmlspecialchars($faceUrlVal, ENT_QUOTES, 'UTF-8'); ?>" placeholder="在此输入您自定义头像的url" class="form-control">
                <small class="help-block">提示：三者只能生效一个；输入 URL 或选择文件会取消上方选项，必须为图片直链</small>
                <input type="file" name="avatar_file" id="avatar_file_input" accept="image/*" style="margin-top:8px;">
                <small class="help-block" id="avatar_file_name"><?php
                    $curCustom = '';
                    if (strpos($faceUrlVal, '/source/avatars/custom/') === 0) {
                        $curCustom = basename(parse_url($faceUrlVal, PHP_URL_PATH));
                    }
                    echo $curCustom !== '' ? '当前已上传：' . htmlspecialchars($curCustom, ENT_QUOTES, 'UTF-8') : '未选择文件';
                ?></small>
            </td>
        </tr>
        <tr>
            <td>邮箱设置<br/>更改你在本站设置的邮箱地址</td>
            <td>
                <input type="text" name="mail" value="<?php echo $i['user']['email'] ?>" class="form-control" required>
            </td>
        </tr>
        <?php doAction('set_2'); ?>
    </tbody>
</table></div><input type="submit" class="btn btn-primary" value="提交更改">
<script>
(function () {
    var radios = document.querySelectorAll('input[name="face_img"]');
    var url = document.getElementById('face_url_input');
    var file = document.getElementById('avatar_file_input');
    var fileName = document.getElementById('avatar_file_name');
    function clearUrl() {
        url.value = '';
        if (file) {
            file.value = '';
        }
        if (fileName) {
            fileName.textContent = '未选择文件';
        }
    }
    for (var i = 0; i < radios.length; i++) {
        radios[i].addEventListener('change', clearUrl);
    }
    url.addEventListener('input', function () {
        if (url.value.trim() !== '') {
            for (var j = 0; j < radios.length; j++) {
                radios[j].checked = false;
            }
        }
    });
    if (file) {
        file.addEventListener('change', function () {
            if (file.files && file.files.length) {
                if (fileName) {
                    fileName.textContent = '已选择：' + file.files[0].name + '（保存后按用户 ID 重命名）';
                }
                for (var k = 0; k < radios.length; k++) {
                    radios[k].checked = false;
                }
            } else if (fileName) {
                fileName.textContent = '未选择文件';
            }
        });
    }
})();
</script>
<br/><br/><?php echo SYSTEM_FN ?> V<?php echo SYSTEM_VER  . ' ' . SYSTEM_VER_NOTE ?> // 作者: <a href="https://kenvix.com" target="_blank">Kenvix</a>  &amp; <a href="http://www.mokeyjay.com/" target="_blank">mokeyjay</a> &amp;  <a href="http://fyy1999.lofter.com/" target="_blank">FYY</a>
