<?php require_once '../src/Views/layouts/header.php'; ?>

<h1>Manage Preachers</h1>

<div class="card">
    <h3>Register New Preacher</h3>
    <form action="<?= BASE_URL ?>/pastor/preachers/create" method="POST">
        <div style="display: flex; gap: 10px;">
            <div style="flex:1;">
                <label>Name</label>
                <input type="text" name="name" required>
            </div>
            <div style="flex:1;">
                <label>Local Church</label>
                <select name="local_church_id" required>
                    <option value="">Select Church</option>
                    <?php foreach ($localChurches as $church): ?>
                        <option value="<?= $church['id'] ?>"><?= htmlspecialchars($church['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div style="display: flex; gap: 10px;">
            <div style="flex:1;">
                <label>Phone</label>
                <input type="text" name="phone">
            </div>
            <div style="flex:1;">
                <label>Email</label>
                <input type="text" name="email">
            </div>
        </div>

        <div style="display: flex; gap: 10px;">
            <div style="flex:1;">
                <label>Username (for login)</label>
                <input type="text" name="username" required>
            </div>
            <div style="flex:1;">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
        </div>
        
        <button type="submit" class="btn btn-success" style="margin-top: 10px;">Save Preacher</button>
    </form>
</div>

<div class="card">
    <h3>My Assigned Preachers</h3>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Local Church</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($preachers as $preacher): ?>
            <tr>
                <td><?= htmlspecialchars($preacher['name']) ?></td>
                <td><?= htmlspecialchars($preacher['local_church_name']) ?></td>
                <td><?= htmlspecialchars($preacher['phone']) ?></td>
                <td><?= htmlspecialchars($preacher['phone']) ?></td>
                <td><?= htmlspecialchars($preacher['email']) ?></td>
                <td>
                    <a href="<?= BASE_URL ?>/pastor/preachers/edit?id=<?= $preacher['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                    <form action="<?= BASE_URL ?>/pastor/preachers/delete" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="id" value="<?= $preacher['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
