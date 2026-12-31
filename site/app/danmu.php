<?php
defined('BL') or exit;

// Read only the regular text records we use. No DTDs, entities from files,
// executable comments or user identifiers are forwarded to the browser.
function dmRows($xml,$cid,$limit) {
 if (!is_string($xml) || strlen($xml)>2097152 ||
     !preg_match('~<chatid>\s*'.preg_quote($cid,'~').'\s*</chatid>~',$xml) ||
     strpos($xml,'</i>')===false || stripos($xml,'<!DOCTYPE')!==false) return null;
 $rows=[];$offset=0;$seen=0;
 $pattern='~<d\s+p="([0-9]{1,7}(?:\.[0-9]{1,8})?),([1-6]),(\d{1,3}),(\d{1,8}),[^"<>]{1,192}"\s*>([^<]{1,1024})</d>~';
 while ($seen++<10000 && preg_match($pattern,$xml,$m,PREG_OFFSET_CAPTURE,$offset)) {
  $offset=$m[0][1]+strlen($m[0][0]);
  $text=html_entity_decode($m[5][0],ENT_QUOTES|ENT_XML1|ENT_SUBSTITUTE,'UTF-8');
  $text=trim(preg_replace('/[\x00-\x1f\x7f]+/',' ',$text));
  if (!preg_match('/^.{1,80}/us',$text,$clean))continue;
  $rows[]=[(int)round(1000*(float)$m[1][0]),(int)$m[2][0],min(16777215,(int)$m[4][0]),$clean[0],max(12,min(64,(int)$m[3][0]))];
 }
 usort($rows,static function($a,$b){return $a[0]<=>$b[0];});
 // Spread the sample over the entire timeline, including the final minutes.
 if (count($rows)<=$limit)return $rows;
 $out=[];$step=(count($rows)-1)/($limit-1);
 for ($i=0;$i<$limit;++$i)$out[]=$rows[(int)round($i*$step)];
 return $out;
}

function danmu($cid,$low) {
 if(!digits($cid)||!function_exists('curl_init')||!empty($GLOBALS['offline']))return null;
 foreach(['https://api.bilibili.com/x/v1/dm/list.so?oid='.$cid,
          'https://comment.bilibili.com/'.$cid.'.xml'] as $url) {
  $xml='';$ch=curl_init($url);
  curl_setopt_array($ch,[CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT_MS=>5500,
   CURLOPT_TIMEOUT_MS=>7000,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,
   CURLOPT_ENCODING=>'',CURLOPT_USERAGENT=>'BiliLite/3.0 (public video viewer)',
   CURLOPT_WRITEFUNCTION=>static function($ch,$s)use(&$xml){
    if(strlen($xml)+strlen($s)>2097152)return 0;
    $xml.=$s;return strlen($s);
   }]);
  if(!curl_exec($ch)||curl_getinfo($ch,CURLINFO_RESPONSE_CODE)!==200)continue;
  if(strpos($xml,'<i>')===false&&function_exists('gzinflate')){
   $xml=@gzinflate($xml,2097152);
  }
  $rows=dmRows($xml,$cid,$low?600:2400);
  if($rows!==null)return $rows;
 }
 return null;
}

// Small, timed plain-text sample for the Flash 8 player. Keep the full
// timeline represented, even on long clips. The SWF never fetches XML.
function flashNotes($rows){
 $notes=[];$next=0;
 foreach($rows as $row){
  if($row[0]<$next||!preg_match('/^.{1,28}/us',$row[3],$text))continue;
  $notes[]=intdiv($row[0],100).','.str_replace('|',' ',$text[0]);
  $next=$row[0]+3500;
 }
 $count=count($notes);
 if($count>60){
  $sample=[];
  for($i=0;$i<60;$i++)$sample[]=$notes[(int)round($i*($count-1)/59)];
  $notes=$sample;
 }
 return rawurlencode(implode('|',$notes));
}
