<?php
defined('BL') or exit;
$items=[];
if(lab('suggest')!=='off'||$view==='home'){
 foreach($catalog as $entry){
  if(!visibleRow($entry,false))continue;
  $item=['title'=>nameOf($entry),'alt'=>$cn?$entry['en']:$entry['title'],'author'=>creatorName($entry['author'],$entry['mid']),'cat'=>$categories[$entry['cat']]??''];
  if($view==='home')$item+=discoveryItem($entry);
  $items[]=$item;
 }
}
?>
<div hidden class="hidden" id="discovery" data-config="<?=e(json_encode(['items'=>$items,'popular'=>$view==='home'?array_map('discoveryItem',$popular):[],'picks'=>$view==='home'&&$order!=='local'?array_map('discoveryItem',$recommendedRows):[],'filtered'=>(bool)(lab('words')!==''||lab('authors')!==''||lab('noShort')||lab('relatedYear')),'matches'=>isset($rows)&&is_array($rows)&&$q!==''?array_column(array_slice($rows,0,6),'author'):[],'options'=>array_diff_key($labs,['words'=>0,'authors'=>0,'guest'=>0]),'q'=>$q,'low'=>$low,'plain'=>$plain,'era'=>$miku?'miku':($bili10?'bili10':''),'bv'=>$bitview,'page'=>$view],JSON_INVALID_UTF8_SUBSTITUTE|JSON_UNESCAPED_UNICODE))?>"></div>
