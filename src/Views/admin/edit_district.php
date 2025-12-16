<?php require_once '../src/Views/layouts/header.php'; ?>

<h1>Edit District</h1>

<div class="card">
    <form action="<?= BASE_URL ?>/admin/districts/update" method="POST">
        <input type="hidden" name="id" value="<?= $district['id'] ?>">
        
        <div class="form-group">
            <label>District Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($district['name']) ?>" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Update District</button>
        <a href="<?= BASE_URL ?>/admin/districts" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
