<?php require_once '../src/Views/layouts/header.php'; ?>

<h1>Edit Preacher</h1>

<div class="card">
    <form action="<?= BASE_URL ?>/pastor/preachers/update" method="POST">
        <input type="hidden" name="id" value="<?= $preacher['id'] ?>">
        
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($preacher['name']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>Local Church</label>
            <select name="local_church_id" required>
                <?php foreach ($localChurches as $church): ?>
                    <option value="<?= $church['id'] ?>" <?= $church['id'] == $preacher['local_church_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($church['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($preacher['phone']) ?>">
        </div>
        
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($preacher['email']) ?>">
        </div>
        
        <button type="submit" class="btn btn-primary">Update Preacher</button>
        <a href="<?= BASE_URL ?>/pastor/preachers" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
