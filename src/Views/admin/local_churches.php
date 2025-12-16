<?php require_once '../src/Views/layouts/header.php'; ?>

<h1>Manage Local Churches</h1>

<div class="card">
    <h3>Create New Local Church</h3>
    <form action="<?= BASE_URL ?>/admin/local-churches/create" method="POST">
        <label>Church Name</label>
        <input type="text" name="name" required placeholder="e.g. Muyumbu">
        
        <label>Assign to District</label>
        <select name="district_id" required>
            <option value="">Select District</option>
            <?php foreach ($districts as $district): ?>
                <option value="<?= $district['id'] ?>"><?= htmlspecialchars($district['name']) ?></option>
            <?php endforeach; ?>
        </select>
        
        <button type="submit" class="btn btn-success">Create Church</button>
    </form>
</div>

<div class="card">
    <h3>Existing Local Churches</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>District</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($churches as $church): ?>
            <tr>
                <td><?= $church['id'] ?></td>
                <td><?= htmlspecialchars($church['name']) ?></td>
                <td><?= htmlspecialchars($church['district_name']) ?></td>
                <td>
                    <a href="<?= BASE_URL ?>/admin/local-churches/edit?id=<?= $church['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                    <form action="<?= BASE_URL ?>/admin/local-churches/delete" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="id" value="<?= $church['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
