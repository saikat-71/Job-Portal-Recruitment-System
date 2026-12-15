<?php // MVC View: hr-manager-interviews ?>
<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Interview Schedule | JobPortal</title>
<link href="<?= APP_BASE ?>/css/hr-manager.css" rel="stylesheet"/>
<script defer="" src="<?= APP_BASE ?>/js/hr-manager.js"></script>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/php-validation.css">
<script>window.APP_BASE = <?= json_encode(APP_BASE) ?>;</script>
<script>window.CSRF_TOKEN = <?= json_encode(csrfToken()) ?>;</script>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/responsive.css">
</head>
<body><div><?php require APP_ROOT . '/View/Layouts/flash.php'; ?></div>
<header class="hr-topbar">
<a class="hr-brand" href="<?= APP_BASE ?>/index.php?page=hr-manager-dashboard">JobPortal</a>
<div class="hr-top-title">HR Manager Dashboard</div>
<div class="hr-user"><span class="hr-avatar">HR</span><span><?= e($_SESSION['user']['name'] ?? 'HR Manager') ?></span></div>
</header>
<div class="hr-layout">
<aside class="hr-sidebar">
<nav>
<a href="<?= APP_BASE ?>/index.php?page=hr-manager-dashboard">▦ Dashboard</a>
<a class="active" href="<?= APP_BASE ?>/index.php?page=hr-manager-interviews">▤ Interviews</a>
<a href="<?= APP_BASE ?>/index.php?page=hr-manager-evaluations">♙ Candidates</a>
<a href="<?= APP_BASE ?>/index.php?page=hr-manager-hiring">✓ Hiring</a>
<a href="<?= APP_BASE ?>/index.php?page=profile">⚙ My Profile</a>
<a data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">⇥ Logout</a>
</nav>
</aside>
<main class="hr-main">
<a class="hr-back" href="<?= APP_BASE ?>/index.php?page=hr-manager-dashboard">← Back to Dashboard</a>
<h1>Interview Schedule Creation</h1>
<section class="hr-panel">
<h2>Create / Update Interview</h2>
<form action="<?= APP_BASE ?>/Controller/Forms/formController.php" id="interview-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/><input name="form_type" type="hidden" value="hr-interview"/><input name="return_page" type="hidden" value="hr-manager-interviews"/>
<input name="id" type="hidden"/>
<div class="hr-form-grid">
<label>Candidate Name<input name="candidate" required=""/></label>
<label>Job Title<input name="position" required=""/></label>
<label>Interview Date<input name="date" required="" type="date"/></label>
<label>Interview Time<input name="time" required="" type="time"/></label>
<label>Interview Type<select name="mode"><option>In-person</option><option>Online</option><option>Phone</option></select></label>
<label>Location / Meeting Link<input name="location" placeholder="Office room or meeting link"/></label>
<label>Status<select name="status"><option>Scheduled</option><option>Completed</option><option>Cancelled</option></select></label>
</div>
<div class="hr-buttons"><button type="submit">Save Interview</button><button class="secondary" type="reset">Clear</button></div>
<p class="hr-message" id="iv-message" role="status"></p>
</form>
</section>
<h2>Interview Schedule</h2>
<div class="hr-table-wrap"><table><thead><tr><th>Candidate</th><th>Position</th><th>Date</th><th>Time</th><th>Type</th><th>Status</th><th>Actions</th></tr></thead><tbody id="interview-rows"><?php foreach (($pageData['interviews'] ?? []) as $row): ?><tr><td><?= e($row['candidate']) ?></td><td><?= e($row['position']) ?></td><td><?= e($row['interview_date']) ?></td><td><?= e($row['interview_time']) ?></td><td><?= e($row['mode']) ?></td><td><?= e($row['status']) ?></td><td><button type="button" onclick="editHrRecord(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>)">Edit</button><form method="post" action="<?= APP_BASE ?>/Controller/Forms/formController.php" onsubmit="return confirm('Delete this interview?')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="form_type" value="hr-interview-delete"><input type="hidden" name="return_page" value="hr-manager-interviews"><input type="hidden" name="record_id" value="<?= (int)$row['id'] ?>"><button type="submit">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div>
</main>
</div>

<script>function editHrRecord(r){var f=document.getElementById('interview-form');f.elements.id.value=r.id;f.elements.candidate.value=r.candidate;f.elements.position.value=r.position;f.elements.date.value=r.interview_date;f.elements.time.value=r.interview_time;f.elements.mode.value=r.mode;f.elements.location.value=r.location||'';f.elements.status.value=r.status;f.scrollIntoView({behavior:'smooth'});}</script>
</body>
</html>
