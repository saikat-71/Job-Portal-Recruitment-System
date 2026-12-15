<?php // MVC View: admin-job-posts ?>
<!DOCTYPE html>

<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Job Posts Management</title>
<link href="<?= APP_BASE ?>/css/admin.css" rel="stylesheet"/>
<link href="<?= APP_BASE ?>/css/job-posts.css" rel="stylesheet"/>
<link href="<?= APP_BASE ?>/images/favicon.svg" rel="icon"/>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/php-validation.css">
<script>window.APP_BASE = <?= json_encode(APP_BASE) ?>;</script>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/responsive.css">
</head>
<body><div><?php require APP_ROOT . '/View/Layouts/flash.php'; ?></div>
<div class="header">
<div class="logo">
<img alt="JobPortal" src="<?= APP_BASE ?>/images/logo.svg"/>
</div>
<h3>Job Posts</h3>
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
<a class="active" href="<?= APP_BASE ?>/index.php?page=admin-job-posts">Job Posts</a>
<a href="<?= APP_BASE ?>/index.php?page=admin-reports">Reports</a>
<a data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">Logout</a>
</div>
<div class="main">
<h1>Job Posts Management</h1>
<p>Review and manage job posts submitted by recruiters.</p>
<div class="job-controls">
<input id="searchInput" placeholder="Search by job title or category..." type="text"/>
</div>
<div class="recent-users">
<h2>All Job Posts</h2>
<table id="jobTable">
<tr>
<th>Job ID</th>
<th>Job Title</th>
<th>Company</th>
<th>Category</th>
<th>Location</th>
<th>Status</th>
<th>Action</th>
</tr>
<?php foreach (($pageData['jobs'] ?? []) as $job): ?><tr><td><?= (int)$job['id'] ?></td><td><?= e($job['title']) ?></td><td><?= e($job['company_name'] ?? '-') ?></td><td><?= e($job['category_name'] ?? '-') ?></td><td><?= e($job['location']) ?></td><td><form method="post" action="<?= APP_BASE ?>/Controller/Forms/formController.php"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="form_type" value="admin-job-status"><input type="hidden" name="job_id" value="<?= (int)$job['id'] ?>"><select name="status"><option <?= $job['status']==='Open'?'selected':'' ?>>Open</option><option <?= $job['status']==='Closed'?'selected':'' ?>>Closed</option><option <?= $job['status']==='Draft'?'selected':'' ?>>Draft</option><option <?= $job['status']==='Pending'?'selected':'' ?>>Pending</option><option <?= $job['status']==='Reviewed'?'selected':'' ?>>Reviewed</option></select><button type="submit">Update</button></form></td><td><form method="post" action="<?= APP_BASE ?>/Controller/Forms/formController.php" onsubmit="return confirm('Delete this job post? Related applications will also be deleted.')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="form_type" value="admin-job-delete"><input type="hidden" name="return_page" value="admin-job-posts"><input type="hidden" name="job_id" value="<?= (int)$job['id'] ?>"><button type="submit">Delete</button></form></td></tr><?php endforeach; ?>
<?php if (empty($pageData['jobs'])): ?><tr><td colspan="7">No job posts found.</td></tr><?php endif; ?>
</table>
</div>
</div>
<div class="footer">
<p>JobPortal - Job Portal &amp; Recruitment System</p>
</div>
<script src="<?= APP_BASE ?>/js/admin.js"></script>
<script src="<?= APP_BASE ?>/js/job-posts.js"></script>
</body>
</html>