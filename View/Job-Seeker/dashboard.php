<?php // MVC View: job-seeker-dashboard ?>
<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>Job Seeker Dashboard | JobPortal</title>
<link href="<?= APP_BASE ?>/images/favicon.svg" rel="icon" type="image/svg+xml"/>
<link href="<?= APP_BASE ?>/css/style.css" rel="stylesheet"/>
<link href="<?= APP_BASE ?>/css/dashboard.css" rel="stylesheet"/>
<link href="<?= APP_BASE ?>/css/job-seeker.css" rel="stylesheet"/>
<script defer="" src="<?= APP_BASE ?>/js/job-seeker.js"></script>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/php-validation.css">
<script>window.APP_BASE = <?= json_encode(APP_BASE) ?>;</script>
<script>window.CSRF_TOKEN = <?= json_encode(csrfToken()) ?>;</script>
<script>window.SEEKER_DATA = <?= json_encode(["jobs"=>$pageData["jobs"]??[],"resumes"=>$pageData["resumes"]??[],"applications"=>$pageData["applications"]??[],"saved"=>$pageData["saved_jobs"]??[]], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>;</script>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/responsive.css">
</head>
<body><div><?php require APP_ROOT . '/View/Layouts/flash.php'; ?></div>
<header class="site-header">
<div class="container header-inner">
<a class="brand" href="<?= APP_BASE ?>/index.php?page=home">
<img alt="JobPortal" height="40" src="<?= APP_BASE ?>/images/logo.svg" width="155"/>
</a>
<p class="header-title">Job Seeker Dashboard</p>
<div class="header-profile">
<img alt="Profile picture" height="48" id="header-profile-photo" src="<?= !empty($pageData['profile']['profile_picture']) ? APP_BASE.'/'.e($pageData['profile']['profile_picture']) : APP_BASE.'/images/profile-placeholder.svg' ?>" width="48"/>
<div class="header-profile-info">
<strong id="header-profile-name"><?= e($_SESSION['user']['name'] ?? '') ?></strong>
<span id="header-profile-role">Job Seeker</span>
</div>
</div>
</div>
</header>
<main class="job-seeker-app" id="portal">
<aside id="sidebar">
<h2>JobPortal</h2>
<button onclick="showPage('dashboard')" type="button">Dashboard</button>
<button onclick="showPage('profile')" type="button">My Profile</button>
<button onclick="showPage('applications')" type="button">Applications</button>
<button onclick="showPage('resumes')" type="button">Resumes</button>
<button onclick="showPage('savedJobs')" type="button">Saved Jobs</button>
<button id="logoutButton" onclick="logout()" type="button">Logout</button>
</aside>
<div id="content">
<div class="page" id="profile">
<h2>My Profile</h2>
<hr/>
<div id="photoBox">
<img alt="Your photo" id="photo" src="<?= !empty($pageData['profile']['profile_picture']) ? APP_BASE.'/'.e($pageData['profile']['profile_picture']) : APP_BASE.'/images/profile-placeholder.svg' ?>"/>
</div>
<label>Name</label>
<input id="name" type="text" value="<?= e($pageData['profile']['name'] ?? '') ?>" readonly/>
<label>Email</label>
<input id="email" type="email" value="<?= e($pageData['profile']['email'] ?? '') ?>" readonly/>
<label>Phone</label>
<input id="phone" type="text" value="<?= e($pageData['profile']['contact'] ?? '') ?>" readonly/>
<p>Update your personal information, profile photo or password from your account profile.</p>
<div id="updateArea">
<button onclick="updateProfile()" type="button">Update Profile</button>
</div>
</div>
</div>
<div class="page" id="dashboard">
<h2>Dashboard</h2>
<hr/>
<p>Choose a job to apply for or save.</p>
<label>Available Jobs</label>
<select id="jobChoice" onchange="showJobDetails()"><option value="">Select a job</option></select>
<label>Job Details</label>
<textarea id="jobDetails" readonly="" rows="5"></textarea>
<div class="buttonRow">
<button onclick="startApplication()" type="button">Apply</button>
<button onclick="saveJob()" type="button">Save Job</button>
</div>
</div>
<div class="page" id="applications">
<h2>Applications</h2>
<hr/>
<h3>Create or Edit Application</h3>
<p class="note">To create an application, first click Apply on the Dashboard.</p>
<label>Selected Job</label>
<input id="applicationJob" readonly="" type="text"/>
<label>Choose Resume</label>
<select id="applicationResume"></select>
<label>Cover Letter</label>
<textarea id="coverLetter" rows="4"></textarea>
<div class="buttonRow">
<button onclick="submitApplication()" type="button">Submit / Update</button>
<button class="gray" onclick="clearApplication()" type="button">Clear</button>
</div>
<h3>Submitted Applications</h3>
<select id="applicationList" onchange="showApplication()">
<option value="">No applications</option>
</select>
<label>Application Details</label>
<textarea id="applicationDetails" readonly="" rows="7"></textarea>
<div class="buttonRow">
<button onclick="editApplication()" type="button">Edit Selected</button>
<button class="red" onclick="withdrawApplication()" type="button">Withdraw Selected</button>
</div>
</div>
<div class="page" id="resumes">
<h2>Resumes</h2>
<hr/>
<label>Resume Title</label>
<input id="resumeTitle" type="text"/>
<label>Education, Experience and Skills</label>
<textarea id="resumeInformation" rows="5"></textarea>
<label>Upload or Replace File (optional)</label>
<input accept=".pdf,.doc,.docx,.txt" id="resumeFile" type="file"/>
<p class="note">
          You may create a text resume without uploading a file.
          When editing, leave the file field empty to keep the old file.
        </p>
<div class="buttonRow">
<button onclick="saveResume()" type="button">Save Resume</button>
<button class="gray" onclick="clearResume()" type="button">Clear</button>
</div>
<h3>Your Resumes</h3>
<select id="resumeList" onchange="showResume()">
<option value="">No resumes</option>
</select>
<label>Resume Details</label>
<textarea id="resumeDetails" readonly="" rows="7"></textarea>
<div class="buttonRow">
<button onclick="editResume()" type="button">Edit Selected</button>
<button class="red" onclick="deleteResume()" type="button">Delete Selected</button>
</div>
</div>
<div class="page" id="savedJobs">
<h2>Saved Jobs</h2>
<hr/>
<label>Your Saved Jobs</label>
<select id="savedList" onchange="showSavedJob()">
<option value="">No saved jobs</option>
</select>
<label>Job Details</label>
<textarea id="savedDetails" readonly="" rows="5"></textarea>
<label>Personal Notes</label>
<textarea id="savedNotes" rows="4"></textarea>
<label>Priority</label>
<select id="savedPriority">
<option>Low</option>
<option>Medium</option>
<option>High</option>
</select>
<div class="buttonRow">
<button onclick="updateSavedJob()" type="button">Update</button>
<button class="red" onclick="removeSavedJob()" type="button">Remove</button>
</div>
</div>
</div>
<section class="panel" aria-labelledby="database-jobs-title"><h2 id="database-jobs-title">Available Jobs (Database)</h2><div class="table-wrap"><table><thead><tr><th>Job Title</th><th>Company</th><th>Category</th><th>Location</th><th>Description</th><th>Action</th></tr></thead><tbody><?php foreach (($pageData['jobs'] ?? []) as $job): ?><tr><td><?= e($job['title']) ?></td><td><?= e($job['company_name'] ?? '-') ?></td><td><?= e($job['category_name'] ?? '-') ?></td><td><?= e($job['location']) ?></td><td><?= e($job['description']) ?></td><td><button type="button" onclick="document.getElementById('jobChoice').value='<?= (int)$job['id'] ?>';showJobDetails();startApplication();">Apply</button></td></tr><?php endforeach; ?></tbody></table></div></section>
</main>
<footer class="site-footer">
<div class="container footer-inner">
<p>JobPortal - Job Portal &amp; Recruitment System</p>
</div>
</footer>
</body>
</html>
