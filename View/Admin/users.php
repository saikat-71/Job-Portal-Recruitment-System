<?php // MVC View: admin-users ?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link href="<?= APP_BASE ?>/css/admin.css" rel="stylesheet"/>
    <link href="<?= APP_BASE ?>/css/users.css?v=2" rel="stylesheet"/>
    <link href="<?= APP_BASE ?>/images/favicon.svg" rel="icon"/>
    <link rel="stylesheet" href="<?= APP_BASE ?>/css/php-validation.css">
    <script>
        window.APP_BASE = <?= json_encode(APP_BASE) ?>;
        window.CSRF_TOKEN = <?= json_encode(csrfToken()) ?>;
    </script>
<link rel="stylesheet" href="<?= APP_BASE ?>/css/responsive.css">
</head>

<body class="admin-users-page">
<div>
    <?php require APP_ROOT . '/View/Layouts/flash.php'; ?>
</div>
<!-- Header -->
<div class="header">
<div class="logo">
    <a href="<?= APP_BASE ?>/index.php">
        <img alt="JobPortal" src="<?= APP_BASE ?>/images/logo.svg"/>
    </a>
</div>
    <h3>User Management</h3>
    <div class="user-info">
        <img alt="Profile"
             src="<?= !empty($pageData['profile']['profile_picture']) ? APP_BASE.'/'.e($pageData['profile']['profile_picture']) : APP_BASE.'/images/profile-placeholder.svg' ?>"/>
        <div>
            <h4><?= e($_SESSION['user']['name'] ?? '') ?></h4>
            <p><?= e($_SESSION['user']['role'] ?? 'Admin') ?></p>
        </div>
    </div>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <a href="<?= APP_BASE ?>/index.php?page=admin-dashboard">Dashboard</a>
    <a class="active" href="<?= APP_BASE ?>/index.php?page=admin-users">User Management</a>
    <a href="<?= APP_BASE ?>/index.php?page=admin-job-categories">Job Categories</a>
    <a href="<?= APP_BASE ?>/index.php?page=admin-job-posts">Job Posts</a>
    <a href="<?= APP_BASE ?>/index.php?page=admin-reports">Reports</a>
    <a data-logout="" href="<?= APP_BASE ?>/Controller/Authentication/logoutController.php">Logout</a>
</div>

<!-- Main Content -->
<div class="main">
    <h1>User Management</h1>
    <!-- Search and Add User Button -->
    <div class="user-controls">
        <input id="searchInput"
               placeholder="Search users by name, email or role..."
               type="text"/>
        <button class="add-btn" id="showFormBtn" type="button"> + Add New User</button>
    </div>

    <!-- Add/Edit User Form -->
    <div class="user-form hidden" id="userFormBox">
        <h2 id="formTitle">Add New User</h2>
        <form action="<?= APP_BASE ?>/Controller/Forms/formController.php"
              id="userForm"
              method="post">

            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/>
            <input name="form_type" id="userFormType" type="hidden" value="admin-user"/>
            <input name="user_id" id="userId" type="hidden" value=""/>
            <input name="return_page" type="hidden" value="admin-users"/>
            <label for="name">Full Name</label>
            <input id="name" name="name" placeholder="Enter full name" required type="text"/>
            <label for="email">Email</label>
            <input id="email" name="email" placeholder="Enter email" required type="email"/>
            <label for="password">Password</label>
            <input id="password" minlength="8" name="password"
                   placeholder="Set a password (required for new user)" type="password"/>
            <small id="passwordHelp">
                Enter a password of at least 8 characters.
            </small>
            <label for="gender">Gender</label>
<select id="gender" name="gender" required>
    <option value="">Select Gender</option>
    <option value="Male">Male</option>
    <option value="Female">Female</option>
    <option value="Other">Other</option>
    <option value="Prefer not to say">Prefer not to say</option>
</select>

<label for="dob">Date of Birth</label>
<input type="date" id="dob" name="dob">

<label for="contact">Contact Number</label>
<input type="tel" id="contact" name="contact"
       placeholder="Enter contact number">

<label for="address">Address</label>
<textarea id="address" name="address"
          placeholder="Enter address" rows="3"></textarea>
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="">Select Role</option>
                <option value="Admin">Admin</option>
                <option value="Recruiter">Recruiter</option>
                <option value="Job Seeker">Job Seeker</option>
                <option value="HR Manager">HR Manager</option>
            </select>
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>

            <button id="submitBtn" type="submit">Add User</button>
            <button class="cancel-btn" id="cancelBtn" type="button">Cancel</button>

        </form>
    </div>

    <!-- All Users Table -->
    <div class="recent-users">
        <h2>All Users</h2>
        <table id="usersTable">
            <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php foreach (($pageData['users'] ?? []) as $row): ?>
            <tr>
                <td><?= (int)$row['id'] ?></td>
                <td><?= e($row['name']) ?></td>
                <td><?= e($row['email']) ?></td>
                <td><?= e($row['role']) ?></td>
                <td><?= e($row['status']) ?></td>

                <td>
                    <!-- Edit Button -->
                    <button type="button"
                            class="edit-btn"
                            onclick="editUser(<?= htmlspecialchars(json_encode($row, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>)">
                        Edit
                    </button>

                    <!-- Activate / Deactivate Button -->
                    <form style="display:inline"
                          method="post"
                          action="<?= APP_BASE ?>/Controller/Forms/formController.php">

                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="form_type" value="admin-user-status">
                        <input type="hidden" name="user_id" value="<?= (int)$row['id'] ?>">

                        <input type="hidden" name="status"
                               value="<?= $row['status']==='Active'?'Inactive':'Active' ?>">

                        <button type="submit"
                                class="status-btn <?= $row['status']==='Active'?'deactivate-btn':'activate-btn' ?>">
                            <?= $row['status']==='Active'?'Deactivate':'Activate' ?>
                        </button>
                    </form>

                    <!-- Delete Button -->
                    <form style="display:inline"
                          method="post"
                          action="<?= APP_BASE ?>/Controller/Forms/formController.php"
                          onsubmit="return confirm('Delete this user?')">

                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="form_type" value="admin-user-delete">
                        <input type="hidden" name="user_id" value="<?= (int)$row['id'] ?>">

                        <button type="submit" class="delete-btn">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>

            <?php endforeach; ?>
            <?php if (empty($pageData['users'])): ?>
            <tr>
                <td colspan="6">No users found.</td>
            </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<!-- Footer -->
<div class="footer">
    <p>JobPortal - Job Portal &amp; Recruitment System</p>
</div>

<script src="<?= APP_BASE ?>/js/admin.js"></script>
<script src="<?= APP_BASE ?>/js/users-ui.js"></script>

</body>
</html>
