<?php // MVC View: home ?>
<!DOCTYPE html>

<html>
<head>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<meta content="Explore job opportunities and find your next career step." name="description"/>
<title>JobPortal</title>
<link href="<?= APP_BASE ?>/images/favicon.svg" rel="icon" type="image/svg+xml"/>
<link href="<?= APP_BASE ?>/css/style.css" rel="stylesheet"/>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/php-validation.css">
<script>window.APP_BASE = <?= json_encode(APP_BASE) ?>;</script>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/responsive.css">
</head>
<body><div><?php require APP_ROOT . '/View/Layouts/flash.php'; ?></div>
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
<?php if(isLoggedIn()): ?>
<a class="nav-button dashboard-link" href="<?= APP_BASE ?>/index.php?page=<?= e(roleHome($_SESSION['user']['role'] ?? '')) ?>">Dashboard</a>
<a class="nav-button logout-link" data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">Logout</a>
<?php else: ?>
<a class="nav-button" href="<?= APP_BASE ?>/index.php?page=login">Login</a>
<a class="nav-button" href="<?= APP_BASE ?>/index.php?page=register">Sign up</a>
<?php endif; ?>
</nav>
<span aria-hidden="true" class="header-space"></span>
</div>
</header>
<main class="container">
<section aria-labelledby="hero-heading" class="hero">
<div class="hero-content">
<h1 id="hero-heading">Find Your Dream Job</h1>
<p>Explore thousands of job opportunities and take the next step in your career.</p>
<form action="<?= APP_BASE ?>/index.php?page=home" class="job-search" id="job-search-form" method="get">
<label class="visually-hidden" for="job-keyword">Job title or category</label>
<input id="job-keyword" name="keyword" placeholder="Job title or category" type="search"/>
<button class="button" type="submit">Search</button>
</form>
</div>
<div class="hero-picture">
<img alt="A job seeker working at a laptop" height="1281" src="<?= APP_BASE ?>/images/home-illustration.png" width="1227"/>
</div>
</section>
<section aria-labelledby="featured-heading" class="featured-section" id="featured-jobs">
<div class="section-title-row">
<h2 id="featured-heading">Featured Jobs</h2>
<a href="#featured-jobs">View all <span>→</span>
</a>
</div>
<div class="job-list">
<article class="job-card">
<h3>Web Developer</h3>
<p class="company-name">Google</p>
<div class="job-meta">
<span>Dhaka</span>
<span>Full Time</span>
</div>
</article>
<article class="job-card">
<h3>UI/UX Designer</h3>
<p class="company-name">Microsoft</p>
<div class="job-meta">
<span>Dhaka</span>
<span>Full Time</span>
</div>
</article>
<article class="job-card">
<h3>Data Analyst</h3>
<p class="company-name">Amazon</p>
<div class="job-meta">
<span>Dhaka</span>
<span>Full Time</span>
</div>
</article>
</div>
<p aria-live="polite" class="search-message" id="search-message" role="status"></p>
</section>
<section aria-labelledby="roles-heading" class="roles-section" id="about">
<div class="section-heading">
<p class="section-kicker">MADE FOR EVERY STEPS</p>
<h2 id="roles-heading">Find Your Dream Job</h2>
<p>Explore thousands of job opportunities and take the next step in your career.</p>
</div>
<div class="role-list">
<article class="role-item">
<span class="role-symbol">↗</span>
<h3>Job Seeker</h3>
<p>Explore jobs, manage your resume, apply, and track application progress.</p>
</article>
<article class="role-item">
<span class="role-symbol">⌕</span>
<h3>Recruiter</h3>
<p>Manage company information, publish job posts, and review applicants.</p>
</article>
<article class="role-item">
<span class="role-symbol">◎</span>
<h3>HR Manager</h3>
<p>Coordinate interviews and record candidate evaluations and decisions.</p>
</article>
<article class="role-item">
<span class="role-symbol">⚙</span>
<h3>Admin</h3>
<p>Manage user accounts, job categories, and job posts across the portal.</p>
</article>
</div>
<div class="about-cta">
<div>
<p class="section-kicker">START HERE</p>
<h2>Make your next move with confidence.</h2>
</div>
<?php if(!isLoggedIn()): ?><a class="button button-white" href="<?= APP_BASE ?>/index.php?page=register">Create your account <span>→</span></a><?php else: ?><a class="button button-white" href="<?= APP_BASE ?>/index.php?page=<?= e(roleHome($_SESSION['user']['role'] ?? '')) ?>">Go to Dashboard <span>→</span></a><?php endif; ?>
</div>
</section>
<section aria-labelledby="contact-title" class="info-section" id="contact">
<h2 id="contact-title">Contact</h2>
<div class="contact-layout">
<div class="contact-left">
<iframe class="contact-map" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=AIUB%20Kuratoli%20Khilkhet%20Dhaka%201229&amp;output=embed" title="Map showing the AIUB campus location">
</iframe>
<address class="contact-details">
<p><strong>JobPortal - Job Portal &amp; Recruitment System</strong></p>
<p>408/1 (Old KA 66/1), Kuratoli, Khilkhet, Dhaka 1229, Bangladesh</p>
<p><strong>Phone:</strong> <a href="tel:+8801234567890">+88 01234-567890</a></p>
<p><strong>Email:</strong> <a href="mailto:info@jobportal.com">info@jobportal.com</a></p>
</address>
</div>
<aside aria-label="Career motivation" class="contact-quote">
<p class="quote-label">A NOTE FOR YOUR JOURNEY</p>
<blockquote>“Small steps today can lead to meaningful opportunities tomorrow.”</blockquote>
<p class="quote-caption">Keep learning. Keep moving forward.</p>
</aside>
</div>
</section>
</main>
<footer class="site-footer">
<div class="container footer-inner">
<p>JobPortal - Job Portal &amp; Recruitment System</p>
<nav aria-label="Footer navigation">
<a href="<?= APP_BASE ?>/index.php?page=home">Home</a>
<?php if(isLoggedIn()): ?><a data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">Logout</a><?php else: ?><a href="<?= APP_BASE ?>/index.php?page=login">Login</a><a href="<?= APP_BASE ?>/index.php?page=register">Register</a><?php endif; ?>
</nav>
</div>
</footer>
</body>
</html>