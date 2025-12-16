<?php require_once '../src/Views/layouts/header.php'; ?>

<h1>Edit Pastor</h1>

<div class="card">
    <form action="<?= BASE_URL ?>/admin/pastors/update" method="POST">
        <input type="hidden" name="id" value="<?= $pastor['id'] ?>">
        
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?= htmlspecialchars($pastor['full_name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($pastor['email']) ?>">
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($pastor['username']) ?>" required>
        </div>
        <div class="form-group">
            <label>Password (Leave blank to keep current)</label>
            <input type="password" name="password">
        </div>
        
        <div class="form-group">
            <label>Assigned District (Current: <?= htmlspecialchars($pastor['district_name'] ?? 'None') ?>)</label>
            <p class="text-muted">To change district, please remove the current assignment logic is complex (one-to-one). For basic CRUD, changing district via this form requires updating `pastor_assignments` table which is separate. Currently not implemented in this simplified form.</p>
        </div>
        
        <button type="submit" class="btn btn-primary">Update Pastor</button>
        <a href="<?= BASE_URL ?>/admin/pastors" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
