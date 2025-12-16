<?php require_once '../src/Views/layouts/header.php'; ?>

<h1>Manage Admins</h1>

<div class="card mb-4">
    <h2>Create New Admin</h2>
    <form action="<?= BASE_URL ?>/admin/admins/create" method="POST">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email">
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Create Admin</button>
    </form>
</div>

<div class="card">
    <h2>Existing Admins</h2>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($admins as $admin): ?>
                <tr>
                    <td><?= $admin['id'] ?></td>
                    <td><?= htmlspecialchars($admin['full_name']) ?></td>
                    <td><?= htmlspecialchars($admin['email']) ?></td>
                    <td><?= htmlspecialchars($admin['username']) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/admin/admins/edit?id=<?= $admin['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                        
                        <?php if ($admin['id'] != $_SESSION['user_id']): ?>
                        <form action="<?= BASE_URL ?>/admin/admins/delete" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                            <input type="hidden" name="id" value="<?= $admin['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
