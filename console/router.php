<?php
// Optional single-console LAN companion. Never install this file in htdocs.
if(PHP_SAPI!=='cli-server'){http_response_code(404);exit;}
ini_set('display_errors','0');
function stopLan($code=403){
 http_response_code($code);
 header('Content-Type: text/plain');
 exit('Console request unavailable.');
}
function privateAddress($ip){
 return filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_IPV4)&&
 preg_match('/^(?:127\.|10\.|192\.168\.|172\.(?:1[6-9]|2\d|3[01])\.)/D',$ip);
}
$expected=getenv('BILILITE_LAN_IP')?:'127.0.0.1';
$host=$expected.':'.$_SERVER['SERVER_PORT'];
if(!privateAddress($expected)||!privateAddress($_SERVER['REMOTE_ADDR'])||
 ($_SERVER['HTTP_HOST']??'')!==$host||!empty($_SERVER['HTTP_X_FORWARDED_FOR']))stopLan();
if(isset($_SERVER['HTTP_ORIGIN'])&&$_SERVER['HTTP_ORIGIN']!=='http://'.$host)stopLan();
if(isset($_SERVER['HTTP_SEC_FETCH_SITE'])&&!in_array($_SERVER['HTTP_SEC_FETCH_SITE'],['none','same-origin'],true))stopLan();
if(!in_array($_SERVER['REQUEST_METHOD'],['GET','HEAD','POST'],true))stopLan(405);
$path=explode('?',$_SERVER['REQUEST_URI'],2)[0];
$site=dirname(__DIR__).'/site';
define('BL_LAN',true);
if($path==='/'||$path==='/index.php'){
 if(($_GET['view']??'')==='testlii'){
  // The private console service never loads the account configuration.
  require $site.'/index.php';
 }else require $site.'/console.php';
 exit;
}
if(in_array($path,['/xl.php','/legacy.php','/flash.php','/console.php','/testlii.php'],true)){
 require $site.$path;
 exit;
}
if($_SERVER['REQUEST_METHOD']==='POST')stopLan(405);
if(preg_match('~^/(?:img/[A-Za-z0-9_-]+\.(?:png|gif|svg)|covers/BV[A-Za-z0-9]{10}\.jpg|css/[a-z]+\.css|js/(?:qrcode|phone|site|xl|basic)\.js|Console8\.swf|vlPlayer/skins/(?:2009HD|2010)/img/play\.png)$~D',$path)&&is_file($site.$path)){
 $types=['swf'=>'application/x-shockwave-flash','css'=>'text/css','png'=>'image/png','jpg'=>'image/jpeg','gif'=>'image/gif','svg'=>'image/svg+xml','js'=>'text/javascript'];
 header('Content-Type: '.$types[pathinfo($path,PATHINFO_EXTENSION)]);
 header('X-Content-Type-Options: nosniff');
 readfile($site.$path);exit;
}
// Serve only a prepared local MP4 with a validated public video identifier.
if(preg_match('~^/media/((?:BV[A-Za-z0-9]{10}|av[1-9][0-9]{0,17})-[1-9][0-9]{0,3}\.mp4)$~D',$path,$match)){
 $input=__DIR__.'/input/'.$match[1];
 if(!is_file($input)||is_link($input)||filesize($input)>134217728)stopLan(404);
 $length=filesize($input);$first=0;$last=$length-1;
 if(isset($_SERVER['HTTP_RANGE'])){
  if(!preg_match('/^bytes=(\d{1,10})-(\d{0,10})$/D',$_SERVER['HTTP_RANGE'],$m))stopLan(416);
  $first=(int)$m[1];if($m[2]!=='')$last=min($last,(int)$m[2]);
  if($first>$last)stopLan(416);
  http_response_code(206);header("Content-Range: bytes $first-$last/$length");
 }
 header('Content-Type: video/mp4');header('Accept-Ranges: bytes');header('X-Content-Type-Options: nosniff');
 header('Content-Length: '.($last-$first+1));
 if($_SERVER['REQUEST_METHOD']!=='HEAD'){
  $file=fopen($input,'rb');fseek($file,$first);stream_copy_to_stream($file,fopen('php://output','wb'),$last-$first+1);fclose($file);
 }
 exit;
}
if(!preg_match('~^/(?:vlPlayer/)?media/(BV[A-Za-z0-9]{10}|av[1-9][0-9]{0,17})-([1-9][0-9]{0,3})\.(flv|webm)$~D',$path,$matches))stopLan(404);
$webm=$matches[3]==='webm';
if(!$webm&&($_COOKIE['blflash']??'')!=='1')stopLan();
define('BL',1);
require $site.'/app/security.php';
require $site.'/app/base.php';
$id=$matches[1];$part=(int)$matches[2];
header($webm?'Content-Type: video/webm':'Content-Type: video/x-flv');
$file=$site.'/media/'.$id.'-'.$part.'.'.$matches[3];
if(is_file($file)&&!is_link($file)){
 header('Content-Length: '.filesize($file));readfile($file);exit;
}
if($_SERVER['REQUEST_METHOD']==='HEAD')exit;
if(!function_exists('proc_open'))stopLan(503);
$input=__DIR__.'/input/'.$id.'-'.$part.'.mp4';
if(is_file($input)&&!is_link($input)){
 if(filesize($input)>134217728)stopLan(413);
 $tmp=fopen($input,'rb');
}else{
 if(!function_exists('curl_init'))stopLan(503);
 $v=$part===1&&isset($byid[$id])?$byid[$id]:getvideo($id);
 $url=mediaURL($id,videoCid($v,$part));
 if(!$url)stopLan(404);
 // Bound the download, keep the signed URL out of process arguments and logs,
 // and never let the decoder open URLs or any secondary inputs.
 $tmp=tmpfile();
 if(!$tmp)stopLan(503);
 $bytes=0;$ch=curl_init($url);
 curl_setopt_array($ch,[CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_SSL_VERIFYPEER=>true,
  CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>6,CURLOPT_TIMEOUT=>90,
  CURLOPT_WRITEFUNCTION=>static function($ch,$data)use($tmp,&$bytes){
   $bytes+=strlen($data);
   return $bytes>134217728?0:fwrite($tmp,$data);
  }]);
 if(!curl_exec($ch)||curl_getinfo($ch,CURLINFO_RESPONSE_CODE)!==200||$bytes<16)stopLan(502);
 $input=stream_get_meta_data($tmp)['uri'];
}
if(!$tmp)stopLan(503);
rewind($tmp);
if(substr(fread($tmp,12),4,4)!=='ftyp')stopLan(502);
set_time_limit(0);
$command=['ffmpeg','-nostdin','-v','error','-threads','2','-protocol_whitelist','file','-f','mov','-enable_drefs','0','-use_absolute_path','0','-i',$input,
 '-map','0:v:0','-map','0:a:0?','-map_metadata','-1','-sn','-dn','-t','3600',
 '-vf','fps=15,scale=320:180:force_original_aspect_ratio=decrease,pad=320:180:(ow-iw)/2:(oh-ih)/2',
 '-pix_fmt','yuv420p'];
$command=array_merge($command,$webm?
 ['-c:v','libvpx','-deadline','realtime','-cpu-used','6','-b:v','300k','-g','30','-threads','2',
 '-c:a','libvorbis','-ar','22050','-ac','1','-b:a','40k','-f','webm','-live','1','pipe:1']:
 ['-c:v','flv','-b:v','340k','-g','30','-threads','2',
 '-c:a','libmp3lame','-ar','22050','-ac','1','-b:a','48k','-flvflags','no_duration_filesize','-f','flv','pipe:1']);
$proc=proc_open($command,[0=>$tmp,1=>['pipe','w'],2=>['file',PHP_OS_FAMILY==='Windows'?'NUL':'/dev/null','w']],$pipes,null,null,['bypass_shell'=>true]);
if(!is_resource($proc))stopLan(503);
try{
 $lead=fread($pipes[1],3);
 if($lead!==($webm?"\x1A\x45\xDF":'FLV'))stopLan(502);
 echo $lead;
 while(!feof($pipes[1])&&!connection_aborted()){
  $buf=fread($pipes[1],32768);
  if($buf===false)break;
  echo $buf;flush();
 }
}finally{
 fclose($pipes[1]);proc_terminate($proc);proc_close($proc);fclose($tmp);
}
