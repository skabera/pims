<?php require_once '../src/Views/layouts/header.php'; ?>

<h2>Admin Dashboard</h2>
<div style="display: flex; gap: 20px;">
    <div class="card" style="flex: 1;">
        <h3>Districts</h3>
        <p>Manage District Churches</p>
        <a href="<?= BASE_URL ?>/admin/districts" class="btn btn-primary">Go to Districts</a>
    </div>
    <div class="card" style="flex: 1;">
        <h3>Local Churches</h3>
        <p>Manage Local Churches</p>
        <a href="<?= BASE_URL ?>/admin/local-churches" class="btn btn-primary">Go to Churches</a>
    </div>
    <div class="card" style="flex: 1;">
        <h3>Pastors</h3>
        <p>Manage Pastors & Assignments</p>
        <a href="<?= BASE_URL ?>/admin/pastors" class="btn btn-primary">Go to Pastors</a>
    </div>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
