<?php // MVC View: admin-reports ?>
<!DOCTYPE html>

<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports</title>
<link href="<?= APP_BASE ?>/css/admin.css" rel="stylesheet"/>
<link href="<?= APP_BASE ?>/css/reports.css" rel="stylesheet"/>
<link href="<?= APP_BASE ?>/images/favicon.svg" rel="icon"/>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/php-validation.css">

<link rel="stylesheet" href="<?= APP_BASE ?>/css/responsive.css">
</head>
<body><div><?php require APP_ROOT . '/View/Layouts/flash.php'; ?></div>
<div class="header">
<div class="logo">
<img alt="JobPortal" src="<?= APP_BASE ?>/images/logo.svg"/>
</div>
<h3>Reports</h3>
<div class="user-info">
<img alt="Profile" src="<?= !empty($pageData['profile']['profile_picture']) ? APP_BASE.'/'.e($pageData['profile']['profile_picture']) : APP_BASE.'/images/profile-placeholder.svg' ?>"/>
<div>
<p><?= e($_SESSION['user']['name'] ?? '') ?></p>
<span>Admin</span>
</div>
</div>
</div>
<div class="sidebar">
<a href="<?= APP_BASE ?>/index.php?page=admin-dashboard">Dashboard</a>
<a href="<?= APP_BASE ?>/index.php?page=admin-users">User Management</a>
<a href="<?= APP_BASE ?>/index.php?page=admin-job-categories">Job Categories</a>
<a href="<?= APP_BASE ?>/index.php?page=admin-job-posts">Job Posts</a>
<a class="active" href="<?= APP_BASE ?>/index.php?page=admin-reports">Reports</a>
<a data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">Logout</a>
</div>
<div class="main">

<h1>Reports &amp; Statistics</h1>
<p>Overview of JobPortal activities.</p>
<h2>User Reports</h2>
<div class="report-container">
<a class="report-card" href="<?= APP_BASE ?>/index.php?page=admin-reports&amp;report=users" data-report="users">
<h3>Total Users</h3>
<h2 id="totalUsers"><?= (int)($pageData['reports']['users'] ?? 0) ?></h2>
</a>
<a class="report-card" href="<?= APP_BASE ?>/index.php?page=admin-reports&amp;report=recruiters" data-report="recruiters">
<h3>Recruiters</h3>
<h2 id="totalRecruiters"><?= (int)($pageData['reports']['recruiters'] ?? 0) ?></h2>
</a>
<a class="report-card" href="<?= APP_BASE ?>/index.php?page=admin-reports&amp;report=seekers" data-report="seekers">
<h3>Job Seekers</h3>
<h2 id="totalSeekers"><?= (int)($pageData['reports']['seekers'] ?? 0) ?></h2>
</a>
<a class="report-card" href="<?= APP_BASE ?>/index.php?page=admin-reports&amp;report=applications" data-report="applications">
<h3>Total Applications</h3>
<h2><?= (int)($pageData['reports']['applications'] ?? 0) ?></h2>
</a>
</div>
<h2>Job Post Reports</h2>
<div class="report-container">
<a class="report-card" href="<?= APP_BASE ?>/index.php?page=admin-reports&amp;report=jobs"><h3>Total Job Posts</h3><h2><?= (int)($pageData['reports']['jobs'] ?? 0) ?></h2></a>
<a class="report-card" href="<?= APP_BASE ?>/index.php?page=admin-reports&amp;report=open_jobs"><h3>Open Jobs</h3><h2><?= (int)($pageData['reports']['open_jobs'] ?? 0) ?></h2></a>
<a class="report-card" href="<?= APP_BASE ?>/index.php?page=admin-reports&amp;report=pending_jobs"><h3>Pending Jobs</h3><h2><?= (int)($pageData['reports']['pending_jobs'] ?? 0) ?></h2></a>
<a class="report-card" href="<?= APP_BASE ?>/index.php?page=admin-reports&amp;report=draft_jobs"><h3>Draft Jobs</h3><h2><?= (int)($pageData['reports']['draft_jobs'] ?? 0) ?></h2></a>
<a class="report-card" href="<?= APP_BASE ?>/index.php?page=admin-reports&amp;report=closed_jobs"><h3>Closed Jobs</h3><h2><?= (int)($pageData['reports']['closed_jobs'] ?? 0) ?></h2></a>
<a class="report-card" href="<?= APP_BASE ?>/index.php?page=admin-reports&amp;report=reviewed_jobs"><h3>Reviewed Jobs</h3><h2><?= (int)($pageData['reports']['reviewed_jobs'] ?? 0) ?></h2></a>
</div>
<h2>Category Reports</h2>
<div class="report-container">
<a class="report-card" href="<?= APP_BASE ?>/index.php?page=admin-reports&amp;report=categories" data-report="categories">
<h3>Total Categories</h3>
<h2 id="totalCategories"><?= (int)($pageData['reports']['categories'] ?? 0) ?></h2>
</a>
</div>
<div class="details-section" id="detailsSection" style="<?= !empty($_GET['report']) ? 'display:block;' : 'display:none;' ?>">
<h2 id="detailsTitle">Report Details</h2>
<div class="details-table">
<?php $details=$pageData['report_details']??['title'=>'Select a report','rows'=>[]]; ?>
<h3><?= e($details['title']) ?></h3>
<?php if(!empty($details['rows'])): $columns=array_keys($details['rows'][0]); ?>
<table id="detailsTable"><thead><tr><?php foreach($columns as $column): ?><th><?= e(ucwords(str_replace('_',' ',$column))) ?></th><?php endforeach; ?></tr></thead><tbody>
<?php foreach($details['rows'] as $detailRow): ?><tr><?php foreach($columns as $column): ?><td><?= e($detailRow[$column] ?? '') ?></td><?php endforeach; ?></tr><?php endforeach; ?>
</tbody></table>
<?php else: ?><p>No records found for this report.</p><?php endif; ?>
</div>
</div>
</div>
<div class="footer">
<p>JobPortal - Job Portal &amp; Recruitment System</p>
</div>
<script src="<?= APP_BASE ?>/js/admin.js"></script>

</body>
</html>