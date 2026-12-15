<?php // MVC View: register ?>
<!DOCTYPE html>

<html>
<head>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>Registration | JobPortal</title>
<link href="<?= APP_BASE ?>/images/favicon.svg" rel="icon" type="image/svg+xml"/>
<link href="<?= APP_BASE ?>/css/style.css" rel="stylesheet"/>

<link rel="stylesheet" href="<?= APP_BASE ?>/css/php-validation.css">
<script>window.APP_BASE = <?= json_encode(APP_BASE) ?>;</script>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/responsive.css">
</head>
<body class="auth-page"><div><?php require APP_ROOT . '/View/Layouts/flash.php'; ?></div>
<header class="site-header">
<div class="container header-inner">
<a class="brand" href="<?= APP_BASE ?>/index.php?page=home">
<img alt="JobPortal" height="40" src="<?= APP_BASE ?>/images/logo.svg" width="155"/>
</a>
<nav aria-label="Main navigation" class="main-nav">
<a href="<?= APP_BASE ?>/index.php?page=home">Home</a>
<a href="<?= APP_BASE ?>/index.php?page=home#featured-jobs">Jobs</a>
<a href="<?= APP_BASE ?>/index.php?page=home#about">About</a>
<a href="<?= APP_BASE ?>/index.php?page=home#contact">Contact</a>
<a class="nav-button" href="<?= APP_BASE ?>/index.php?page=login">Login</a>
<a class="nav-button" href="<?= APP_BASE ?>/index.php?page=register">Sign up</a>
</nav>
<span aria-hidden="true" class="header-space"></span>
</div>
</header>
<main class="auth-shell">
<section class="auth-intro">
<h1>Create Your Account</h1>
<p>Join us and find your dream job.</p>
</section>
<section aria-labelledby="register-heading" class="auth-card">
<h2 id="register-heading">Register</h2>
<p>Enter your information below.</p>
<form action="<?= APP_BASE ?>/Controller/Forms/formController.php" id="register-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/><input name="form_type" type="hidden" value="register"/><input name="return_page" type="hidden" value="register"/>
<fieldset>
<legend>Personal Information</legend>
<div class="form-grid">
<div class="field span-two">
<label for="full-name">Full Name</label>
<input autocomplete="name" id="full-name" name="name" required="" type="text"/>
</div>
<div class="field">
<label for="email">Email</label>
<input autocomplete="email" id="email" name="email" required="" type="email"/>
</div>
<div class="field">
<label for="contact">Contact</label>
<input autocomplete="tel" id="contact" name="contact" required="" type="tel"/>
</div>
<div class="field">
<label for="gender">Gender</label>
<select id="gender" name="gender" required="">
<option value="">Select gender</option>
<option>Female</option>
<option>Male</option>
<option>Other</option>
<option>Prefer not to say</option>
</select>
</div>
<div class="field">
<label for="dob">Date of Birth</label>
<input autocomplete="bday" id="dob" name="dob" required="" type="date"/>
</div>
<div class="field span-two">
<label for="address">Address</label>
<textarea autocomplete="street-address" id="address" name="address" required="" rows="3"></textarea>
</div>
<div class="field span-two">
<label for="role">Select Role</label>
<select id="role" name="role" required="">
<option value="">Select a role</option>
<option>Job Seeker</option>
<option>Recruiter</option>
<option>HR Manager</option>

</select>
</div>
</div>
</fieldset>
<fieldset>
<legend>Account Security</legend>
<div class="form-grid">
<div class="field">
<label for="password">Password</label>
<input autocomplete="new-password" id="password" minlength="8" name="password" required="" type="password"/>
</div>
<div class="field">
<label for="confirm-password">Confirm Password</label>
<input autocomplete="new-password" id="confirm-password" minlength="8" name="confirm_password" required="" type="password"/>
</div>
</div>
</fieldset>
<p aria-live="polite" class="form-message" id="register-message" role="status"></p>
<button class="button button-full" type="submit">Register</button>
</form>
<p class="auth-switch">Already have an account? <a href="<?= APP_BASE ?>/index.php?page=login">Log in</a>.</p>
</section>
</main>
<footer class="site-footer">
<div class="container footer-inner">
<p>JobPortal - Job Portal &amp; Recruitment System</p>
<nav aria-label="Footer navigation">
<a href="<?= APP_BASE ?>/index.php?page=home">Home</a>
<a href="<?= APP_BASE ?>/index.php?page=login">Login</a>
<a href="<?= APP_BASE ?>/index.php?page=register">Register</a>
</nav>
</div>
</footer>
</body>
</html>
