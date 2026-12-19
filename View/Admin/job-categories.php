<?php // MVC View: admin-job-categories ?>
<!DOCTYPE html>

<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Job Categories</title>
<link href="<?= APP_BASE ?>/css/admin.css" rel="stylesheet"/>
<link href="<?= APP_BASE ?>/css/job-categories.css?v=<?= filemtime(APP_ROOT . '/css/job-categories.css') ?>" rel="stylesheet"/>
<link href="<?= APP_BASE ?>/images/favicon.svg" rel="icon"/>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/php-validation.css">
<script>window.APP_BASE = <?= json_encode(APP_BASE) ?>;</script>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/responsive.css">
</head>

<body>
<div class="category-flash">
    <?php require APP_ROOT . '/View/Layouts/flash.php'; ?>
</div>
<div class="header">
<div class="logo">
    <a href="<?= APP_BASE ?>/index.php">
        <img alt="JobPortal" src="<?= APP_BASE ?>/images/logo.svg"/>
    </a>
</div>
<h3>Job Categories</h3>
<div class="user-info">
<img alt="Profile" src="<?= !empty($pageData['profile']['profile_picture']) ? APP_BASE.'/'.e($pageData['profile']['profile_picture']) : APP_BASE.'/images/profile-placeholder.svg' ?>"/>
<div>
<h4><?= e($_SESSION['user']['name'] ?? '') ?></h4>
<p>Admin</p>
</div>
</div>
</div>
<div class="sidebar">
<a href="<?= APP_BASE ?>/index.php?page=admin-dashboard">Dashboard</a>
<a href="<?= APP_BASE ?>/index.php?page=admin-users">User Management</a>
<a class="active" href="<?= APP_BASE ?>/index.php?page=admin-job-categories">Job Categories</a>
<a href="<?= APP_BASE ?>/index.php?page=admin-job-posts">Job Posts</a>
<a href="<?= APP_BASE ?>/index.php?page=admin-reports">Reports</a>
<a data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">Logout</a>
</div>
<div class="main">
<h1>Job Categories</h1>
<div class="category-controls">
<input id="searchInput" placeholder="Search categories..." type="text"/>
<button class="add-btn" id="showFormBtn" type="button"> + Add New Category </button>
</div>
<div class="category-form hidden" id="categoryFormBox">
<h2 id="formTitle">Add New Category</h2>
<form action="<?= APP_BASE ?>/Controller/Forms/formController.php" id="categoryForm" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/><input name="form_type" id="categoryFormType" type="hidden" value="admin-category"/><input name="category_id" id="categoryId" type="hidden" value=""/><input name="return_page" type="hidden" value="admin-job-categories"/>
<label for="categoryName">Category Name</label>
<input id="categoryName" name="categoryname" placeholder="Enter category name" required="" type="text"/>
<label for="description">Description</label>
<textarea id="description" name="description" placeholder="Enter description" required=""></textarea>
<label for="status">Status</label>
<select id="status" name="status" required="">
<option value="Active">Active</option>
<option value="Inactive">Inactive</option>
</select>
<button id="submitBtn" type="submit">Add Category</button>
<button class="cancel-btn" id="cancelBtn" type="button"> Cancel </button>
</form>
</div>
<div class="recent-users">
<h2>All Categories</h2>
<table id="categoryTable">
<tr>
<th>Category ID</th>
<th>Category Name</th>
<th>Description</th>
<th>Status</th>
<th>Action</th>
</tr>
<?php foreach (($pageData['categories'] ?? []) as $cat): ?><tr><td><?= (int)$cat['id'] ?></td><td><?= e($cat['category_name']) ?></td><td><?= e($cat['description']) ?></td><td><?= e($cat['status']) ?></td><td><button type="button" class="edit-btn" onclick="editCategory(<?= htmlspecialchars(json_encode($cat, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>)">Edit</button><form style="display:inline" method="post" action="<?= APP_BASE ?>/Controller/Forms/formController.php"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="form_type" value="admin-category-status"><input type="hidden" name="category_id" value="<?= (int)$cat['id'] ?>"><input type="hidden" name="status" value="<?= $cat['status']==='Active'?'Inactive':'Active' ?>">
<button type="submit" class="<?= $cat['status'] === 'Active' ? 'deactivate-btn' : 'activate-btn' ?>">
    <?= $cat['status'] === 'Active' ? 'Deactivate' : 'Activate' ?>
</button></form>
<form style="display:inline" method="post" action="<?= APP_BASE ?>/Controller/Forms/formController.php" onsubmit="return confirm('Delete this category? Jobs will not be deleted.')">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="form_type" value="admin-category-delete">
    <input type="hidden" name="category_id" value="<?= (int)$cat['id'] ?>">
    <button class="delete-btn" type="submit">Delete</button>
</form>
</td></tr><?php endforeach; ?>
<?php if (empty($pageData['categories'])): ?><tr><td colspan="5">No categories found.</td></tr><?php endif; ?>
</table>
</div>
</div>
<div class="footer">
<p>JobPortal - Job Portal &amp; Recruitment System</p>
</div>
<script src="<?= APP_BASE ?>/js/admin.js"></script>
<script src="<?= APP_BASE ?>/js/job-categories.js"></script>
</body>
</html>