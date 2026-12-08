<?php
require __DIR__.'/common.php';
if(!empty($_SESSION['user']) && ($_SESSION['active']??0)>=time()-SESSION_SECONDS){header('Location: files.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 check_csrf();
 // A locked per-client counter stored outside the public download directory.
 $key=hash('sha256',$_SERVER['REMOTE_ADDR']??'unknown'); $rate=__DIR__.'/logs/rate-'.$key.'.json';
 $fp=@fopen($rate,'c+'); $blocked=false;
 if($fp && flock($fp,LOCK_EX)){ $data=json_decode(stream_get_contents($fp),true)?:['start'=>time(),'count'=>0]; if(time()-$data['start']>=900)$data=['start'=>time(),'count'=>0]; $blocked=$data['count']>=10;
  $ok=!$blocked && hash_equals(DEMO_USER,(string)($_POST['id']??'')) && password_verify((string)($_POST['password']??''),password_hash('demo', PASSWORD_DEFAULT));
  if(!$ok && !$blocked)$data['count']++; if($ok)$data=['start'=>time(),'count'=>0]; ftruncate($fp,0);rewind($fp);fwrite($fp,json_encode($data));fflush($fp);flock($fp,LOCK_UN);fclose($fp);
 } else { if($fp) fclose($fp); $ok=false; $blocked=true; }
 if($ok){session_regenerate_id(true);$_SESSION['user']=DEMO_USER;$_SESSION['active']=time();log_event('login_success','','','success');header('Location: files.php');exit;}
 log_event('login_failure','','',$blocked?'rate_limited':'failure'); $error=t($blocked?'limit':'bad');
}
page_start(); ?>
<div class="login"><h1><?=h(t('title'))?></h1><section class="card"><p><?=h(t('intro'))?></p><div class="credentials"><strong><?=h(t('account'))?></strong><br><?=h(t('id'))?>：demo<br><?=h(t('password'))?>：demo</div><?php if($error):?><p class="error" role="alert"><?=h($error)?></p><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf())?>"><p class="field"><label for="id"><?=h(t('id'))?></label><input id="id" name="id" type="text" autocomplete="username" required></p><p class="field"><label for="password"><?=h(t('password'))?></label><input id="password" name="password" type="password" autocomplete="current-password" required></p><p><input type="checkbox" id="show-password"> <label for="show-password"><?=h(t('show'))?></label></p><button><?=h(t('login'))?></button></form></section><section class="card prompts"><h2><?=h(t('prompts'))?></h2><p><a href="codex開発指示.txt" download><?=h(t('codex'))?></a><br><?=h(t('codexdesc'))?></p><p><a href="dotデモ指示.txt" download><?=h(t('dot'))?></a><br><?=h(t('dotdesc'))?></p></section><p class="muted"><?=h(t('sample'))?></p></div><?php page_end();
