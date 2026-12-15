<?php
// Run only on your local XAMPP computer. Remove this file after creating or repairing the Admin account.
$remote=$_SERVER['REMOTE_ADDR']??'';
if(!in_array($remote,['127.0.0.1','::1'],true)){http_response_code(403);exit('This page can only be opened from the local computer.');}
require_once __DIR__.'/db/DBConn.php';
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$password=$_POST['password']??'';$confirm=$_POST['confirm_password']??'';
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL))$message='Enter a valid name and email address.';
 elseif(strlen($password)<10)$message='Use a password with at least 10 characters.';
 elseif($password!==$confirm)$message='The passwords do not match.';
 else{try{$db=(new DBConn())->connect();$hash=password_hash($password,PASSWORD_DEFAULT);$s=$db->prepare('SELECT id FROM users WHERE email=? LIMIT 1');$s->bind_param('s',$email);$s->execute();$row=$s->get_result()->fetch_assoc();$s->close();if($row){$id=(int)$row['id'];$u=$db->prepare("UPDATE users SET name=?,password=?,role='Admin',status='Active' WHERE id=?");$u->bind_param('ssi',$name,$hash,$id);$ok=$u->execute();$u->close();}else{$role='Admin';$status='Active';$u=$db->prepare('INSERT INTO users(name,email,password,role,status) VALUES(?,?,?,?,?)');$u->bind_param('sssss',$name,$email,$hash,$role,$status);$ok=$u->execute();$u->close();}$db->close();$message=$ok?'Admin account created or updated. Open the login page and use the email and password you just entered. Delete setup-admin.php now.':'Could not save the Admin account.';}catch(Throwable $e){error_log($e->getMessage());$message='Database error. Check MySQL and the database connection settings.';}}
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Account Setup</title><link rel="stylesheet" href="css/style.css"></head><body class="auth-page"><main class="auth-shell"><section class="auth-card"><h1>Admin Account Setup</h1><p>Enter the account details you want to use for the Admin account.</p><?php if($message!==''): ?><p role="status"><?= htmlspecialchars($message,ENT_QUOTES,'UTF-8') ?></p><?php endif; ?><form method="post"><label>Full name<input name="name" required maxlength="120"></label><label>Email<input name="email" type="email" required></label><label>New password<input name="password" type="password" minlength="10" required></label><label>Confirm password<input name="confirm_password" type="password" minlength="10" required></label><button class="button button-full" type="submit">Save Admin Account</button></form></section></main></body></html>
