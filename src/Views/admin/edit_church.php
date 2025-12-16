<?php require_once '../src/Views/layouts/header.php'; ?>

<h1>Edit Local Church</h1>

<div class="card">
    <form action="<?= BASE_URL ?>/admin/local-churches/update" method="POST">
        <input type="hidden" name="id" value="<?= $church['id'] ?>">
        
        <div class="form-group">
            <label>Church Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($church['name']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>District</label>
            <select name="district_id" required>
                <?php foreach ($districts as $district): ?>
                    <option value="<?= $district['id'] ?>" <?= $district['id'] == $church['district_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($district['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Update Church</button>
        <a href="<?= BASE_URL ?>/admin/local-churches" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
