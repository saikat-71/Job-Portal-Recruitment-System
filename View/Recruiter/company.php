<?php // MVC View: recruiter-company ?>
<!DOCTYPE html>

<html>
<head>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>Company Profile | JobPortal</title>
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
<p class="header-title">Company Profile</p>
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
<a href="<?= APP_BASE ?>/index.php?page=recruiter-applicants">Applicants</a>
</li>
<li>
<a aria-current="page" href="<?= APP_BASE ?>/index.php?page=recruiter-company">Company Profile</a>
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
<h1 class="page-heading">Company Profile</h1>
<section aria-labelledby="company-summary-title" class="company-summary" id="company-summary" <?= empty($pageData['companies'])?'hidden':'' ?>>
<h2 id="company-summary-title">Company Information</h2>
<div class="company-top">
<img alt="Company logo" class="company-logo" height="110" id="company-logo-view" src="<?= !empty($pageData['companies'][0]['company_logo']) ? APP_BASE.'/'.e($pageData['companies'][0]['company_logo']) : APP_BASE.'/images/company-placeholder.svg' ?>" width="110"/>
<div>
<h3 id="company-name-view"><?= e($pageData['companies'][0]['company_name'] ?? '') ?></h3>
<p id="company-location-view"><?= e($pageData['companies'][0]['company_location'] ?? '') ?></p>
</div>
</div>
<dl class="company-details">
<div>
<dt>Company Information</dt>
<dd id="company-information-view"><?= e($pageData['companies'][0]['company_information'] ?? '') ?></dd>
</div>
<div>
<dt>Recruiter Contact</dt>
<dd id="company-contact-view"><?= e($_SESSION['user']['email'] ?? '') ?></dd>
</div>
</dl>

</section>
<div class="profile-actions"><button type="button" onclick="openCompanyForm(true)">Create Company Profile</button></div>
<section aria-labelledby="company-form-heading" class="panel" id="company-edit" hidden>
<h2 id="company-form-heading">Create Company Profile</h2>
<form data-confirm-message="Create or save changes to this company profile?" action="<?= APP_BASE ?>/Controller/Forms/formController.php" enctype="multipart/form-data" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/><input name="form_type" type="hidden" value="recruiter-company"/><input name="return_page" type="hidden" value="recruiter-company"/>
<input id="company-id" name="company_id" type="hidden"/>
<input id="company-user-id" name="user_id" type="hidden"/>
<fieldset>
<legend>Company Details</legend>
<div>
<label for="company-name">Company Name</label>
<input id="company-name" maxlength="150" name="company_name" required="" type="text"/>
</div>
<div>
<label for="company-location">Company Location</label>
<input id="company-location" maxlength="255" name="company_location" placeholder="Enter company address" required="" type="text"/>
</div>
<div>
<label for="company-information">Company Information</label>
<textarea id="company-information" name="company_information" rows="5"></textarea>
</div>
<div>
<label for="company-logo">Upload or Change Company Logo (JPG, PNG or WEBP; maximum 2 MB)</label>
<input accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" id="company-logo" name="company_logo" type="file"/>
</div>
</fieldset>
<div class="profile-actions"><button id="company-submit-button" type="submit" data-confirm-message="Save this company profile?">Create Company Profile</button><button type="button" class="danger" onclick="closeCompanyForm()">Cancel</button></div>
<p aria-live="polite" class="form-status" role="status"></p>
</form>
</section>
<section class="panel"><h2>Saved Company Profiles</h2><div class="table-wrap"><table><thead><tr><th>Company</th><th>Location</th><th>Information</th><th>Action</th></tr></thead><tbody><?php foreach (($pageData['companies'] ?? []) as $company): ?><tr><td><?= e($company['company_name']) ?></td><td><?= e($company['company_location']) ?></td><td><?= e($company['company_information']) ?></td><td><div class="table-actions"><button type="button" onclick="editCompany(<?= htmlspecialchars(json_encode($company, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>)">Edit Company Profile</button><form method="post" action="<?= APP_BASE ?>/Controller/Forms/formController.php" onsubmit="return confirm('Delete this company profile? Jobs will remain but will no longer be linked to this company.')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="form_type" value="recruiter-company-delete"><input type="hidden" name="return_page" value="recruiter-company"><input type="hidden" name="company_id" value="<?= (int)$company['id'] ?>"><button class="danger" type="submit">Delete Company Profile</button></form></div></td></tr><?php endforeach; ?></tbody></table></div></section>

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
function openCompanyForm(isCreate){
 const panel=document.getElementById('company-edit');const form=panel.querySelector('form');
 if(isCreate){form.reset();document.getElementById('company-id').value='';document.getElementById('company-form-heading').textContent='Create Company Profile';document.getElementById('company-submit-button').textContent='Create Company Profile';}
 panel.hidden=false;panel.scrollIntoView({behavior:'smooth'});
}
function closeCompanyForm(){document.getElementById('company-edit').hidden=true;}
function editCompany(c){openCompanyForm(false);document.getElementById('company-form-heading').textContent='Edit Company Profile';document.getElementById('company-submit-button').textContent='Save Company Changes';document.getElementById('company-id').value=c.id;document.getElementById('company-name').value=c.company_name;document.getElementById('company-location').value=c.company_location;document.getElementById('company-information').value=c.company_information||'';document.getElementById('company-edit').scrollIntoView({behavior:'smooth'});}</script>
</body>
</html>
