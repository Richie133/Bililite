<?php
define('BL',1);
require __DIR__.'/app/security.php';
checkMethod(['GET','HEAD']);
require __DIR__.'/app/base.php';
header('Content-Type: text/html; charset=utf-8');
require __DIR__.'/app/Console.php';
