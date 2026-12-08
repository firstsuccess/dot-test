<?php
require __DIR__.'/common.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
check_csrf(); log_event('logout','','','success'); $_SESSION=[];
if(ini_get('session.use_cookies')){ $p=session_get_cookie_params();setcookie(session_name(),'', ['expires'=>time()-3600,'path'=>$p['path'],'domain'=>$p['domain'],'secure'=>$p['secure'],'httponly'=>true,'samesite'=>'Lax']); }
session_destroy();header('Location: index.php');
