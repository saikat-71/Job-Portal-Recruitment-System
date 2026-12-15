<?php // MVC View: hr-manager-evaluations ?>
<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Candidate Evaluation | JobPortal</title>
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
<a class="active" href="<?= APP_BASE ?>/index.php?page=hr-manager-evaluations">♙ Candidates</a>
<a href="<?= APP_BASE ?>/index.php?page=hr-manager-hiring">✓ Hiring</a>
<a href="<?= APP_BASE ?>/index.php?page=profile">⚙ My Profile</a>
<a data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">⇥ Logout</a>
</nav>
</aside>
<main class="hr-main">
<a class="hr-back" href="<?= APP_BASE ?>/index.php?page=hr-manager-dashboard">← Back to Dashboard</a>
<h1>Candidate Evaluation</h1>
<section class="hr-panel">
<h2>Add / Update Candidate Evaluation</h2>
<form action="<?= APP_BASE ?>/Controller/Forms/formController.php" id="evaluation-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/><input name="form_type" type="hidden" value="hr-evaluation"/><input name="return_page" type="hidden" value="hr-manager-evaluations"/>
<input name="id" type="hidden"/>
<div class="hr-form-grid">
<label>Candidate Name<input name="candidate" required=""/></label>
<label>Job Position<input name="position" required=""/></label>
<label>Interview Rating<select name="rating" required=""><option value="">Choose rating</option><option>1</option><option>2</option><option>3</option><option>4</option><option>5</option></select></label>
<label>Evaluation Result<select name="result"><option>Pending</option><option>Recommended</option><option>Not Recommended</option></select></label>
<label class="full">Interview Feedback<textarea name="feedback" placeholder="Write interview feedback..." required="" rows="4"></textarea></label>
</div>
<div class="hr-buttons"><button type="submit">Save Evaluation</button><button class="secondary" type="reset">Clear</button></div>
<p class="hr-message" id="ev-message" role="status"></p>
</form>
</section>
<h2>Candidate Evaluation Records</h2>
<div class="hr-table-wrap"><table><thead><tr><th>Candidate</th><th>Position</th><th>Rating</th><th>Result</th><th>Feedback</th><th>Actions</th></tr></thead><tbody id="evaluation-rows"><?php foreach (($pageData['evaluations'] ?? []) as $row): ?><tr><td><?= e($row['candidate']) ?></td><td><?= e($row['position']) ?></td><td><?= e($row['score']) ?></td><td><?= e($row['status']) ?></td><td><?= e($row['feedback']) ?></td><td><button type="button" onclick="editHrRecord(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>)">Edit</button><form method="post" action="<?= APP_BASE ?>/Controller/Forms/formController.php" onsubmit="return confirm('Delete this evaluation?')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="form_type" value="hr-evaluation-delete"><input type="hidden" name="return_page" value="hr-manager-evaluations"><input type="hidden" name="record_id" value="<?= (int)$row['id'] ?>"><button type="submit">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div>
</main>
</div>

<script>function editHrRecord(r){var f=document.getElementById('evaluation-form');f.elements.id.value=r.id;f.elements.candidate.value=r.candidate;f.elements.position.value=r.position;f.elements.rating.value=r.score;f.elements.result.value=r.status;f.elements.feedback.value=r.feedback||'';f.scrollIntoView({behavior:'smooth'});}</script>
</body>
</html>
