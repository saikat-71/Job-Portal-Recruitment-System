<?php // MVC View: recruiter-manage-jobs ?>
<!DOCTYPE html>

<html>
<head>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>Manage Job Posts | JobPortal</title>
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
<p class="header-title">Manage Job Posts</p>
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
<a href="<?= APP_BASE ?>/index.php?page=recruiter-dashboard">Dashboard</a>
</li>
<li>
<a aria-current="page" href="<?= APP_BASE ?>/index.php?page=recruiter-manage-jobs">Job Posts</a>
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
<main class="dashboard-content" id="main-content">
<h1 class="page-heading">Job Post Management</h1>
<div class="profile-actions">
<button type="button" onclick="openJobForm(true)">Create Job Post</button>
</div>
<section aria-labelledby="job-post-form-heading" class="panel" id="job-post-form-panel" hidden>
<h2 id="job-post-form-heading">Create Job Post</h2>
<form data-confirm-message="Create or save changes to this job post?" action="<?= APP_BASE ?>/Controller/Forms/formController.php" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/><input name="form_type" type="hidden" value="recruiter-job"/><input name="return_page" type="hidden" value="recruiter-manage-jobs"/>
<fieldset>
<legend>Job Post Information</legend>
<div>
<input id="job-id" name="job_id" type="hidden" value=""/>
</div>
<div>
<input id="recruiter-user-id" name="user_id" type="hidden" value="<?= (int)($_SESSION['user']['id'] ?? 0) ?>"/>
</div>
<div>
<label for="company-id">Company</label>
<select id="company-id" name="company_id" required="">
<option value="">Select a company profile</option><?php foreach (($pageData['companies'] ?? []) as $company): ?><option value="<?= (int)$company['id'] ?>"><?= e($company['company_name']) ?></option><?php endforeach; ?>
</select>
</div>
<div>
<label for="category-id">Job Category</label>
<select id="category-id" name="category_id" required="">
<option value="">Select a job category</option><?php foreach (($pageData['categories'] ?? []) as $category): ?><option value="<?= (int)$category['id'] ?>"><?= e($category['category_name']) ?><?= $category['status']==='Active' ? '' : ' (Inactive)' ?></option><?php endforeach; ?>
</select>
</div>
<div>
<label for="job-title">Job Title</label>
<input id="job-title" maxlength="180" name="title" required="" type="text"/>
</div>
<div>
<label for="job-location">Location</label>
<input id="job-location" maxlength="180" name="location" required="" type="text"/>
</div>
<div>
<label for="job-status">Status</label>
<select id="job-status" name="status" required="">
<option value="Open">Open</option>
<option value="Closed">Closed</option>
<option value="Draft">Draft</option>
<option value="Pending">Pending</option>
<option value="Reviewed">Reviewed</option>
</select>
</div>
<div>
<label for="job-description">Job Description</label>
<textarea id="job-description" name="description" required="" rows="5"></textarea>
</div>
<div>
<label for="job-requirements">Job Requirements</label>
<textarea id="job-requirements" name="requirements" rows="5"></textarea>
</div>
</fieldset>
<div class="profile-actions">
<button id="job-submit-button" type="submit" data-confirm-message="Save this job post?">Create Job Post</button>
<button type="button" class="danger" onclick="closeJobForm()">Cancel</button>
</div>
<p aria-live="polite" class="form-message" role="status"></p>
</form>
</section>
<section aria-labelledby="job-post-list-heading" class="table-panel">
<h2 id="job-post-list-heading">My Job Posts</h2>
<div class="table-wrap">
<table>
<caption>Job posts managed by this Recruiter</caption>
<thead>
<tr>
<th>Job ID</th>
<th>Title</th>
<th>Company</th>
<th>Category</th>
<th>Location</th>
<th>Status</th>
<th>Description</th>
<th>Requirements</th><th>Action</th>
</tr>
</thead>
<tbody><?php foreach (($pageData['jobs'] ?? []) as $job): ?><tr><td><?= (int)$job['id'] ?></td><td><?= e($job['title']) ?></td><td><?= e($job['company_name'] ?? '-') ?></td><td><?= e($job['category_name'] ?? '-') ?></td><td><?= e($job['location']) ?></td><td><?= e($job['status']) ?></td><td><?= e($job['description']) ?></td><td><?= e($job['requirements']) ?></td><td><div class="table-actions"><button type="button" onclick="editJob(<?= htmlspecialchars(json_encode($job, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>)">Edit Job Post</button><form action="<?= APP_BASE ?>/Controller/Forms/formController.php" method="post" onsubmit="return confirm('Delete this job post? Applications and reviews linked to it will also be removed by the database.')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="form_type" value="recruiter-job-delete"><input type="hidden" name="return_page" value="recruiter-manage-jobs"><input type="hidden" name="job_id" value="<?= (int)$job['id'] ?>"><button class="danger" type="submit">Delete Job Post</button></form></div></td></tr><?php endforeach; ?><?php if(empty($pageData['jobs'])): ?><tr><td colspan="9">No job posts found.</td></tr><?php endif; ?></tbody>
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
<script>
function openJobForm(isCreate){
 const panel=document.getElementById('job-post-form-panel'); const form=panel.querySelector('form');
 if(isCreate){form.reset();document.getElementById('job-id').value='';document.getElementById('job-post-form-heading').textContent='Create Job Post';document.getElementById('job-submit-button').textContent='Create Job Post';}
 panel.hidden=false;panel.scrollIntoView({behavior:'smooth'});
}
function closeJobForm(){document.getElementById('job-post-form-panel').hidden=true;}
function editJob(j){openJobForm(false);document.getElementById('job-post-form-heading').textContent='Edit Job Post';document.getElementById('job-submit-button').textContent='Save Job Changes';document.getElementById('job-id').value=j.id;document.getElementById('company-id').value=j.company_id;document.getElementById('category-id').value=j.category_id;document.getElementById('job-title').value=j.title;document.getElementById('job-location').value=j.location;document.getElementById('job-status').value=j.status;document.getElementById('job-description').value=j.description;document.getElementById('job-requirements').value=j.requirements||'';document.getElementById('job-post-form-panel').scrollIntoView({behavior:'smooth'});}</script>
</body>
</html>
