<?php // MVC View: login ?>
<!DOCTYPE html>

<html>
<head>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>Login | JobPortal</title>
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
<h1>Welcome Back!</h1>
<p>Log in to your account.</p>
</section>
<section aria-labelledby="login-heading" class="auth-card">
<h2 id="login-heading">Login</h2>
<p>Enter your account details below.</p>
<form action="<?= APP_BASE ?>/Controller/Forms/formController.php" id="login-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/><input name="form_type" type="hidden" value="login"/><input name="return_page" type="hidden" value="login"/>
<div class="field">
<label for="login-email">Email</label>
<input autocomplete="email" id="login-email" name="email" required="" type="email"/>
</div>
<div class="field">
<label for="login-password">Password</label>
<input autocomplete="current-password" id="login-password" minlength="8" name="password" required="" type="password"/>
</div>
<p class="forgot-link">
<a class="forgot-button" href="<?= APP_BASE ?>/index.php?page=reset-password">Password Help</a>
</p>
<div class="field remember-field"><label><input type="checkbox" name="remember_me" value="1"/> Remember me for 30 days</label></div>
<p aria-live="polite" class="form-message" id="login-message" role="status"></p>
<button class="button button-full" type="submit">Login</button>
</form>
<p class="auth-switch">Don't have an account? <a href="<?= APP_BASE ?>/index.php?page=register">Register</a>.</p>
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
