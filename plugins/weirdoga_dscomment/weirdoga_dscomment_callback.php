<?php
if (!defined('SYSTEM_ROOT')) { die('Insufficient Permissions'); } 

function callback_init() {
	option::add('weirdoga_dscomment_code', '');
	option::add('weirdoga_dscomment_title', '留言板');
}

function callback_remove() {
	global $m;
	option::del('weirdoga_dscomment_code');
	option::del('weirdoga_dscomment_title');
}
?>