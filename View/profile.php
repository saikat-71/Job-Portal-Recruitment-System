<?php // MVC View: profile ?>
<!DOCTYPE html>

<html>
<head>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>Profile | JobPortal</title>
<link href="<?= APP_BASE ?>/images/favicon.svg" rel="icon" type="image/svg+xml"/>
<link href="<?= APP_BASE ?>/css/style.css" rel="stylesheet"/>
<link href="<?= APP_BASE ?>/css/dashboard.css" rel="stylesheet"/>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/php-validation.css">
<script>window.APP_BASE = <?= json_encode(APP_BASE) ?>;</script>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/responsive.css">
</head>
<body class="dashboard-page"><div><?php require APP_ROOT . '/View/Layouts/flash.php'; ?></div>
<header class="site-header">
<div class="container header-inner">
<a class="brand" href="<?= APP_BASE ?>/index.php?page=home">
<img alt="JobPortal" height="40" src="<?= APP_BASE ?>/images/logo.svg" width="155"/>
</a>
<p class="header-title">My Profile</p>
<div class="header-profile">
<img alt="" class="header-profile-photo" height="48" id="header-profile-photo" src="<?= !empty($pageData['profile']['profile_picture']) ? APP_BASE.'/'.e($pageData['profile']['profile_picture']) : APP_BASE.'/images/profile-placeholder.svg' ?>" width="48"/>
<div class="header-profile-info">
<strong id="header-profile-name"><?= e($_SESSION['user']['name'] ?? '') ?></strong>
<span id="header-profile-role"><?= e($_SESSION['user']['role'] ?? '') ?></span>
</div>
</div>
</div>
</header>
<aside>
<nav aria-label="Account navigation">
<ul>
<li>
<a href="<?= APP_BASE ?>/index.php?page=home">Home</a>
</li>
<li>
<a href="<?= APP_BASE ?>/index.php?page=<?= e(roleHome($_SESSION['user']['role'] ?? 'home')) ?>" id="profile-dashboard-link">Dashboard</a>
</li>
<li>
<a aria-current="page" href="<?= APP_BASE ?>/index.php?page=profile">My Profile</a>
</li>
<li>
<a class="logout-link" data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">Logout</a>
</li>
</ul>
</nav>
</aside>
<main class="account-main" id="main">
<h1>Profile &amp; Account Settings</h1>
<section aria-labelledby="profile-summary-title" class="profile-summary">
<h2 id="profile-summary-title">My Information</h2>
<div class="profile-top">
<img alt="Your profile picture" class="profile-photo" height="120" id="profile-photo-view" src="<?= !empty($pageData['profile']['profile_picture']) ? APP_BASE.'/'.e($pageData['profile']['profile_picture']) : APP_BASE.'/images/profile-placeholder.svg' ?>" width="120"/>
<div>
<h3 id="profile-name-view"><?= e($pageData['profile']['name'] ?? '') ?></h3>
<p id="profile-role-view"><?= e($pageData['profile']['role'] ?? '') ?></p>
<p id="profile-email-view"><?= e($pageData['profile']['email'] ?? '') ?></p>
</div>
</div>
<dl class="profile-details">
<div>
<dt>Gender</dt>
<dd id="profile-gender-view"><?= e($pageData['profile']['gender'] ?? 'Not provided') ?></dd>
</div>
<div>
<dt>Date of Birth</dt>
<dd id="profile-dob-view"><?= e($pageData['profile']['dob'] ?? 'Not provided') ?></dd>
</div>
<div>
<dt>Contact</dt>
<dd id="profile-contact-view"><?= e($pageData['profile']['contact'] ?? 'Not provided') ?></dd>
</div>
<div>
<dt>Address</dt>
<dd id="profile-address-view"><?= e($pageData['profile']['address'] ?? 'Not provided') ?></dd>
</div>
<div>
<dt>Account Status</dt>
<dd id="profile-status-view"><?= e($pageData['profile']['status'] ?? 'Not provided') ?></dd>
</div>
</dl>
<nav aria-label="Profile actions" class="profile-actions">
<button type="button" onclick="showProfilePanel('profile-update')">Update Profile</button>
<button type="button" onclick="showProfilePanel('change-password')">Change Password</button>
<button type="button" class="danger-button" onclick="showProfilePanel('delete-account')">Delete Account</button>
</nav>
</section>
<section id="profile-update" hidden>
<h2>Update Profile Information</h2>
<form data-confirm-message="Save your profile changes?" action="<?= APP_BASE ?>/Controller/Forms/formController.php" enctype="multipart/form-data" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/><input name="form_type" type="hidden" value="profile-update"/><input name="return_page" type="hidden" value="profile"/>
<input id="profile-user-id" name="user_id" type="hidden" value="<?= (int)($pageData['profile']['id'] ?? 0) ?>"/>
<input id="profile-role" name="role" type="hidden" value="<?= e($pageData['profile']['role'] ?? '') ?>"/>
<fieldset>
<legend>Personal Details</legend>
<div>
<label for="profile-name">Full Name</label>
<input autocomplete="name" id="profile-name" name="name" required="" value="<?= e($pageData['profile']['name'] ?? '') ?>"/>
</div>
<div>
<label for="profile-gender">Gender</label>
<select id="profile-gender" name="gender" required="">
<option value="">Select gender</option>
<option <?= (($pageData['profile']['gender'] ?? '')==='Female')?'selected':'' ?>>Female</option>
<option <?= (($pageData['profile']['gender'] ?? '')==='Male')?'selected':'' ?>>Male</option>
<option>Other</option>
<option>Prefer not to say</option>
</select>
</div>
<div>
<label for="profile-dob">Date of Birth</label>
<input id="profile-dob" name="dob" required="" type="date" value="<?= e($pageData['profile']['dob'] ?? '') ?>"/>
</div>
<div>
<label for="profile-contact">Contact</label>
<input autocomplete="tel" id="profile-contact" name="contact" required="" type="tel" value="<?= e($pageData['profile']['contact'] ?? '') ?>"/>
</div>
<div>
<label for="profile-email">Email</label>
<input autocomplete="email" id="profile-email" name="email" required="" type="email" value="<?= e($pageData['profile']['email'] ?? '') ?>"/>
</div>
<div>
<label for="profile-address">Address</label>
<textarea autocomplete="street-address" id="profile-address" name="address" required="" rows="3"><?= e($pageData['profile']['address'] ?? '') ?></textarea>
</div>
<div>
<label for="profile-picture">Upload or Change Profile Picture</label>
<input accept="image/*" id="profile-picture" name="profile_picture" type="file"/>
</div>
</fieldset>
<div class="profile-actions"><button type="submit" data-confirm-message="Save your profile changes?">Save Profile Changes</button><button type="button" class="danger" onclick="hideProfilePanel('profile-update')">Cancel</button></div>
<p aria-live="polite" class="form-status" role="status"></p>
</form>
</section>
<section id="change-password" hidden>
<h2>Change Password</h2>
<form data-confirm-message="Change your account password?" action="<?= APP_BASE ?>/Controller/Forms/formController.php" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/><input name="form_type" type="hidden" value="password-change"/><input name="return_page" type="hidden" value="profile"/>
<div>
<label for="current-password">Current Password</label>
<input autocomplete="current-password" id="current-password" name="current_password" required="" type="password"/>
</div>
<div>
<label for="new-password">New Password</label>
<input autocomplete="new-password" id="new-password" minlength="8" name="new_password" required="" type="password"/>
</div>
<div>
<label for="confirm-password">Confirm New Password</label>
<input autocomplete="new-password" id="confirm-password" minlength="8" name="confirm_password" required="" type="password"/>
</div>
<div class="profile-actions"><button type="submit" data-confirm-message="Change your account password?">Change Password</button><button type="button" class="danger" onclick="hideProfilePanel('change-password')">Cancel</button></div>
<p aria-live="polite" class="form-status" role="status"></p>
</form>
</section>
<section class="delete-section" id="delete-account" hidden>
<h2>Delete Account</h2>
<form data-confirm-message="Permanently delete your account? This action cannot be undone." action="<?= APP_BASE ?>/Controller/Forms/formController.php" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/><input name="form_type" type="hidden" value="account-delete"/><input name="return_page" type="hidden" value="profile"/>
<div>
<label for="delete-account-password">Enter your current password</label>
<input id="delete-account-password" name="password" required="" type="password"/>
</div>
<div class="profile-actions"><button class="danger-button" type="submit">Delete Account</button><button type="button" class="danger" onclick="hideProfilePanel('delete-account')">Cancel</button></div>
<p aria-live="polite" class="form-status" role="status"></p>
</form>
</section>
</main>
<footer class="site-footer">
<div class="container footer-inner">
<p>JobPortal - Job Portal &amp; Recruitment System</p>
<nav aria-label="Footer navigation">
<a href="<?= APP_BASE ?>/index.php?page=home">Home</a>
<a data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">Logout</a>
<a href="<?= APP_BASE ?>/index.php?page=register">Register</a>
</nav>
</div>
</footer>
<script>
function showProfilePanel(id){
 ['profile-update','change-password','delete-account'].forEach(function(panelId){document.getElementById(panelId).hidden=(panelId!==id);});
 document.getElementById(id).scrollIntoView({behavior:'smooth'});
}
function hideProfilePanel(id){document.getElementById(id).hidden=true;}
</script>
</body>
</html>
