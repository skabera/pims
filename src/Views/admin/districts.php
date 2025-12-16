<?php require_once '../src/Views/layouts/header.php'; ?>

<h1>Manage Districts</h1>

<div class="card">
    <h3>Create New District</h3>
    <form action="<?= BASE_URL ?>/admin/districts/create" method="POST">
        <label>District Name</label>
        <input type="text" name="name" required placeholder="e.g. Murehe">
        <button type="submit" class="btn btn-success">Create District</button>
    </form>
</div>

<div class="card">
    <h3>Existing Districts</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($districts as $district): ?>
            <tr>
                <td><?= $district['id'] ?></td>
                <td><?= htmlspecialchars($district['name']) ?></td>
                <td>
                    <a href="<?= BASE_URL ?>/admin/districts/edit?id=<?= $district['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                    <form action="<?= BASE_URL ?>/admin/districts/delete" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="id" value="<?= $district['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
