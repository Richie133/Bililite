<?php
define('BL',1);
require __DIR__.'/app/security.php';
checkMethod(['GET','HEAD','POST']);
if($_SERVER['REQUEST_METHOD']!=='POST'){
 header('Location: index.php?view=testlii',true,302);
 exit;
}
require __DIR__.'/app/preferences.php';
