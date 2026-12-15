<?php
// Main router. Session and role information are handled on the server.
$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
// Keep the session cookie available inside the project folder.
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$appBase = $scriptDir === '/' ? '' : rtrim($scriptDir, '/');
session_set_cookie_params(['lifetime'=>0,'path'=>$appBase ?: '/','secure'=>$https,'httponly'=>true,'samesite'=>'Lax']);
if(session_status()===PHP_SESSION_NONE)session_start();
define('APP_ROOT',__DIR__);
$scriptDir=str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']));
define('APP_BASE',$scriptDir==='/'?'':rtrim($scriptDir,'/'));
require_once __DIR__.'/Controller/Authentication/auth.php';
restoreRememberedLogin();
require_once __DIR__.'/Controller/Navigation/PageController.php';
$page=$_GET['page']??'home';
$controller=new PageController();
$controller->show($page);
