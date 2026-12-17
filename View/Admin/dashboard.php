<?php // MVC View: admin-dashboard ?>
<!DOCTYPE html>

<html>
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>Admin Dashboard | JobPortal</title>
<link href="<?= APP_BASE ?>/images/favicon.svg" rel="icon"/>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/php-validation.css">
<link rel="stylesheet" href="<?= APP_BASE ?>/css/responsive.css?v=<?= time() ?>">
<link rel="stylesheet" href="<?= APP_BASE ?>/css/admin.css?v=<?= filemtime(APP_ROOT . '/css/admin.css') ?>">
<script>window.APP_BASE = <?= json_encode(APP_BASE) ?>;</script>
</head>
<body class="admin-dashboard">
<div>
    <?php
    $oldSuccess = $_SESSION['form_success'] ?? null;
    unset($_SESSION['form_success']);

    require APP_ROOT . '/View/Layouts/flash.php';

    if ($oldSuccess !== null) {
        $_SESSION['form_success'] = $oldSuccess;
    }
    ?>
</div><div class="header">
<div class="logo">
    <a href="<?= APP_BASE ?>/index.php">
        <img alt="JobPortal" src="<?= APP_BASE ?>/images/logo.svg"/>
    </a>
</div>
<h3>Admin Dashboard</h3>
<div class="user-info">
<img alt="Profile" src="<?= !empty($pageData['profile']['profile_picture']) ? APP_BASE.'/'.e($pageData['profile']['profile_picture']) : APP_BASE.'/images/profile-placeholder.svg' ?>"/>
<div>
<h4 id="headerName"><?= e($_SESSION['user']['name'] ?? '') ?></h4>
<p>Admin</p>
</div>
</div>
</div>
<div class="sidebar">
<a class="active" href="<?= APP_BASE ?>/index.php?page=admin-dashboard">Dashboard</a>
<a href="<?= APP_BASE ?>/index.php?page=admin-users">User Management</a>
<a href="<?= APP_BASE ?>/index.php?page=admin-job-categories">Job Categories</a>
<a href="<?= APP_BASE ?>/index.php?page=admin-job-posts">Job Posts</a>
<a href="<?= APP_BASE ?>/index.php?page=admin-reports">Reports</a>
<a data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">Logout</a>
</div>
<div class="main">
<div id="dashboardContent">
<h1>Admin Dashboard</h1>
<div class="profile-button-container">
<button class="view-profile-btn" id="viewProfileBtn" type="button"> View Profile </button>
</div>
<div class="cards">
<div class="card">
<h3>Total Users</h3>
<h2><?= (int)($pageData['counts']['users'] ?? 0) ?></h2>
</div>
<div class="card">
<h3>Recruiters</h3>
<h2><?= (int)($pageData['counts']['recruiters'] ?? 0) ?></h2>
</div>
<div class="card">
<h3>Job Seekers</h3>
<h2><?= (int)($pageData['counts']['seekers'] ?? 0) ?></h2>
</div>
<div class="card">
<h3>Job Posts</h3>
<h2><?= (int)($pageData['counts']['jobs'] ?? 0) ?></h2>
</div>
</div>
<div class="recent-users">
<h2>Recent Users</h2>
<table>
<tr>
<th>Name</th>
<th>Role</th>
<th>Status</th>
</tr>
<?php foreach (($pageData['counts']['recent_users'] ?? []) as $recent): ?>
<tr><td><?= e($recent['name']) ?></td><td><?= e($recent['role']) ?></td><td><?= e($recent['status']) ?></td></tr>
<?php endforeach; ?>
</table>
</div>
</div>
<div id="profileSection" style="display:none;">
<h1>My Profile</h1>
<form action="<?= APP_BASE ?>/Controller/Forms/formController.php" id="adminProfileForm" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="form_type" value="profile-update">
    <input type="hidden" name="return_page" value="admin-dashboard">
<label>Profile Picture</label>
<img
    src="<?= !empty($pageData['profile']['profile_picture'])
        ? APP_BASE.'/'.e($pageData['profile']['profile_picture'])
        : APP_BASE.'/images/profile-placeholder.svg' ?>"
    alt="Profile Picture"
    width="120"
    height="120"
    style="display:block; margin:10px 0; border-radius:50%; object-fit:cover;"
/>
<input
    type="file"
    id="profilePicture"
    name="profile_picture"
    accept="image/*"
    disabled
/>
<label>Full Name</label>
<input disabled id="profileName" name="name" required type="text" value="<?= e($pageData['profile']['name'] ?? '') ?>"/>
<label>Email</label>
<input disabled id="profileEmail" name="email" required type="email" value="<?= e($pageData['profile']['email'] ?? '') ?>"/>
<label>Role</label>
<input disabled id="profileRole" name="profilerole" type="text" value="Admin"/>

<label>Gender</label>
<select id="profileGender" name="gender" disabled>

    <option value="Male"
        <?= ($pageData['profile']['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>
        Male
    </option>

    <option value="Female"
        <?= ($pageData['profile']['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>
        Female
    </option>

    <option value="Other"
        <?= ($pageData['profile']['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>
        Other
    </option>

    <option value="Prefer not to say"
        <?= ($pageData['profile']['gender'] ?? '') === 'Prefer not to say' ? 'selected' : '' ?>>
        Prefer not to say
    </option>
</select>

<label>Date of Birth</label>
<input disabled id="profileDOB" name="dob" type="date" value="<?= e($pageData['profile']['dob'] ?? '') ?>"/>
<label>Contact</label>
<input disabled id="profileContact" name="contact" type="text" value="<?= e($pageData['profile']['contact'] ?? '') ?>"/>
<label>Address</label>
<textarea disabled id="profileAddress" name="address"><?= e($pageData['profile']['address'] ?? '') ?></textarea>
<label>Status</label>
<input disabled id="profileStatus" name="profilestatus" type="text" value="<?= e($pageData['profile']['status'] ?? '') ?>"/>
<div class="profile-actions">
<button id="editProfileBtn" type="button">Edit Profile</button>
<button id="saveProfileBtn" style="display:none;" type="submit">Save Change</button>
<button id="cancelProfileBtn" style="display:none;" type="button">Cancel</button>
<button id="backDashboardBtn" type="button">Back to Dashboard</button>
</div>
</form>
<p id="profileMessage"></p>
</div>
</div>
<div class="footer">
<p>JobPortal - Job Portal &amp; Recruitment System</p>
</div>
<script src="<?= APP_BASE ?>/js/admin.js"></script>
</body>
</html>
