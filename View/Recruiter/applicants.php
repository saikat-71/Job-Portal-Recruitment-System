<?php // MVC View: recruiter-applicants ?>
<!DOCTYPE html>

<html>
<head>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>Applicant Management | JobPortal</title>
<link href="<?= APP_BASE ?>/images/favicon.svg" rel="icon" type="image/svg+xml"/>
<link href="<?= APP_BASE ?>/css/style.css" rel="stylesheet"/>
<link href="<?= APP_BASE ?>/css/dashboard.css" rel="stylesheet"/>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/php-validation.css">
<script>window.APP_BASE = <?= json_encode(APP_BASE) ?>;</script>
<script>window.CSRF_TOKEN = <?= json_encode(csrfToken()) ?>;</script>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/responsive.css">
</head>
<body><div><?php require APP_ROOT . '/View/Layouts/flash.php'; ?></div>
<header class="site-header">
<div class="container header-inner">
<a class="brand" href="<?= APP_BASE ?>/index.php?page=home">
<img alt="JobPortal" height="40" src="<?= APP_BASE ?>/images/logo.svg" width="155"/>
</a>
<p class="header-title">Applicant Management</p>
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
<a href="<?= APP_BASE ?>/index.php?page=recruiter-manage-jobs">Job Posts</a>
</li>
<li>
<a aria-current="page" href="<?= APP_BASE ?>/index.php?page=recruiter-applicants">Applicants</a>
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
<h1 class="page-heading">Applicants</h1>
<section aria-labelledby="application-list-heading" class="table-panel">
<h2 id="application-list-heading">Applications</h2>
<p>Review applicant details and the resume file attached to each application.</p>
<div class="table-wrap">
<table>
<caption>Applications submitted for recruiter job posts</caption>
<thead>
<tr>
<th>Application ID</th>
<th>Applicant Name</th>
<th>Email</th>
<th>Job</th>
<th>Application Status</th>
<th>Resume File</th>
<th>Application Message</th>
<th>Application Action</th>
</tr>
</thead>
<tbody><?php foreach (($pageData['applications'] ?? []) as $app): ?><tr><td><?= (int)$app['id'] ?></td><td><?= e($app['applicant_name']) ?></td><td><?= e($app['email']) ?></td><td><?= e($app['job_title']) ?></td><td><?= e($app['status']) ?></td><td><?php if(!empty($app['resume_path'])): ?><a href="<?= APP_BASE ?>/Controller/Files/downloadResume.php?application_id=<?= (int)$app['id'] ?>">View Resume</a><?php else: ?>Not attached<?php endif; ?></td><td><?= e($app['cover_letter']) ?></td><td><form class="status-action-form" data-confirm-message="Update this application status?" method="post" action="<?= APP_BASE ?>/Controller/Forms/formController.php"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="form_type" value="recruiter-application-status"><input type="hidden" name="return_page" value="recruiter-applicants"><input type="hidden" name="application_id" value="<?= (int)$app['id'] ?>"><select name="status"><option <?= $app['status']==='Pending'?'selected':'' ?>>Pending</option><option <?= $app['status']==='Reviewed'?'selected':'' ?>>Reviewed</option><option <?= $app['status']==='Shortlisted'?'selected':'' ?>>Shortlisted</option><option <?= $app['status']==='Rejected'?'selected':'' ?>>Rejected</option><option <?= $app['status']==='Hired'?'selected':'' ?>>Hired</option></select><button type="submit">Update Application Status</button></form></td></tr><?php endforeach; ?><?php if(empty($pageData['applications'])): ?><tr><td colspan="8">No applications found.</td></tr><?php endif; ?></tbody>
</table>
</div>
</section>
<div class="profile-actions"><button type="button" onclick="openReviewForm(true)">Create Applicant Review</button></div>
<section aria-labelledby="review-form-heading" class="panel" id="review-form-panel" hidden>
<h2 id="review-form-heading">Create Applicant Review</h2>
<form data-confirm-message="Create or save changes to this applicant review?" action="<?= APP_BASE ?>/Controller/Forms/formController.php" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/><input name="form_type" type="hidden" value="recruiter-review"/><input name="return_page" type="hidden" value="recruiter-applicants"/>
<fieldset>
<legend>Review and Shortlisting Information</legend>
<div>
<input id="review-id" name="review_id" type="hidden"/>
</div>
<div>
<label for="application-id">Application ID</label>
<select id="application-id" name="application_id" required=""><option value="">Select an application</option><?php foreach (($pageData['applications'] ?? []) as $app): ?><option value="<?= (int)$app['id'] ?>"><?= (int)$app['id'] ?> - <?= e($app['applicant_name']) ?> - <?= e($app['job_title']) ?></option><?php endforeach; ?></select>
</div>
<div>

