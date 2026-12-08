<?php
declare(strict_types=1);
require __DIR__.'/config.php';
date_default_timezone_set('Asia/Tokyo');
ini_set('display_errors','0'); error_reporting(E_ALL);
ini_set('session.gc_maxlifetime',(string)SESSION_SECONDS);
session_set_cookie_params(['lifetime'=>SESSION_SECONDS,'path'=>'','secure'=>true,'httponly'=>true,'samesite'=>'Lax']);
session_start();
header('X-Content-Type-Options: nosniff'); header('X-Frame-Options: DENY'); header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
header('Cache-Control: no-store, private');
if (isset($_GET['lang']) && in_array($_GET['lang'],['ja','en','zh'],true)) $_SESSION['lang']=$_GET['lang'];
$lang=$_SESSION['lang']??'ja';
$dict=[
'ja'=>['title'=>'もんじゃ Dot 検証サイト','intro'=>'本サイトは、CodexによるWebシステム開発と、ChatGPT Dotによるログイン・ファイル検索・ダウンロードなどの業務自動化を実演するためのデモサイトです。掲載されているファイルはすべて架空のサンプルデータです。以下のデモ用アカウントで、どなたでもログインして動作を確認できます。','account'=>'デモ用アカウント','id'=>'ログインID','password'=>'パスワード','show'=>'パスワードを表示','login'=>'ログイン','logout'=>'ログアウト','bad'=>'ログインに失敗しました。認証情報を確認してください。','limit'=>'試行回数が多すぎます。しばらくしてから再試行してください。','prompts'=>'デモ用プロンプト / Demonstration Prompts','codex'=>'Codex開発指示（TXT）','codexdesc'=>'このWebサイトをCodexで開発するために使用した指示文です。開発環境のないPCでのWebシステム開発を実演できます。','dot'=>'Dotデモ指示（TXT）','dotdesc'=>'ChatGPT Dotに本サイトへのログイン、最新の仕訳明細CSVファイルの特定、ダウンロードを指示するためのプロンプトです。','files'=>'ファイル一覧','name'=>'ファイル名','type'=>'形式','modified'=>'更新日時','size'=>'サイズ','download'=>'ダウンロード','search'=>'検索','extension'=>'拡張子','all'=>'すべて','from'=>'更新日時 From','to'=>'更新日時 To','clear'=>'クリア','reload'=>'再読み込み','selectall'=>'表示中を全選択','zip'=>'選択ファイルをZIPダウンロード','nozip'=>'サーバーでZIP機能を利用できません。個別にダウンロードしてください。','empty'=>'該当するファイルはありません。','count'=>'件','per'=>'表示件数','previous'=>'前へ','next'=>'次へ','result'=>'表示','of'=>'全','invalid'=>'リクエストを処理できません。','sample'=>'すべて架空のサンプルデータです。'],
'en'=>['title'=>'Monja Dot demonstration site','intro'=>'This demo illustrates web development with Codex and business automation with ChatGPT Dot, including login, file search and downloads. All files are fictional samples. Anyone can sign in with the demonstration account below.','account'=>'Demonstration account','id'=>'Login ID','password'=>'Password','show'=>'Show password','login'=>'Log in','logout'=>'Log out','bad'=>'Login failed. Check your credentials.','limit'=>'Too many attempts. Try again later.','prompts'=>'Demonstration Prompts','codex'=>'Codex development instructions (TXT)','codexdesc'=>'Instructions used to develop this site with Codex, demonstrating web development without a development environment.','dot'=>'Dot demonstration prompt (TXT)','dotdesc'=>'A prompt for ChatGPT Dot to log in, identify the newest journal CSV, and download it.','files'=>'Files','name'=>'File name','type'=>'Type','modified'=>'Last modified','size'=>'Size','download'=>'Download','search'=>'Search','extension'=>'Extension','all'=>'All','from'=>'Modified from','to'=>'Modified to','clear'=>'Clear','reload'=>'Reload','selectall'=>'Select all shown','zip'=>'Download selected as ZIP','nozip'=>'ZIP is unavailable on this server. Download files individually.','empty'=>'No matching files.','count'=>'files','per'=>'Per page','previous'=>'Previous','next'=>'Next','result'=>'Showing','of'=>'of','invalid'=>'Unable to process request.','sample'=>'All data is fictional.'],
'zh'=>['title'=>'Monja Dot 演示网站','intro'=>'本网站演示使用 Codex 开发网站，以及使用 ChatGPT Dot 登录、搜索和下载文件等业务自动化。所有文件均为虚构示例。任何人都可以使用以下演示账户登录。','account'=>'演示账户','id'=>'登录 ID','password'=>'密码','show'=>'显示密码','login'=>'登录','logout'=>'退出','bad'=>'登录失败，请检查账户信息。','limit'=>'尝试次数过多，请稍后再试。','prompts'=>'演示提示词 / Demonstration Prompts','codex'=>'Codex 开发指示（TXT）','codexdesc'=>'用于通过 Codex 开发本网站的指示，演示无需开发环境的网站开发。','dot'=>'Dot 演示指示（TXT）','dotdesc'=>'用于指示 ChatGPT Dot 登录、查找最新的分录 CSV 文件并下载的提示词。','files'=>'文件列表','name'=>'文件名','type'=>'格式','modified'=>'更新时间','size'=>'大小','download'=>'下载','search'=>'搜索','extension'=>'扩展名','all'=>'全部','from'=>'更新时间起','to'=>'更新时间止','clear'=>'清除','reload'=>'刷新','selectall'=>'选择当前全部','zip'=>'打包下载所选文件','nozip'=>'服务器不支持 ZIP，请逐个下载。','empty'=>'没有符合条件的文件。','count'=>'个文件','per'=>'每页数量','previous'=>'上一页','next'=>'下一页','result'=>'显示','of'=>'共','invalid'=>'无法处理请求。','sample'=>'所有数据均为虚构示例。']];
function t(string $s): string { global $dict,$lang; return $dict[$lang][$s]??$s; }
function h($s): string { return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function csrf(): string { return $_SESSION['csrf']??=bin2hex(random_bytes(32)); }
function check_csrf(): void { if (!isset($_POST['csrf']) || !hash_equals(csrf(),(string)$_POST['csrf'])) { http_response_code(403); exit(h(t('invalid'))); } }
function log_event(string $event,string $file='', $size=null,string $result=''): void {
 static $rid=null; $rid ??= bin2hex(random_bytes(8)); $dir=__DIR__.'/logs';
 $entry=['time'=>date('Y-m-d H:i:s'),'event'=>$event,'user'=>$_SESSION['user']??'','file'=>$file,'size'=>$size,'result'=>$result,'request_id'=>$rid];
 @file_put_contents($dir.'/'.date('Y-m-d').'.log',json_encode($entry,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE)."\n",FILE_APPEND|LOCK_EX);
 if (random_int(1,50)===1) foreach(array_merge(glob($dir.'/*.log')?:[],glob($dir.'/rate-*.json')?:[]) as $f) if(filemtime($f)<time()-LOG_DAYS*86400) @unlink($f);
}
function require_login(): void { if(empty($_SESSION['user']) || empty($_SESSION['active']) || $_SESSION['active']<time()-SESSION_SECONDS) { log_event('unauthorized','','','denied'); unset($_SESSION['user']); header('Location: index.php'); exit; } $_SESSION['active']=time(); }
function valid_file(string $name): ?string {
 if($name==='' || $name[0]==='.' || preg_match('/[\x00-\x1f\x7f\\\\\/]/',$name) || !in_array(strtolower(pathinfo($name,PATHINFO_EXTENSION)),ALLOWED_EXTENSIONS,true)) return null;
 $dir=realpath(__DIR__.'/download'); $path=__DIR__.'/download/'.$name;
 if(is_link($path) || !is_file($path)) return null; $real=realpath($path);
 return $real!==false && dirname($real)===$dir ? $real : null;
}
function human_size(int $n): string { $u=['B','KB','MB','GB']; $i=0; while($n>=1024 && $i<3){$n/=1024;$i++;} return ($i?number_format($n,1):$n).' '.$u[$i]; }
function page_start(): void { global $lang; echo '<!doctype html><html lang="'.h($lang).'"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Monja Dot Test</title><link rel="stylesheet" href="assets/style.css"><script defer src="assets/app.js"></script></head><body><header><div><strong>Monja Dot Test</strong><small>AI Agent Demonstration</small></div><nav><span>言語 / Language / 语言: </span><a href="?lang=ja">日本語</a> · <a href="?lang=en">English</a> · <a href="?lang=zh">中文</a>'; if(!empty($_SESSION['user'])) echo ' <form method="post" action="logout.php"><input type="hidden" name="csrf" value="'.h(csrf()).'"><button type="submit">'.h(t('logout')).'</button></form>'; echo '</nav></header><main>'; }
function page_end(): void { echo '</main><footer>Monja Dot Test · AI Agent Demonstration</footer></body></html>'; }
