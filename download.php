<?php
require __DIR__.'/common.php'; require_login();
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;} check_csrf();
function fail_request(string $event,string $name=''): never { log_event($event,$name,null,'failure');http_response_code(400);exit(h(t('invalid'))); }
function send_file(string $path,string $name,string $type): bool {
 $size=filesize($path); header('Content-Type: '.$type);header('Content-Length: '.$size);
 header("Content-Disposition: attachment; filename=\"download.\"; filename*=UTF-8''".rawurlencode($name));
 $fp=fopen($path,'rb'); if(!$fp)return false; $sent=fpassthru($fp);fclose($fp);return $sent===$size;
}
if(isset($_POST['single'])){
 $name=(string)$_POST['single'];log_event('download_request',$name,null,'requested');$path=valid_file($name);if(!$path)fail_request('download_result',$name);
 $types=['csv'=>'text/csv; charset=UTF-8','xlsx'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet','pdf'=>'application/pdf','docx'=>'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];$ext=strtolower(pathinfo($name,PATHINFO_EXTENSION));$size=filesize($path);$ok=send_file($path,$name,$types[$ext]??'application/octet-stream');log_event('download_result',$name,$size,$ok?'success':'failure');exit;
}
log_event('zip_request','','','requested');$names=$_POST['files']??[];if(!class_exists('ZipArchive') || !is_array($names) || count($names)<1 || count($names)>MAX_ZIP_FILES)fail_request('zip_result');
$paths=[];$bytes=0;foreach(array_unique($names) as $name){if(!is_string($name) || !($path=valid_file($name)))fail_request('zip_result');$bytes+=filesize($path);if($bytes>MAX_ZIP_BYTES)fail_request('zip_result');$paths[$name]=$path;}
$tmp=tempnam(sys_get_temp_dir(),'monja-');if($tmp===false)fail_request('zip_result');register_shutdown_function(static function () use ($tmp): void { if(is_file($tmp)) @unlink($tmp); });$zip=new ZipArchive();$ok=$zip->open($tmp,ZipArchive::OVERWRITE)===true;if($ok){foreach($paths as $name=>$path)if(!$zip->addFile($path,$name)){$ok=false;break;}$ok=$zip->close() && $ok;}
if(!$ok){@unlink($tmp);fail_request('zip_result');}$size=filesize($tmp);$ok=send_file($tmp,'files.zip','application/zip');@unlink($tmp);log_event('zip_result',implode(', ',array_keys($paths)),$size,$ok?'success':'failure');
