<?php
// BiliLite. Adapted from the MidLii page structure and Syugen's lookup model.
defined('BL') or exit;
require_once __DIR__.'/labs.php';
require_once __DIR__.'/players.php';
date_default_timezone_set('Asia/Shanghai');
function arg($k,$default=''){return isset($_GET[$k])&&is_string($_GET[$k])?trim($_GET[$k]):$default;}
function e($s){return htmlspecialchars((string)$s, ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function num($n){return number_format((int)$n);}
function url($a){return '?'.http_build_query($a,'','&',PHP_QUERY_RFC3986);}
function linkto($a){return e(url($a));}
function vid($s){return is_string($s)&&preg_match('/^(?:BV[A-Za-z0-9]{10}|av[1-9][0-9]{0,17})$/D',$s);}
function digits($s){return (is_int($s)||is_string($s))&&preg_match('/^[1-9][0-9]{0,17}$/D',(string)$s);}
function refid($id){return substr($id,0,2)==='BV'?'bvid='.$id:'aid='.substr($id,2);}
function original($id,$p=1){return 'https://www.bilibili.com/video/'.$id.'/?p='.(int)$p;}
function embed($id,$p=1){return 'https://player.bilibili.com/player.html?'.refid($id).'&p='.(int)$p.'&danmaku=0&autoplay=0';}
function watch($v){return linkto(['view'=>'watch','v'=>$v['id']]);}
function thumb($path,$face=false){
 $path=preg_replace('~^(?:http:)?//~','https://',(string)$path);
 if(!publicImage($path))return '';
 return $path.($face?'@96w_96h_1c.jpg':'@320w_180h_1c.jpg');
}
function api($path){
 static $end;
 if(!isset($end))$end=microtime(true)+9;
 $isMedia=strpos($path,'player/playurl?')===0;
 $remaining=$isMedia?12000:(int)(1000*($end-microtime(true)));
 if($remaining<500)return null;
 if(!preg_match('~^(?:web-interface/(?:popular|view|search/type|search/all/v2|search/square|card|index/top/feed/rcmd|ranking/region|archive/related)|player/(?:playurl|v2|videoshot)|v2/reply)\?[^\s#]+$~D',$path))return null;
 if(!function_exists('curl_init')||!empty($GLOBALS['offline']))return null;
 $c=curl_init('https://api.bilibili.com/x/'.$path);
 $s='';
 curl_setopt_array($c,[CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT_MS=>min($isMedia?6000:3500,$remaining),CURLOPT_TIMEOUT_MS=>min($isMedia?11500:7500,$remaining),
 CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_ENCODING=>'',
 CURLOPT_USERAGENT=>'BiliLite/3.0 (public video viewer)',CURLOPT_HTTPHEADER=>['Accept: application/json'],
 CURLOPT_WRITEFUNCTION=>function($c,$x)use(&$s){if(strlen($s)+strlen($x)>2097152)return 0;$s.=$x;return strlen($x);}]);
 $ok=curl_exec($c)&&curl_getinfo($c,CURLINFO_RESPONSE_CODE)==200;
 curl_close($c);
 $d=$ok?json_decode($s,true,64,JSON_BIGINT_AS_STRING):null;
 return ($d['code']??-1)===0&&is_array($d['data']??null)?$d['data']:null;
}
function clean($s){return html_entity_decode(strip_tags((string)$s),ENT_QUOTES|ENT_HTML5,'UTF-8');}
function seconds($v){$n=0;foreach(explode(':',(string)$v) as $t)$n=$n*60+(int)$t;return max(0,$n);}
function duration($n){$n=seconds($n);return ($n>=3600?floor($n/3600).':':'').sprintf('%02d:%02d',floor($n/60)%60,$n%60);}
function normalized($v){
 $id=$v['bvid']??'';if(!vid($id)||empty($v['title']))return null;
 $s=$v['stat']??[];$o=$v['owner']??[];
 $x=['id'=>$id,'aid'=>(string)($v['aid']??$v['id']??''),'title'=>clean($v['title']),
 'mid'=>(string)($o['mid']??$v['mid']??''),'author'=>clean($o['name']??$v['author']??'Bilibili'),
 'pic'=>thumb($v['pic']??''),'face'=>thumb($o['face']??$v['upic']??'',true),
 'views'=>(int)($s['view']??$v['play']??0),'replies'=>(int)($s['reply']??$v['review']??0),
 'likes'=>(int)($s['like']??$v['like']??0),'duration'=>$v['duration']??0,
 'date'=>(int)($v['pubdate']??strtotime($v['create']??'')),'desc'=>(string)($v['desc']??$v['description']??''),
 'cat'=>(int)($v['tid']??0),'cid'=>(string)($v['cid']??''),'pages'=>$v['pages']??[]];
 if(isset($GLOBALS['byid'][$id])){
 $a=$GLOBALS['byid'][$id];$x['cat']=$a['cat'];$x['en']=$a['en'];$x['pic']=$a['pic'];$x['face']=$a['face']?:$x['face'];
 }
 return $x;
}
function many($rows,$limit=20){
 $out=[];foreach((array)$rows as $r){if(!is_array($r))continue;$v=normalized($r);if($v)$out[$v['id']]=$v;if(count($out)>=$limit)break;}return array_values($out);
}
function feed($p){
 $d=api('web-interface/index/top/feed/rcmd?ps=16'.($p>1?'&fresh_idx='.$p:''));
 return many($d['item']??[],16);
}
function searchapi($q,$p=1,$channel=false){
 return api('web-interface/search/type?search_type='.($channel?'bili_user':'video').'&keyword='.rawurlencode($q).($p>1?'&page='.$p:''));
}
// Combined search separates videos from accounts, shows, ads and other cards.
function videoGroup($data){
 if(!is_array($data['result']??null))return null;
 foreach($data['result'] as $group){
  if(($group['result_type']??null)!=='video'||!is_array($group['data']??null))continue;
  return ['result'=>$group['data'],'numPages'=>(int)($data['pageinfo']['video']['pages']??$data['numPages']??1)];
 }
 return null;
}
function xlSearch($term,$batch){
 $data=api('web-interface/search/all/v2?keyword='.rawurlencode($term).($batch>1?'&page='.(int)$batch:''));
 $videos=videoGroup($data);
 if($videos!==null&&many($videos['result'],1))return $videos;
 $backup=searchapi($term,$batch);
 return is_array($backup['result']??null)?$backup:$videos;
}
function xlVideoLink($q){
 if(!preg_match('~^(?:(?:https?://)?(?:(?:www|m)\.)?bilibili\.com/video/)?(BV[a-z0-9]{10}|av[1-9][0-9]{0,17})(?:[/?#].*)?$~iD',$q,$m))return null;
 $id=(strtolower(substr($m[1],0,2))==='bv'?'BV':'av').substr($m[1],2);
 $part=preg_match('~[?&]p=([1-9][0-9]{0,3})(?:[&#]|$)~',$q,$page)?(int)$page[1]:1;
 return [$id,$part];
}
function consoleBrowser($agent){
 return preg_match('/\b(?:PLAYSTATION\s*3|PS3|Nintendo Wii(?!\s*U)|Wii(?!\s*U))\b/i',substr($agent,0,512))===1;
}
function partNumber($s){
 return is_string($s)&&preg_match('/^[1-9][0-9]{0,3}$/D',$s)?(int)$s:0;
}
function videoCid($v,$part){
 $cid=$v['pages'][$part-1]['cid']??($part===1?($v['cid']??''):'');
 return digits($cid)?(string)$cid:'';
}
function mediaURL($id,$cid){
 if(!vid($id)||!digits($cid))return '';
 $d=api('player/playurl?'.refid($id).'&cid='.$cid.'&qn='.lab('quality').'&fnval=1&platform=html5');
 $src=$d['durl'][0]['url']??'';
 if(($d['format']??'')!=='mp4'||!is_array($d['durl']??null)||count($d['durl'])!==1||!empty($d['is_preview'])||!allowedStream($src))return '';
 return $src;
}
function getvideo($id){
 $d=api('web-interface/view?'.refid($id));$v=$d?normalized($d):null;
 if($v&&((substr($id,0,2)==='BV'&&$v['id']!==$id)||(substr($id,0,2)==='av'&&$v['aid']!==substr($id,2))))$v=null;
 if(!$v&&!isset($GLOBALS['byid'][$id])){
  require_once __DIR__.'/Popular.php';
  foreach(savedPopular() as $entry)if($entry['id']===$id)return $entry;
 }
 return $v?:($GLOBALS['byid'][$id]??['id'=>$id,'aid'=>substr($id,0,2)==='av'?substr($id,2):'','cid'=>'','mid'=>'','title'=>$id,'author'=>'Bilibili','desc'=>'Video details unavailable. Try the official player.','views'=>0,'likes'=>0,'replies'=>0,'duration'=>0,'date'=>0,'pic'=>'','face'=>'']);
}
function getchan($v){return linkto(['view'=>'channel','mid'=>$v['mid'],'name'=>$v['author'],'v'=>$v['id']]);}
function datefmt($v){return $v['date']?date('M j, Y',$v['date']):'Bilibili';}
function nameOf($v){$title= !$GLOBALS['cn']&&!empty($v['en'])?$v['en']:$v['title'];return lab('cleanTitle')?(trim(preg_replace('/#[^\s#]+#?/u','',$title))?:$title):$title;}
function avatar($v,$size=64){
 $pic=lab('defaultFace')?'':($v['face']??'');
 return $pic&&!$GLOBALS['plain']?'<img class="portrait" alt="" src="'.e($pic).'" width="'.$size.'" height="'.$size.'">':'<span class="anon" style="width:'.$size.'px;height:'.$size.'px;line-height:'.$size.'px">BL</span>';
}
function tr($a,$b){return $GLOBALS['cn']?$b:$a;}
// Preferences select fixed, local templates only.
$xl=($_COOKIE['blxl']??(smartTV()?'1':'0'))==='1';
function earlyBrowser(){
 return preg_match('~(?:MSIE[ /][1-4](?:\.|;|$)|Microsoft Internet Explorer [1-4]|Firefox/[12]\.|^Mozilla/1\.0 .*Windows)~i',substr($_SERVER['HTTP_USER_AGENT']??'',0,512))===1;
}
$miku=($_COOKIE['blbitview']??'')==='miku';
$bili10=($_COOKIE['blbitview']??'')==='bili10';
$era=$miku||$bili10;
$bv10=($_COOKIE['blbitview']??'')==='2';
$bitview=$bv10||($_COOKIE['blbitview']??'')==='1';
// 'auto' preserves previous installations. An explicit choice is independent of page layout.
function playerSkin($choice,$layout){
 if($choice==='classic'||$choice==='biliMiku'||nicoSkin($choice))return $choice;
 if($choice==='2009')return 'bv09';
 if($choice==='2010')return 'bv10';
 if($layout==='miku')return 'biliMiku';
 return $layout==='2'?'bv10':($layout==='1'?'bv09':'classic');
}
function nicoSkin($style){return $style==='nicoMarch'||$style==='nicoJune'||$style==='nicoZero';}
$htmlSkin=playerSkin($_COOKIE['blHtmlYear']??'auto',$_COOKIE['blbitview']??'0');
if($bili10&&($_COOKIE['blHtmlYear']??'auto')==='auto')$htmlSkin='bili20100601';
$flash10=flashBuild($_COOKIE['blTenYear']??'')?:'bili20181010';
if(archiveChoice($_COOKIE['blHtmlYear']??''))$htmlSkin=$_COOKIE['blHtmlYear'];
if(arg('player')==='html'&&($_COOKIE['blflash']??'')==='10')$htmlSkin=$flash10;
$flashSkin=playerSkin($_COOKIE['blFlashYear']??'auto',$_COOKIE['blbitview']??'0');
// Keep the original mark and recolor only its dark lettering with the theme.
function bitviewLogo($width=104,$height=40){
 return '<span class="bvLogo"><img width="'.$width.'" height="'.$height.'" src="img/bitlite.png" alt="BiliLite"><span aria-hidden="true"></span></span>';
}
$brandImage=$bitview?'img/bitlite.png':'img/logo.png';
function oldChrome(){
 return (bool)preg_match('~\b(?:Chrome|Chromium)/([1-9]|1[0-9]|2[0-5])\.~i',substr($_SERVER['HTTP_USER_AGENT']??'',0,512));
}
function preparedVideo($id,$part){
 if(!vid($id)||!partNumber((string)$part))return '';
 $path='media/'.$id.'-'.$part;
 if(defined('BL_LAN'))return $path.'.webm';
 foreach(['.webm','.mp4'] as $ext){
  $local=dirname(__DIR__).'/'.$path.$ext;
  if(is_file($local)&&!is_link($local))return $path.$ext;
 }
 return '';
}
$low=($_COOKIE['blcpu']??'')==='1';
$plain=($_COOKIE['blplain']??'')==='1';$cn=($_COOKIE['blcn']??($era&&!$xl?'1':''))==='1';
$catalog=json_decode(file_get_contents(__DIR__.'/catalog.json'),true);$byid=[];
if($era)$catalog=array_merge($catalog,json_decode(file_get_contents(__DIR__.'/eraCatalog.json'),true)?:[]);
foreach($catalog as &$v){
 $v['pic']='covers/'.$v['id'].'.jpg';$f='faces/'.$v['mid'].'.jpg';$v['face']=is_file(__DIR__.'/../'.$f)?$f:'';
 $byid[$v['id']]=$v;
}
unset($v);
$categories=[1=>'Film & Animation',223=>'Autos & Vehicles',3=>'Music',217=>'Pets & Animals',234=>'Sports',160=>'Travel & Events',4=>'Gaming',21=>'People & Blogs',138=>'Comedy',5=>'Entertainment',202=>'News & Politics',155=>'Howto & Style',36=>'Education',188=>'Science & Technology',250=>'Nonprofits & Activism',211=>'Food'];
function flashEnabled(){return runtimeName()!=='HTML5';}
function flashReady($id,$part){
 return vid($id)&&partNumber((string)$part)&&(runtimeName()==='Flash 10'||defined('BL_LAN')||is_file(__DIR__.'/../media/'.$id.'-'.$part.'.flv'));
}
function flashFrame($id,$part){
 if(runtimeName()==='Flash 10'){
  echo '<iframe class="flashFrame" title="Bilibili Flash 10" frameborder="0" scrolling="no" src="flash10.php'.linkto(['v'=>$id,'p'=>$part]).'"></iframe>';
  return;
 }
 echo '<iframe class="flashFrame" title="BiliLite Flash 8" frameborder="0" scrolling="no" src="flash.php'.linkto(['v'=>$id,'p'=>$part]).'"></iframe>';
}
function discoveryItem($v){
 return ['id'=>$v['id'],'mid'=>$v['mid'],'part'=>1,'pic'=>$v['pic'],'title'=>nameOf($v),'author'=>creatorName($v['author'],$v['mid']),
  'category'=>(int)($v['cat']??0),'duration'=>duration($v['duration']),'date'=>datefmt($v),'views'=>viewsText($v['views']),'likes'=>(int)$v['likes']];
}
