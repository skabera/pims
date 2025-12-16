<?php require_once '../src/Views/layouts/header.php'; ?>

<h1>Edit Admin</h1>

<div class="card">
    <form action="<?= BASE_URL ?>/admin/admins/update" method="POST">
        <input type="hidden" name="id" value="<?= $admin['id'] ?>">
        
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?= htmlspecialchars($admin['full_name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>">
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($admin['username']) ?>" required>
        </div>
        <div class="form-group">
            <label>Password (Leave blank to keep current)</label>
            <input type="password" name="password">
        </div>
        
        <button type="submit" class="btn btn-primary">Update Admin</button>
        <a href="<?= BASE_URL ?>/admin/admins" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
