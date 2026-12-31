<?php
// Run with php tests/check.php. No credentials or Internet access needed.
if(PHP_SAPI!=='cli')exit;
define('BL',1);
require __DIR__.'/../site/app/security.php';
require __DIR__.'/../site/app/base.php';
require __DIR__.'/../site/app/danmu.php';
require __DIR__.'/../site/app/render.php';
function check($ok,$name) {
 if(!$ok)throw new RuntimeException($name);
 echo 'PASS  '.$name.PHP_EOL;
}
function item($time,$mode,$text) {
 return '<d p="'.$time.','.$mode.',25,16777215,0,0,0,0">'.$text.'</d>';
}
$head='<i><chatid>111</chatid>';
$xml=$head.item(2.345,1,'second').item(0,5,'first &amp; only').item(1,7,'unsupported').item(4,4,'last').'</i>';
$rows=dmRows($xml,'111',600);
check($rows===[[0,5,16777215,'first & only',25],[2345,1,16777215,'second',25],[4000,4,16777215,'last',25]],'sorted timestamps, entities and mode filtering');
check(dmRows($xml,'222',600)===null,'mismatched video rejected');
check(dmRows('<!DOCTYPE i>'.$xml,'111',600)===null,'document types rejected');
check(dmRows(substr($xml,0,-5),'111',600)===null,'incomplete response rejected');
check(dmRows($head.'</i>','111',600)===[],'valid empty list');
check(danmu('not-a-cid',false)===null,'non-numeric ID rejected');
$long=$head;
for($i=0;$i<3000;++$i)$long.=item($i,1,'hello');
foreach([600,2400] as $n){
 $r=dmRows($long.'</i>','111',$n);
 check(count($r)===$n&&$r[0][0]===0&&$r[$n-1][0]===2999000,'whole timeline sampled at '.$n.' comments');
}
check(count($catalog)===24,'offline catalog');
foreach($catalog as $entry){
 if(!vid($entry['id'])||!digits($entry['cid'])||!is_file(__DIR__.'/../site/'.$entry['pic']))throw new RuntimeException('catalog data');
}
$view='watch';
$v=$catalog[0];$v['pages']=[['cid'=>'111'],['cid'=>'222']];
foreach([false,true] as $low){
 ob_start();player($v,'full',2);$html=ob_get_clean();
 check(strpos($html,'&quot;cid&quot;:&quot;222&quot;')!==false,'second part selects correct comment ID');
 check((strpos($html,'id="simpleVideo"')!==false)===$low,'correct player');
 check((strpos($html,'value="scroll"')!==false)===!$low,'appropriate danmu options');
}
check(consoleBrowser('Opera/9.30 (Nintendo Wii; U; en)')&&consoleBrowser('Mozilla/5.0 (PLAYSTATION 3 4.21)'),'console layouts detected');
check(!consoleBrowser('Nintendo WiiU')&&!consoleBrowser('PlayStation 4'),'other consoles keep their current layout');
check(!partNumber('-1')&&!partNumber('3x')&&!partNumber('0')&&partNumber('23')===23,'bounded part selector');
check(videoCid($v,3)===''&&videoCid($v,2)==='222','never substitute part 1 for missing parts');
check(allowedStream('https://upos-hz-mirrorakam.akamaized.net/path/file.mp4?x=1')&&allowedStream('https://example.bilivideo.com/foo.mp4'),'video CDN allowlist');
check(!allowedStream('https://example.akamaized.net/file.mp4')&&!allowedStream('http://video.bilivideo.com/file.mp4'),'unrelated and insecure streams excluded');
check(!validParameters('v=1&v=2')&&!validParameters('p[]=1')&&validParameters('v=av1&p=1'),'unambiguous query keys');
check(!flashEnabled()&&!flashReady('unknown',1),'Flash starts off and requires eligible media');
$swf=file_get_contents(__DIR__.'/../site/Console8.swf');
check(substr($swf,0,4)==="CWS\x08"&&strlen(gzuncompress(substr($swf,8)))+8===unpack('V',substr($swf,4,4))[1],'compiled Flash 8 file header and length');
$movie=gzuncompress(substr($swf,8));
foreach(['ncplay','ncpause','ncon','ncoff','ncng','ncsubmit','ncvolume','ncback','ncwide','ncrepeat','nchandle','bv10','tenstart','tenplay','tenpause','tenmute','tenvolume','tenknob','bv09','bvlogo','bvstart','bvplay','bvpause','bvvolume','bvmute','start','play','pause'] as $asset){
 check(strpos($movie,$asset."\0")!==false,'Flash 8 contains '.$asset);
}
require __DIR__.'/../site/app/previews.php';
foreach(['MSIE 1.0','MSIE 2.0','MSIE 3.0','MSIE 4.0','Firefox/1.5.0.1','Firefox/2.0'] as $agent){
 $_SERVER['HTTP_USER_AGENT']='Mozilla/4.0 (compatible; '.$agent.'; Windows)';
 check(earlyBrowser(),'basic HTML for '.$agent);
}
$_SERVER['HTTP_USER_AGENT']='Mozilla/5.0 Chrome/6.0.472.63 Safari/534.3';
check(oldChrome()&&!earlyBrowser(),'Chrome 6 receives native controls');
$_SERVER['HTTP_USER_AGENT']='Mozilla/5.0 Chrome/131.0.0.0 Safari/537.36';
check(!oldChrome(),'current Chrome keeps standard player');
check(!preparedVideo('../other',1)&&!preparedVideo($catalog[0]['id'],'../1'),'prepared video path validation');
$clip=$catalog[0];$clip['en']='Title <b> & "test"';
$cn=false;ob_start();pageCard($clip,2);$og=ob_get_clean();
check(strpos($og,'Title &lt;b&gt; &amp; &quot;test&quot;')!==false&&strpos($og,'&amp;p=2')!==false,'preview titles escaped and preserve selected part');
foreach($catalog as $clip){
 $path=__DIR__.'/../docs/'.$clip['id'].'.html';
 $body=file_get_contents($path);
 if(strpos($body,'og:image')===false||strpos($body,e(publicWatch($clip['id'],1)))===false||!is_file(__DIR__.'/../docs/'.$clip['pic']))throw new RuntimeException('missing share card');
}
check(true,'all catalog share cards and covers');
require __DIR__.'/../site/app/captions.php';
check(captionSource('//i0.hdslb.com/bfs/subtitle/abc123.json')==='https://i0.hdslb.com/bfs/subtitle/abc123.json','public JSON caption URL');
check(!captionSource('https://i0.hdslb.com.example.com/bfs/subtitle/a.json')&&!captionSource('https://i0.hdslb.com/bfs/subtitle/../x.json'),'caption source constraint');
check(captionRows([['from'=>0,'to'=>1.5,'content'=>'Hello'],['from'=>3,'to'=>2,'content'=>'Bad']])===[[0.0,1.5,'Hello']],'caption times checked');
check(lab('suggest')==='local'&&lab('homeOrder')==='local'&&lab('pause')==='0','local defaults');
$defaults=$labs;
$labs=readLabs(['before'=>'2010','words'=>'cat, Game','authors'=>'12345','names'=>'ascii','quality'=>'80','suggest'=>['online']]);
check(!visibleRow(['date'=>strtotime('2011-01-01')])&&visibleRow(['date'=>strtotime('2010-10-05')]),'old upload cutoff');
check(!visibleRow(['title'=>'A game'])&&!visibleRow(['mid'=>'12345'])&&visibleRow(['title'=>'Space']),'video and creator exclusions');
check(creatorName('中文','555')==='UID 555'&&lab('quality')==='80'&&lab('suggest')==='local','creator display and validated settings');
$labs=$defaults;
check(playerSkin('2010','0')==='bv10'&&playerSkin('2009','2')==='bv09','explicit player overrides layout');
check(playerSkin('auto','0')==='classic'&&playerSkin('auto','1')==='bv09'&&playerSkin('auto','2')==='bv10','automatic player follows layout');
check(playerSkin([], '2')==='bv10'&&playerSkin('unknown', null)==='classic','malformed preferences fall back safely');

