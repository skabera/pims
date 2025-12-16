<?php require_once '../src/Views/layouts/header.php'; ?>

<h1>Invitation Management</h1>

<div style="margin-bottom: 2rem;">
    <a href="<?= BASE_URL ?>/pastor/invitations/create" class="btn btn-primary" style="padding: 10px 20px; font-size: 1.1rem;">+ Create New Invitation</a>
</div>

<div class="card">
    <h3>Incoming Invitations (To My Churches)</h3>
    <?php if (empty($received)): ?>
        <p>No invitations received.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>From (Church)</th>
                <th>To (Church)</th>
                <th>Preacher</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($received as $invite): ?>
            <tr>
                <td><?= htmlspecialchars($invite['inviting_church_name']) ?></td>
                <td><?= htmlspecialchars($invite['invited_church_name']) ?></td>
                <td><?= htmlspecialchars($invite['preacher_name']) ?></td>
                <td><?= htmlspecialchars($invite['invitation_date']) ?></td>
                <td>
                    <span style="padding: 4px 8px; border-radius: 4px; color: white; background: 
                        <?= $invite['status'] == 'approved' ? '#28a745' : ($invite['status'] == 'rejected' ? '#dc3545' : '#ffc107') ?>">
                        <?= ucfirst($invite['status']) ?>
                    </span>
                </td>
                <td>
                    <?php if ($invite['status'] == 'pending'): ?>
                        <form action="<?= BASE_URL ?>/pastor/invitations/approve" method="POST" style="display:inline;">
                            <input type="hidden" name="invitation_id" value="<?= $invite['id'] ?>">
                            <button type="submit" class="btn btn-success">Approve</button>
                        </form>
                        <button onclick="document.getElementById('reject-<?= $invite['id'] ?>').style.display='block'" class="btn btn-danger">Reject</button>
                        
                        <div id="reject-<?= $invite['id'] ?>" style="display:none; margin-top: 5px;">
                            <form action="<?= BASE_URL ?>/pastor/invitations/reject" method="POST">
                                <input type="hidden" name="invitation_id" value="<?= $invite['id'] ?>">
                                <input type="text" name="reason" placeholder="Reason for rejection" required>
                                <button type="submit" class="btn btn-danger btn-sm">Confirm Reject</button>
                            </form>
                        </div>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div class="card">
    <h3>Outgoing Invitations (Sent by My Churches)</h3>
    <?php if (empty($sent)): ?>
        <p>No invitations sent.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>From (Church)</th>
                <th>To (Church)</th>
                <th>Preacher</th>
                <th>Date</th>
                <th>Status</th>
                <th>Rejection Reason</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sent as $invite): ?>
            <tr>
                <td><?= htmlspecialchars($invite['inviting_church_name']) ?></td>
                <td><?= htmlspecialchars($invite['invited_church_name']) ?></td>
                <td><?= htmlspecialchars($invite['preacher_name']) ?></td>
                <td><?= htmlspecialchars($invite['invitation_date']) ?></td>
                <td>
                    <span style="padding: 4px 8px; border-radius: 4px; color: white; background: 
                        <?= $invite['status'] == 'approved' ? '#28a745' : ($invite['status'] == 'rejected' ? '#dc3545' : '#ffc107') ?>">
                        <?= ucfirst($invite['status']) ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($invite['rejection_reason'] ?? '-') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php require_once '../src/Views/layouts/footer.php'; ?>
