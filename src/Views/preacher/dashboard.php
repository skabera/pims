<?php require_once '../src/Views/layouts/header.php'; ?>

<h1>My Invitations</h1>

<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Inviting Church (Host)</th>
                    <th>From Church (Source)</th>
                    <th>Purpose</th>
                    <th>Status</th>
                    <th>Rejection Reason</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($invitations)): ?>
                <tr>
                    <td colspan="6" style="text-align:center;">No invitations found.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($invitations as $invitation): ?>
                    <tr>
                        <td><?= htmlspecialchars($invitation['invitation_date']) ?></td>
                        <td><?= htmlspecialchars($invitation['inviting_church_name']) ?></td>
                        <td><?= htmlspecialchars($invitation['invited_church_name']) ?></td>
                        <td><?= htmlspecialchars($invitation['purpose']) ?></td>
                        <td>
                            <span class="status-badge status-<?= $invitation['status'] ?>">
                                <?= ucfirst($invitation['status']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($invitation['rejection_reason'] ?: '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
