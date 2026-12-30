<?php
defined('BL') or exit;
// An optional one-time handoff of the verified public profile only. Never
// copy a provider credential, authentication cookie, or PHP session ID.
function pairingFolder(){
 static $folder;
 if(isset($folder))return $folder;
 $folder='';
 if(!function_exists('sodium_crypto_secretbox')||!appSettings()['ready'])return '';
 $path=realpath(sys_get_temp_dir());$root=realpath($_SERVER['DOCUMENT_ROOT']??dirname(__DIR__));
 if(!$path||!$root||strpos($path.DIRECTORY_SEPARATOR,$root.DIRECTORY_SEPARATOR)===0)return '';
 $dir=$path.'/bl-'.substr(hash_hmac('sha256','pair-directory',appSettings()['secret']),0,32);
 if(!is_dir($dir)&&!@mkdir($dir,0700))return '';
 if(is_link($dir)||!is_writable($dir)||(@fileperms($dir)&0077))return '';
 return $folder=$dir;
}
function linkKey($code){return hash_hmac('sha256','profile:'.$code,appSettings()['secret'],true);}
function issueCode($profile){
 $dir=pairingFolder();
 if(!$dir||!$profile||$profile['until']<=time())return '';
 $code=strtoupper(bin2hex(random_bytes(8)));$key=linkKey($code);
 $nonce=random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
 $data=$nonce.sodium_crypto_secretbox(json_encode([$profile,time()+180],JSON_THROW_ON_ERROR),$nonce,$key);
 $name=$dir.'/'.hash('sha256',$key);
 $fp=@fopen($name,'xb');if(!$fp)return '';
 $ok=fwrite($fp,$data)===strlen($data);fclose($fp);
 if(!$ok){@unlink($name);return '';}
 if(isset($_SESSION['lastTransfer']))@unlink($dir.'/'.$_SESSION['lastTransfer']);
 $_SESSION['lastTransfer']=basename($name);
 foreach(new DirectoryIterator($dir) as $entry){
  if(preg_match('/^[a-f0-9]{64}$/D',$entry->getFilename())&&@filemtime($entry->getPathname())<time()-180)@unlink($entry->getPathname());
 }
 return $code;
}
function redeemCode($input){
 $code=strtoupper(str_replace([' ','-'],'',$input));$dir=pairingFolder();
 if(!$dir||!preg_match('/^[A-F0-9]{16}$/D',$code))return null;
 $key=linkKey($code);$name=$dir.'/'.hash('sha256',$key);
 $used=$name.'.'.bin2hex(random_bytes(8));
 if(!@rename($name,$used))return null;
 $data=@file_get_contents($used,false,null,0,8192);@unlink($used);
 if(!$data||strlen($data)<=40)return null;
 $raw=sodium_crypto_secretbox_open(substr($data,24),substr($data,0,24),$key);
 if($raw===false)return null;
 $v=json_decode($raw,true);
 if(($v[1]??0)<=time()||($v[0]['until']??0)<=time())return null;
 return $v[0];
}
