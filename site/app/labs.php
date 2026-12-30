<?php
defined('BL') or exit;
// The schema is also the form and the allowlist for saved preferences.
$labGroups=[
 'Discovery'=>[
  'homeOrder'=>['Recommended videos',['local'=>'Based on playback','views'=>'Most viewed','likes'=>'Most liked','date'=>'Latest uploads','live'=>'Bilibili feed','catalog'=>'Catalog order']],
  'suggest'=>['Search suggestions',['local'=>'On this device','online'=>'Local + Bilibili','off'=>'Off']],
  'guest'=>['Local display name (optional)',null],
  'recent'=>'Show recently played videos on Home','visited'=>'Show recently visited channels',
  'pause'=>'Pause watch history and learning','noRelated'=>'Use catalog related videos only',
  'noShort'=>'Exclude clips under 60 seconds','shows'=>'Show a series link in navigation',
  'noDoodles'=>'Hide holiday artwork','hidePromo'=>'Hide the 2010 sign-in invitation'],
 'Watch page'=>[
  'captions'=>['Public captions',['off'=>'Off','manual'=>'CC and transcript buttons','auto'=>'Start with captions']],
  'storyboard'=>'Show seek previews on hover','manualCC'=>'Exclude automatic captions','redirect'=>'Open Bilibili video links locally',
  'quality'=>['Preferred MP4',['16'=>'360p','32'=>'480p','64'=>'720p','80'=>'1080p']],
  'shareFirst'=>['First share link',['original'=>'Bilibili','local'=>'BiliLite']],
  'danmu'=>['Timed comments',['off'=>'Off','fixed'=>'Fixed','scroll'=>'Scrolling','list'=>'List only']],
  'lights'=>'Turn down the lights on play','stay'=>'Keep player controls visible',
  'chapters'=>'Link timestamps in descriptions and comments','loop'=>'Replay on end',
  'popout'=>'Show pop-out player','shortcuts'=>'Keyboard shortcuts (K, J, L, M)',
  'cleanDesc'=>'Remove links from descriptions','cleanTitle'=>'Remove hashtags from titles',
  'avatars'=>'Show comment avatars','attachments'=>'Show comment image links','noComments'=>'Hide comments'],
 'Search and channels'=>[
  'before'=>['Latest upload year',['all'=>'All years']+array_combine(range(max(2026,(int)date('Y')),2009),range(max(2026,(int)date('Y')),2009))],
  'adaptive'=>'Use today’s month and day in the cutoff year','relatedYear'=>'Apply cutoff to related videos',
  'commentYear'=>'Use the same cutoff for comments','oldFirst'=>'Oldest results first',
  'names'=>['Creator names',['normal'=>'Original','compact'=>'Remove spaces','ascii'=>'ASCII or UID','uid'=>'UID only']],
  'defaultFace'=>'Use default avatars','neutral'=>'Use classic channel colors','noBanner'=>'Hide channel banner artwork',
  'noCommunity'=>'Hide channel updates','noTimes'=>'Hide dates on video cards','list'=>'List view in Browse',
  'counts'=>['View counts',['normal'=>'Exact','short'=>'Abbreviated','hidden'=>'Hidden']],
  'words'=>['Exclude title words (comma-separated)',null],'authors'=>['Exclude creator names or UIDs',null]]
];
function readLabs($raw,$strict=false){
 global $labGroups;
 if(!is_array($raw))$raw=[];
 $out=[];
 foreach($labGroups as $group)foreach($group as $k=>$spec){
  $v=$raw[$k]??null;unset($raw[$k]);
  $values=is_array($spec)?$spec[1]:['0','1'];
  $default=$values===null?'':(is_array($spec)?(string)array_key_first($values):'0');
  if($v===null)$v=$default;
  $valid=is_string($v);
  if($valid&&$values===null)$valid=strlen($v)<=180&&preg_match('/^[^\x00-\x1f]*$/uD',$v);
  elseif($valid)$valid=is_array($spec)?isset($values[$v]):in_array($v,$values,true);
  if(!$valid){
   if($strict)rejectRequest();
   $v=$default;
  }
  $out[$k]=$v;
 }
 if($strict&&$raw)rejectRequest();
 return $out;
}
$labCookie=$_COOKIE['blLabs']??'';
$labs=readLabs(is_string($labCookie)?json_decode($labCookie,true):[]);
function lab($name){return $GLOBALS['labs'][$name];}
function creatorName($name,$mid){
 $mode=lab('names');
 if($mode==='uid'||($mode==='ascii'&&preg_match('/[^ -~]/',$name)))return 'UID '.$mid;
 return $mode==='compact'?preg_replace('/\s+/u','',$name):$name;
}
function pastCutoff($time){
 if(lab('before')==='all'||!$time)return false;
 $last=lab('before').(lab('adaptive')?date('md'):'1231');
 return date('Ymd',$time)>$last;
}
function visibleRow($v,$year=true){
 if($year&&pastCutoff($v['date']??0))return false;
 if(lab('noShort')&&isset($v['duration'])&&seconds($v['duration'])>0&&seconds($v['duration'])<60)return false;
 foreach(['words'=>($v['title']??'').' '.($v['en']??''),'authors'=>($v['author']??'').' '.($v['mid']??'')] as $k=>$s){
  foreach(explode(',',lab($k)) as $word)if(trim($word)!==''&&stripos($s,trim($word))!==false)return false;
 }
 return true;
}
function viewsText($v){
 if(lab('counts')==='hidden')return '';
 if(lab('counts')==='short'&&$v>=1000)return round($v/($v>=1000000?1000000:1000),1).($v>=1000000?'M':'K');
 return num($v);
}
