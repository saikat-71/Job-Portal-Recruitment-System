<?php // MVC View: hr-manager-hiring ?>
<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Hiring and Selection | JobPortal</title>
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
<a href="<?= APP_BASE ?>/index.php?page=hr-manager-interviews">▤ Interviews</a>
<a href="<?= APP_BASE ?>/index.php?page=hr-manager-evaluations">♙ Candidates</a>
<a class="active" href="<?= APP_BASE ?>/index.php?page=hr-manager-hiring">✓ Hiring</a>
<a href="<?= APP_BASE ?>/index.php?page=profile">⚙ My Profile</a>
<a data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">⇥ Logout</a>
</nav>
</aside>
<main class="hr-main">
<a class="hr-back" href="<?= APP_BASE ?>/index.php?page=hr-manager-dashboard">← Back to Dashboard</a>
<h1>Hiring and Selection Management</h1>
<section class="hr-panel">
<h2>Add / Update Hiring Record</h2>
<form action="<?= APP_BASE ?>/Controller/Forms/formController.php" id="hiring-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/><input name="form_type" type="hidden" value="hr-hiring"/><input name="return_page" type="hidden" value="hr-manager-hiring"/>
<input name="id" type="hidden"/>
<div class="hr-form-grid">
<label>Candidate Name<input name="candidate" required=""/></label>
<label>Job Position<input name="position" required=""/></label>
<label>Hiring Status<select name="status"><option>Under Review</option><option>Shortlisted</option><option>Selected</option><option>Offer Sent</option><option>Hired</option><option>Rejected</option></select></label>
<label>Decision / Offer Date<input name="date" type="date"/></label>
<label class="full">Hiring Notes<textarea name="notes" placeholder="Add hiring decision notes..." rows="4"></textarea></label>
</div>
<div class="hr-buttons"><button type="submit">Save Hiring Record</button><button class="secondary" type="reset">Clear</button></div>
<p class="hr-message" id="hi-message" role="status"></p>
</form>
</section>
<h2>Hiring &amp; Selection Records</h2>
<div class="hr-table-wrap"><table><thead><tr><th>Candidate</th><th>Position</th><th>Status</th><th>Date</th><th>Notes</th><th>Actions</th></tr></thead><tbody id="hiring-rows"><?php foreach (($pageData['hiring'] ?? []) as $row): ?><tr><td><?= e($row['candidate']) ?></td><td><?= e($row['position']) ?></td><td><?= e($row['decision']) ?></td><td><?= e($row['decision_date'] ?? '') ?></td><td><?= e($row['notes']) ?></td><td><button type="button" onclick="editHrRecord(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>)">Edit</button><form method="post" action="<?= APP_BASE ?>/Controller/Forms/formController.php" onsubmit="return confirm('Delete this hiring record?')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="form_type" value="hr-hiring-delete"><input type="hidden" name="return_page" value="hr-manager-hiring"><input type="hidden" name="record_id" value="<?= (int)$row['id'] ?>"><button type="submit">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div>
</main>
</div>

<script>function editHrRecord(r){var f=document.getElementById('hiring-form');f.elements.id.value=r.id;f.elements.candidate.value=r.candidate;f.elements.position.value=r.position;f.elements.status.value=r.decision;f.elements.date.value=r.decision_date||'';f.elements.notes.value=r.notes||'';f.scrollIntoView({behavior:'smooth'});}</script>
</body>
</html>
