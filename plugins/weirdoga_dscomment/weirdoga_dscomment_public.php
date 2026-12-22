<?php if (!defined('SYSTEM_ROOT')) { die('Insufficient Permissions'); }
loadhead();
$dsCode  = (string)option::get('weirdoga_dscomment_code');
$dsTitle = (string)option::get('weirdoga_dscomment_title');
?>
<?php if ($dsTitle !== '') { ?><h2><?php echo htmlspecialchars($dsTitle, ENT_QUOTES, 'UTF-8') ?></h2><?php } ?>
<?php
if (trim($dsCode) !== '' && strpos($dsCode, '未设置多说代码') === false) {
	echo $dsCode;
} elseif (defined('ROLE') && ROLE == 'admin') {
	echo '<div class="alert alert-info">留言板尚未配置。请前往 <a href="index.php?mod=admin:setplug&plug=weirdoga_dscomment">插件设置</a> 粘贴评论组件代码。</div>';
}
?>
<br/><br/>
<?php echo SYSTEM_FN ?> V<?php echo SYSTEM_VER ?> // 作者: <a href="http://zhizhe8.net" target="_blank">无名智者</a> @ <a href="http://www.stus8.com/forum.php" target="_blank">StusGame GROUP</a> &amp; <a href="http://www.longtings.com/" target="_blank">mokeyjay</a>
<?php 
	$icp=option::get('icp');
		if (!empty($icp)) {
			echo ' | <a href="http://www.miitbeian.gov.cn/" target="_blank">'.$icp.'</a>';
		}
    echo '<br/>'.option::get('footer');
    doAction('footer');
?>