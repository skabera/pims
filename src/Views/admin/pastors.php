<?php require_once '../src/Views/layouts/header.php'; ?>

<h1>Manage Pastors</h1>

<div class="card">
    <h3>Create New Pastor Account</h3>
    <form action="<?= BASE_URL ?>/admin/pastors/create" method="POST">
        <div style="display: flex; gap: 10px;">
            <div style="flex:1;">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>
            <div style="flex:1;">
                <label>Email (Optional)</label>
                <input type="text" name="email">
            </div>
        </div>
        
        <div style="display: flex; gap: 10px;">
            <div style="flex:1;">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div style="flex:1;">
                <label>Password</label>
                <input type="text" name="password" required>
            </div>
        </div>

        <label>Assign to District</label>
        <select name="district_id" required>
            <option value="">Select District</option>
            <?php foreach ($districts as $district): ?>
                <option value="<?= $district['id'] ?>"><?= htmlspecialchars($district['name']) ?></option>
            <?php endforeach; ?>
        </select>
        
        <button type="submit" class="btn btn-success" style="margin-top: 10px;">Create Pastor</button>
    </form>
</div>

<div class="card">
    <h3>Existing Pastors</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Username</th>
                <th>Assigned District</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pastors as $pastor): ?>
            <tr>
                <td><?= $pastor['id'] ?></td>
                <td><?= htmlspecialchars($pastor['full_name']) ?></td>
                <td><?= htmlspecialchars($pastor['username']) ?></td>
                <td><?= htmlspecialchars($pastor['district_name'] ?? 'Unassigned') ?></td>
                <td>
                    <a href="<?= BASE_URL ?>/admin/pastors/edit?id=<?= $pastor['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                    <form action="<?= BASE_URL ?>/admin/pastors/delete" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="id" value="<?= $pastor['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
