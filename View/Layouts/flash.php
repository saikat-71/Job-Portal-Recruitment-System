<?php
if(session_status()===PHP_SESSION_NONE)session_start();
$flashError=$_SESSION['form_error']??'';$flashSuccess=$_SESSION['form_success']??'';$flashErrors=$_SESSION['form_errors']??[];
unset($_SESSION['form_error'],$_SESSION['form_success'],$_SESSION['form_errors']);
?>
<?php if($flashError || $flashSuccess || $flashErrors): ?>
<div class="php-flash" role="status" style="max-width:1100px;margin:12px auto;padding:12px 16px;border-radius:8px;background:<?= ($flashError||$flashErrors)?'#fff0f0':'#eaf8ee' ?>;color:<?= ($flashError||$flashErrors)?'#9b1c1c':'#176534' ?>">
<?php if($flashError): ?><p><?= e($flashError) ?></p><?php endif; ?>
<?php if($flashSuccess): ?><p><?= e($flashSuccess) ?></p><?php endif; ?>
<?php foreach($flashErrors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
</div>
<?php endif; ?>

<script>
document.addEventListener('submit', function(event){
    const form=event.target;
    const message=form.getAttribute('data-confirm-message');
    if(message && !window.confirm(message)){event.preventDefault();}
});
document.addEventListener('click', function(event){
    const logoutLink=event.target.closest('a[data-logout]');
    if(logoutLink && !window.confirm('Are you sure you want to log out?')){event.preventDefault();}
});
<?php if($flashSuccess): ?>
window.addEventListener('load', function(){ window.alert(<?= json_encode($flashSuccess, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>); });
<?php endif; ?>
<?php if(isset($_GET['logged_out'])): ?>
window.addEventListener('load', function(){ window.alert('You have been logged out successfully.'); });
<?php endif; ?>
<?php if(isset($_GET['account_deleted'])): ?>
window.addEventListener('load', function(){ window.alert('Your account has been deleted successfully.'); });
<?php endif; ?>
</script>
