<?php
defined('BL') or exit;
// Choose a representative hue rather than averaging the background into it.
function pickPalette($pixels){
 $bins=array_fill(0,24,0.0);$sat=0;$weight=0;
 foreach($pixels as $rgb){
  [$r,$g,$b]=$rgb;$hi=max($rgb);$lo=min($rgb);$d=$hi-$lo;
  if($d<18||$hi<48||$lo>225)continue;
  $h=60*($r===$hi?($g-$b)/$d:($g===$hi?2+($b-$r)/$d:4+($r-$g)/$d));
  $slot=(int)round(($h+360)/15)%24;
  $w=($d/255)**1.6;
  $bins[$slot]+=$w;$bins[($slot+23)%24]+=$w*.34;$bins[($slot+1)%24]+=$w*.34;
  $sat+=$d*$w;$weight+=$w;
 }
 if($weight<1.4)return [215,12];
 return [array_search(max($bins),$bins,true)*15,(int)min(85,max(35,30+$sat/$weight*.32))];
}
function avatarPalette($face,$uid){
 $fallback=[(int)sprintf('%u',crc32($uid))%360,53];
 $catalog=json_decode(file_get_contents(__DIR__.'/colors.json'),true);
 if(strpos($face,'faces/')===0)return $catalog[$uid]??$fallback;
 $fallback=$catalog[$uid]??$fallback;
 if(!publicImage($face)||!function_exists('imagecreatefromstring')||!function_exists('curl_init'))return $fallback;
 // Only an API-provided, resized hdslb.com face may be requested here.
 if(strpos($face,'/bfs/face/')===false||substr($face,-strlen('@96w_96h_1c.jpg'))!=='@96w_96h_1c.jpg')return $fallback;
 $data='';$ch=curl_init($face);
 curl_setopt_array($ch,[CURLOPT_TIMEOUT_MS=>1800,CURLOPT_CONNECTTIMEOUT_MS=>1200,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_FOLLOWLOCATION=>false,
 CURLOPT_WRITEFUNCTION=>function($ch,$chunk)use(&$data){if(strlen($data)+strlen($chunk)>65536)return 0;$data.=$chunk;return strlen($chunk);}]);
 if(!curl_exec($ch)||curl_getinfo($ch,CURLINFO_RESPONSE_CODE)!==200)return $fallback;
 $size=@getimagesizefromstring($data);
 if(!$size||$size[0]>128||$size[1]>128||$size[2]!==IMAGETYPE_JPEG)return $fallback;
 $im=@imagecreatefromstring($data);if(!$im)return $fallback;
 $pixels=[];
 for($y=0;$y<$size[1];$y+=3)for($x=0;$x<$size[0];$x+=3){
  $rgb=imagecolorat($im,$x,$y);$pixels[]=[($rgb>>16)&255,($rgb>>8)&255,$rgb&255];
 }
 $GLOBALS['sampledFace']=true;
 return pickPalette($pixels);
}
