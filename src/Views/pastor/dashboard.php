<?php require_once '../src/Views/layouts/header.php'; ?>

<h2>Pastor Dashboard</h2>

<div style="display: flex; gap: 20px;">
    <div class="card" style="flex: 1; background-color: #e8f5e9;">
        <h3 style="color: #2e7d32;">Pending Invitations</h3>
        <p style="font-size: 2rem; font-weight: bold; margin: 10px 0;"><?= $pending_count ?></p>
        <a href="<?= BASE_URL ?>/pastor/invitations" class="btn btn-success">Review Invitations</a>
    </div>
    
    <div class="card" style="flex: 1;">
        <h3>My Preachers</h3>
        <p>Manage Preachers in your District</p>
        <a href="<?= BASE_URL ?>/pastor/preachers" class="btn btn-primary">Go to Preachers</a>
    </div>

    <div class="card" style="flex: 1;">
        <h3>Create Invitation</h3>
        <p>Send a preacher to another church</p>
        <a href="<?= BASE_URL ?>/pastor/invitations/create" class="btn btn-primary">New Invitation</a>
    </div>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
