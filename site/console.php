<?php
define('BL',1);
require __DIR__.'/app/security.php';
checkMethod(['GET','HEAD']);
require __DIR__.'/app/base.php';
header('Content-Type: text/html; charset=utf-8');
if(earlyBrowser()&&arg('layout')!=='standard')require __DIR__.'/app/Legacy.php';
elseif($xl&&arg('layout')!=='standard'&&arg('dm')!=='1'&&arg('play')!=='1'&&arg('qr')!=='1')require __DIR__.'/app/XL.php';
else require __DIR__.'/app/Console.php';