$videos=videoGroup(['result'=>[['result_type'=>'bili_user','data'=>[1]],['result_type'=>'video','data'=>[2]]],'pageinfo'=>['video'=>['pages'=>12]]]);
check($videos===['result'=>[2],'numPages'=>12]&&videoGroup(['result'=>[]])===null,'XL extracts only the video group and its page count');
check(xlVideoLink('https://www.bilibili.com/video/BV17WZ4YsEiX/?p=2')===['BV17WZ4YsEiX',2]&&xlVideoLink('av123')===['av123',1]&&xlVideoLink('https://example.com/video/av123')===null,'XL video links preserve part and restrict the host');
$long=[];
for($i=0;$i<600;$i++)$long[]=[$i*4000,1,0,str_repeat('弹',28)];
check(strlen(flashNotes($long))<20000&&substr_count(rawurldecode(flashNotes($long)),'|')===59,'bounded Flash notes across long videos');
check(flashNotes([[0,5,1,'a|&b']])==='0%2Ca%20%26b','Flash note text cannot inject fields');
foreach(['nicoMarch','nicoJune','nicoZero'] as $choice){
 check(playerSkin($choice,'2')===$choice&&strpos($movie,$choice."\0")!==false,'HTML and Flash Niconico style '.$choice);
}
require_once __DIR__.'/../site/app/Popular.php';
$pop=savedPopular();
check(count(array_unique(array_column($pop,'id')))===20,'twenty unique saved popular uploads');
foreach($pop as $v)if(!vid($v['id'])||!digits($v['cid'])||!is_file(__DIR__.'/../site/'.$v['pic']))throw new RuntimeException('popular snapshot');
check(count(homeSelection($catalog,$pop,'local',false))===8,'mixed recommendations');
check(homeSelection($catalog,$pop,'local',true)===array_slice($pop,0,8),'trending preserves feed order');
check(popularRows(null)===[],'unavailable popular feed');
