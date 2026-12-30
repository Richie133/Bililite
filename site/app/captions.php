<?php
defined('BL') or exit;
// Accept only Bilibili's explicit public JSON tracks. Clients cannot supply a URL.
function captionSource($url){
 if(!is_string($url)||strlen($url)>2048)return '';
 $url=preg_replace('~^(?:http:)?//~','https://',$url);
 return preg_match('~^https://(?:i[0-9]{1,2}|aisubtitle)\.hdslb\.com/bfs/(?:ai_?subtitle|subtitle)/[a-zA-Z0-9_/-]+\.json(?:\?[a-zA-Z0-9_.%=&+-]+)?$~D',$url)?$url:'';
}
function captionRows($source){
 $rows=[];$last=-1;
 foreach(array_slice(is_array($source)?$source:[],0,3000) as $r){
  if(!is_array($r)||!is_numeric($r['from']??null)||!is_numeric($r['to']??null)||!is_string($r['content']??null))continue;
  $start=(float)$r['from'];$end=(float)$r['to'];
  if($start<0||$start<$last||$end<=$start||$end>86400||strlen($r['content'])>900)continue;
  $rows[]=[$start,$end,$r['content']];$last=$start;
 }
 return $rows;
}
function captionData($id,$cid){
 if(lab('captions')==='off'||!function_exists('curl_init'))return [];
 $meta=api('player/v2?'.refid($id).'&cid='.$cid);
 if(!empty($meta['need_login_subtitle']))return [];
 $src='';$label='';
 foreach(($meta['subtitle']['subtitles']??[]) as $track){
  if(lab('manualCC')&&(!empty($track['ai_type'])||strpos($track['lan']??'','ai-')===0))continue;
  $url=captionSource($track['subtitle_url']??'');if(!$url)continue;
  $src=$url;$label=(string)($track['lan_doc']??'CC');
  if(strpos($track['lan']??'',$GLOBALS['cn']?'zh':'en')===0)break;
 }
 if(!$src)return [];
 $ch=curl_init($src);$body='';
 curl_setopt_array($ch,[CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT_MS=>2000,CURLOPT_TIMEOUT_MS=>4000,
  CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_ENCODING=>'',
  CURLOPT_WRITEFUNCTION=>function($c,$x)use(&$body){if(strlen($body)+strlen($x)>1048576)return 0;$body.=$x;return strlen($x);}]);
 $ok=curl_exec($ch)&&curl_getinfo($ch,CURLINFO_RESPONSE_CODE)===200;
 curl_close($ch);
 return $ok?['label'=>$label,'rows'=>captionRows(json_decode($body,true,16)['body']??[])]:[];
}
