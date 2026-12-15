<?php // MVC View: hr-manager-dashboard ?>
<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>HR Manager Dashboard | JobPortal</title>
<link href="<?= APP_BASE ?>/css/hr-manager.css" rel="stylesheet"/>
<script defer="" src="<?= APP_BASE ?>/js/hr-manager.js"></script>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/php-validation.css">
<script>window.APP_BASE = <?= json_encode(APP_BASE) ?>;</script>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/responsive.css">
</head>
<body><div><?php require APP_ROOT . '/View/Layouts/flash.php'; ?></div>
<header class="hr-topbar">
<a class="hr-brand" href="<?= APP_BASE ?>/index.php?page=hr-manager-dashboard">JobPortal</a>
<div class="hr-top-title">HR Manager Dashboard</div>
<div class="hr-user"><img class="hr-avatar" src="<?= !empty($pageData['profile']['profile_picture']) ? APP_BASE.'/'.e($pageData['profile']['profile_picture']) : APP_BASE.'/images/profile-placeholder.svg' ?>" alt="Profile photo"><span><?= e($_SESSION['user']['name'] ?? 'HR Manager') ?></span></div>
</header>
<div class="hr-layout">
<aside class="hr-sidebar">
<nav>
<a class="active" href="<?= APP_BASE ?>/index.php?page=hr-manager-dashboard">▦ Dashboard</a>
<a href="<?= APP_BASE ?>/index.php?page=hr-manager-interviews">▤ Interviews</a>
<a href="<?= APP_BASE ?>/index.php?page=hr-manager-evaluations">♙ Candidates</a>
<a href="<?= APP_BASE ?>/index.php?page=hr-manager-hiring">✓ Hiring</a>
<a href="<?= APP_BASE ?>/index.php?page=profile">⚙ My Profile</a>
<a data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">⇥ Logout</a>
</nav>
</aside>
<main class="hr-main">
<h1>HR Manager Dashboard</h1>
<p class="hr-muted">Manage interviews, evaluate candidates and make hiring decisions.</p>
<section class="hr-stats">
<article class="hr-stat"><span>Upcoming Interviews</span><strong id="count-interviews">0</strong></article>
<article class="hr-stat"><span>Pending Evaluations</span><strong id="count-evaluations">0</strong></article>
<article class="hr-stat"><span>Hired Candidates</span><strong id="count-hired">0</strong></article>
</section>
<h2>HR Manager Tasks</h2>
<section class="hr-cards">
<a class="hr-card" href="<?= APP_BASE ?>/index.php?page=hr-manager-interviews"><b>01</b><h3>Interview Schedule Creation</h3><p>Create, view, update and cancel interview schedules.</p><strong>Open Interview Schedule →</strong></a>
<a class="hr-card" href="<?= APP_BASE ?>/index.php?page=hr-manager-evaluations"><b>02</b><h3>Candidate Evaluation</h3><p>Evaluate candidates and add interview feedback.</p><strong>Evaluate Candidates →</strong></a>
<a class="hr-card" href="<?= APP_BASE ?>/index.php?page=hr-manager-hiring"><b>03</b><h3>Hiring and Selection Management</h3><p>Manage hiring data and confirm selected candidates.</p><strong>Manage Hiring →</strong></a>
</section>
<h2>Upcoming Interviews</h2>
<div class="hr-table-wrap"><table><thead><tr><th>Candidate</th><th>Job Title</th><th>Date &amp; Time</th><th>Action</th></tr></thead><tbody id="dashboard-interviews"><tr><td colspan="4">No upcoming interviews.</td></tr></tbody></table></div>
</main>
</div>
</body>
</html>
