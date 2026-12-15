<?php
require_once __DIR__ . '/../../Model/User/UserModel.php';
if (!defined('APP_ROOT')) define('APP_ROOT', dirname(__DIR__, 2));
if (!defined('APP_BASE')) { $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')); if (basename($_SERVER['SCRIPT_NAME'] ?? '') !== 'index.php') $scriptDir = dirname($scriptDir, 2); define('APP_BASE', $scriptDir === '/' ? '' : rtrim($scriptDir, '/')); }
function currentUser(){ return $_SESSION['user'] ?? null; }
function isLoggedIn(){ return isset($_SESSION['user']['id']); }
function roleHome($role){
    $pages=['Admin'=>'admin-dashboard','Recruiter'=>'recruiter-dashboard','Job Seeker'=>'job-seeker-dashboard','HR Manager'=>'hr-manager-dashboard'];
    return $pages[$role] ?? 'home';
}
function requireLogin(){
    if(!isLoggedIn()){ $_SESSION['form_error']='Please login to continue.'; header('Location: '.APP_BASE.'/index.php?page=login'); exit; }
    // Re-check account status and role from MySQL on protected requests.
    try {
        $fresh=(new UserModel())->getUserById((int)$_SESSION['user']['id']);
        if(!$fresh || $fresh['status']!=='Active') { $_SESSION=[]; session_destroy(); header('Location: '.APP_BASE.'/index.php?page=login'); exit; }
        $_SESSION['user']=['id'=>(int)$fresh['id'],'name'=>$fresh['name'],'email'=>$fresh['email'],'role'=>$fresh['role']];
    } catch(Throwable $e) {
        error_log($e->getMessage()); http_response_code(503); exit('Database unavailable. Please start MySQL and check your database settings.');
    }
}
function requireRole($roles){ requireLogin(); $roles=(array)$roles; if(!in_array($_SESSION['user']['role'],$roles,true)){ http_response_code(403); $_SESSION['form_error']='You are not allowed to access that page.'; header('Location: '.APP_BASE.'/index.php?page='.roleHome($_SESSION['user']['role'])); exit; } }
function restoreRememberedLogin(){
    if(isLoggedIn() || empty($_COOKIE['jobportal_remember'])) return;
    $parts=explode(':',$_COOKIE['jobportal_remember'],2); if(count($parts)!==2)return;
    [$selector,$validator]=$parts; if(!preg_match('/^[a-f0-9]{24}$/',$selector))return;
    try{$model=new UserModel();$row=$model->findRememberToken($selector);if($row && $row['status']==='Active' && hash_equals($row['token_hash'],hash('sha256',$validator))){session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$row['id'],'name'=>$row['name'],'email'=>$row['email'],'role'=>$row['role']];$newValidator=bin2hex(random_bytes(32));$model->deleteRememberToken($selector);$expires=time()+60*60*24*30;$model->saveRememberToken((int)$row['id'],$selector,hash('sha256',$newValidator),date('Y-m-d H:i:s',$expires));setcookie('jobportal_remember',$selector.':'.$newValidator,['expires'=>$expires,'path'=>APP_BASE ?: '/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);}}catch(Throwable $e){error_log($e->getMessage());}
}
function csrfToken(){ if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32)); return $_SESSION['csrf_token']; }
function verifyCsrf(){ $sent=$_POST['csrf_token']??''; if(empty($_SESSION['csrf_token'])||!hash_equals($_SESSION['csrf_token'],$sent)){http_response_code(419);exit('Invalid form token. Please go back, refresh the page and try again.');} }
function e($value){return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}
