<?php
/**
 * VAPTCHA V4 前端
 */
?>
<!--该网站正在使用 seth_vaptcha 插件-->

<style>
  .vaptcha-container {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
  }

  .vaptcha-container .vaptcha-btn {
    min-width: 200px;
    height: 40px;
    padding: 0 18px;
    border: 1px solid #1c6fd0;
    border-radius: 4px;
    background: #2d8cf0;
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 600;
    line-height: 38px;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(45, 140, 240, .35);
    transition: background .2s, box-shadow .2s;
  }

  .vaptcha-container .vaptcha-btn:hover:not(:disabled) {
    background: #1c7ae0;
    box-shadow: 0 3px 8px rgba(45, 140, 240, .45);
  }

  .vaptcha-container .vaptcha-btn:disabled {
    background: #9dc8f5;
    border-color: #9dc8f5;
    cursor: default;
    box-shadow: none;
  }

  .vaptcha-container .vaptcha-text {
    font-family: sans-serif;
    font-size: 12px;
    color: #666666;
  }

  .vaptcha-container .vaptcha-text.ok {
    color: #2e9d4f;
  }

  .vaptcha-container .vaptcha-text.err {
    color: #cc0000;
  }

  /* 验证弹层置顶 */
  #vaptcha_iframe_overlay {
    z-index: 100000 !important;
  }
</style>
<div id="vaptcha-container" class="vaptcha-container" style="min-height:40px;">
  <button type="button" id="vaptcha-btn" class="vaptcha-btn">点击完成人机验证</button>
  <span id="vaptcha-status" class="vaptcha-text"></span>
</div>

<script src="https://c4.vaptcha.com/src/v4.js"></script>
<script type="text/javascript">
$(function () {
    var container = document.getElementById('vaptcha-container');
    var form = container ? container.closest('form') : null;
    var $submit = form ? $(form).find('button[type="submit"], input[type="submit"]') : $();
    var $vbtn = $('#vaptcha-btn');
    var $status = $('#vaptcha-status');
    var hasToken = false;

    function setHidden(name, value) {
        if (!form) {
            return;
        }
        var el = form.querySelector('input[name="' + name + '"]');
        if (!el) {
            el = document.createElement('input');
            el.type = 'hidden';
            el.name = name;
            form.appendChild(el);
        }
        el.value = value || '';
    }

    function setStatus(text, cls) {
        $status.text(text).removeClass('ok err');
        if (cls) {
            $status.addClass(cls);
        }
    }

    function onPass(data, obj) {
        if (hasToken) {
            return;
        }
        data = data || {};
        setHidden('vaptcha_token', data.token);
        setHidden('vaptcha_knock', data.knock);
        setHidden('vaptcha_dfu', data.dfu);
        setHidden('vaptcha_ip', data.ip);
        setHidden('vaptcha_server', (obj.options && obj.options.serverUrl) || 'https://v41.vaptcha.com');
        hasToken = !!data.token;
        if (hasToken) {
            setStatus('验证完成', 'ok');
            $vbtn.text('✓ 验证通过').attr('disabled', true);
            $submit.attr('disabled', false);
        }
    }

    $submit.attr('disabled', true);
    vaptcha({
        vid: '<?php echo option::xget('seth_vaptcha', 'id') ?>',
        mode: 'click',
        scene: 0,
        container: '#vaptcha-container',
        area: 'auto',
        lang: 'zh-CN'
    }).then(function (vaptchaObj) {
        $vbtn.on('click', function () {
            $vbtn.attr('disabled', true);
            setStatus('验证中...');
            // 强制使用页面内 iframe 覆盖层，禁止 SDK 打开新标签页
            var oldOpen = window.open;
            var restoreOpen = function () { window.open = oldOpen; };
            window.open = function () { return null; };
            vaptchaObj.validate().then(function (data) {
                restoreOpen();
                onPass(data, vaptchaObj);
                if (!hasToken) {
                    setStatus('验证未通过，请重试', 'err');
                    $vbtn.attr('disabled', false);
                }
            }, function () {
                restoreOpen();
                setStatus('验证已取消或失败，请重试', 'err');
                $vbtn.attr('disabled', false);
            });
        });
        vaptchaObj.listen('pass', function (data) {
            onPass(data, vaptchaObj);
        });
    }).catch(function (e) {
        setStatus('VAPTCHA 加载失败：' + (e && e.message ? e.message : e), 'err');
    });
});
</script>
<br />