</div>
<div>
<label for="review-status">Review Status</label>
<select id="review-status" name="review_status" required="">
<option value="Pending">Pending</option>
<option value="Reviewed">Reviewed</option>
</select>
</div>
<div>
<label for="shortlist-status">Shortlist Status</label>
<select id="shortlist-status" name="shortlist_status" required="">
<option value="Pending">Pending</option>
<option value="Shortlisted">Shortlisted</option>
<option value="Not shortlisted">Not shortlisted</option>
</select>
</div>
<div>
<label for="review-rating">Rating</label>
<select id="review-rating" name="rating" required><option value="">Choose rating</option><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select>
</div>
<div>
<label for="remarks">Review Remarks</label>
<textarea id="remarks" name="remarks" rows="4"></textarea>
</div>
</fieldset>
<div class="profile-actions"><button id="review-submit-button" type="submit" data-confirm-message="Save this applicant review?">Create Review</button><button type="button" class="danger" onclick="closeReviewForm()">Cancel</button></div>
<p aria-live="polite" class="form-message" role="status"></p>
</form>
</section>
<section aria-labelledby="review-list-heading" class="table-panel">
<h2 id="review-list-heading">Applicant Review Records</h2>
<div class="table-wrap">
<table>
<caption>Review and shortlist decisions</caption>
<thead>
<tr>
<th>Review ID</th>
<th>Application ID</th>
<th>Rating</th>
<th>Review Status</th>
<th>Shortlist Status</th>
<th>Remarks</th>
<th>Created At</th><th>Action</th>
</tr>
</thead>
<tbody>
<?php foreach (($pageData['reviews'] ?? []) as $review): ?><tr><td><?= (int)$review['id'] ?></td><td><?= (int)($review['application_id'] ?? 0) ?></td><td><?= (int)$review['rating'] ?></td><td><?= e($review['review_status'] ?? 'Pending') ?></td><td><?= e($review['shortlist_status'] ?? $review['status']) ?></td><td><?= e($review['notes']) ?></td><td><?= e($review['created_at']) ?></td><td><div class="table-actions"><button type="button" onclick="editReview(<?= htmlspecialchars(json_encode($review, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>)">Edit Review</button><form method="post" action="<?= APP_BASE ?>/Controller/Forms/formController.php" onsubmit="return confirm('Delete this applicant review?')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="form_type" value="recruiter-review-delete"><input type="hidden" name="return_page" value="recruiter-applicants"><input type="hidden" name="review_id" value="<?= (int)$review['id'] ?>"><button class="danger" type="submit">Delete Review</button></form></div></td></tr><?php endforeach; ?><?php if(empty($pageData['reviews'])): ?><tr><td colspan="8">No review records found.</td></tr><?php endif; ?>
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

<script>
function openReviewForm(isCreate){
 const panel=document.getElementById('review-form-panel');
 const form=panel.querySelector('form');
 if(isCreate){form.reset();document.getElementById('review-id').value='';document.getElementById('review-form-heading').textContent='Create Applicant Review';document.getElementById('review-submit-button').textContent='Create Review';}
 panel.hidden=false;panel.scrollIntoView({behavior:'smooth'});
}
function closeReviewForm(){document.getElementById('review-form-panel').hidden=true;}
function editReview(r){
 openReviewForm(false);document.getElementById('review-form-heading').textContent='Edit Applicant Review';document.getElementById('review-submit-button').textContent='Save Review Changes';
 document.getElementById('review-id').value=r.id;
 document.getElementById('application-id').value=r.application_id;
 document.getElementById('review-status').value=r.review_status||'Pending';
 document.getElementById('shortlist-status').value=r.shortlist_status||r.status||'Pending';
 document.getElementById('review-rating').value=r.rating;
 document.getElementById('remarks').value=r.notes||'';
 document.getElementById('review-form-panel').scrollIntoView({behavior:'smooth'});
}
</script>
</body>
</html>