<?php // MVC View: recruiter-dashboard ?>
<!DOCTYPE html>

<html>
<head>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>Recruiter Dashboard | JobPortal</title>
<link href="<?= APP_BASE ?>/images/favicon.svg" rel="icon" type="image/svg+xml"/>
<link href="<?= APP_BASE ?>/css/style.css" rel="stylesheet"/>
<link href="<?= APP_BASE ?>/css/dashboard.css" rel="stylesheet"/>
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
<p class="header-title">Recruiter Dashboard</p>
<div class="header-profile">
<img alt="" class="header-profile-photo" height="48" id="header-profile-photo" src="<?= !empty($pageData['profile']['profile_picture']) ? APP_BASE.'/'.e($pageData['profile']['profile_picture']) : APP_BASE.'/images/profile-placeholder.svg' ?>" width="48"/>
<div class="header-profile-info">
<strong id="header-profile-name"><?= e($_SESSION['user']['name'] ?? '') ?></strong>
<span id="header-profile-role">Recruiter</span>
</div>
</div>
</div>
</header>
<div class="dashboard-layout">
<aside class="dashboard-sidebar">
<nav aria-label="Recruiter navigation" class="side-nav">
<ul>
<li>
<a aria-current="page" href="<?= APP_BASE ?>/index.php?page=recruiter-dashboard">Dashboard</a>
</li>
<li>
<a href="<?= APP_BASE ?>/index.php?page=recruiter-manage-jobs">Job Posts</a>
</li>
<li>
<a href="<?= APP_BASE ?>/index.php?page=recruiter-applicants">Applicants</a>
</li>
<li>
<a href="<?= APP_BASE ?>/index.php?page=recruiter-company">Company Profile</a>
</li>
<li>
<a href="<?= APP_BASE ?>/index.php?page=profile">My Profile</a>
</li>
<li>
<a class="logout-link" data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">Logout</a>
</li>
</ul>
</nav>
</aside>
<main class="dashboard-content">
<h1 class="page-heading">Recruiter Dashboard</h1>
<section aria-label="Recruitment summary" class="metric-grid">
<article class="metric-card">
<h2>My Job Posts</h2>
<p class="metric-value"><?= (int)($pageData['recruiter_dashboard']['jobs'] ?? 0) ?></p>
</article>
<article class="metric-card">
<h2>Total Applications</h2>
<p class="metric-value"><?= (int)($pageData['recruiter_dashboard']['applications'] ?? 0) ?></p>
</article>
<article class="metric-card">
<h2>Short Listed</h2>
<p class="metric-value"><?= (int)($pageData['recruiter_dashboard']['shortlisted'] ?? 0) ?></p>
</article>
</section>
<section aria-labelledby="recent-applications-heading" class="dashboard-section">
<h2 id="recent-applications-heading">Recent Applications</h2>
<div class="table-wrap">
<table>
<caption>Recent Applications</caption>
<thead>
<tr>
<th>Name</th>
<th>Job Title</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<?php foreach (($pageData['recruiter_dashboard']['recent_applications'] ?? []) as $application): ?>
<tr><td><?= e($application['applicant_name']) ?></td><td><?= e($application['job_title']) ?></td><td><?= e($application['status']) ?></td></tr>
<?php endforeach; ?>
<?php if (empty($pageData['recruiter_dashboard']['recent_applications'])): ?><tr><td colspan="3">No applications found.</td></tr><?php endif; ?>
</tbody>
</table>
</div>
</section>
</main>
</div>
<footer class="site-footer">
<div class="container footer-inner">
<p>JobPortal - Job Portal &amp; Recruitment System</p>
<nav aria-label="Footer navigation">
<a href="<?= APP_BASE ?>/index.php?page=home">Home</a>
<a href="<?= APP_BASE ?>/index.php?page=recruiter-dashboard">Dashboard</a>
<a href="<?= APP_BASE ?>/index.php?page=profile">My Profile</a>
</nav>
</div>
</footer>
</body>
</html>
