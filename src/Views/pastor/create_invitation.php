<?php require_once '../src/Views/layouts/header.php'; ?>

<h1>Create Invitation</h1>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <?php if (isset($error)): ?>
        <div class="alert alert-danger" style="color: red; background: #ffe6e6; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <form action="<?= BASE_URL ?>/pastor/invitations/create" method="POST">
        
        <div class="form-group">
            <label><strong>1. Select Source Church (Preacher's Church)</strong></label>
            <select name="invited_church_id" required>
                <option value="">Select Church...</option>
                <?php foreach ($allChurches as $church): ?>
                    <option value="<?= $church['id'] ?>"><?= htmlspecialchars($church['district_name']) ?> - <?= htmlspecialchars($church['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label><strong>2. Select Preacher (To Invite)</strong></label>
            <select name="preacher_id" required>
                <?php foreach ($allPreachers as $preacher): ?>
                    <option value="<?= $preacher['id'] ?>" data-church-id="<?= $preacher['local_church_id'] ?>">
                        <?= htmlspecialchars($preacher['name']) ?> (<?= $preacher['local_church_name'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label><strong>3. Select Destination Church (Your Church)</strong></label>
            <select name="inviting_church_id" required>
                <?php foreach ($myChurches as $church): ?>
                    <option value="<?= $church['id'] ?>"><?= htmlspecialchars($church['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Invitation Date</label>
            <input type="date" name="date" required>
        </div>

        <div class="form-group">
            <label>Purpose</label>
            <textarea name="purpose" rows="3" required placeholder="e.g. Sabbath Service, Special Event..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Invitation</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Note: 'invited_church_id' corresponds to the Source Church in this inverted UI
    const sourceChurchSelect = document.querySelector('select[name="invited_church_id"]');
    const preacherSelect = document.querySelector('select[name="preacher_id"]');
    const preacherOptions = Array.from(preacherSelect.options);

    function filterPreachers() {
        const selectedChurchId = sourceChurchSelect.value;
        
        // Reset selection
        preacherSelect.value = "";
        
        let hasVisibleOption = false;

        preacherOptions.forEach(option => {
            const preacherChurchId = option.getAttribute('data-church-id');
            
            if (selectedChurchId === "" || preacherChurchId === selectedChurchId) {
                // If no church selected, hide all? Or show all? Let's hide all until church selected
                if (selectedChurchId === "") {
                     option.style.display = 'none';
                     option.disabled = true;
                } else {
                    option.style.display = '';
                    option.disabled = false;
                    if (!hasVisibleOption) {
                        preacherSelect.value = option.value; 
                        hasVisibleOption = true;
                    }
                }
            } else {
                option.style.display = 'none';
                option.disabled = true;
            }
        });
    }

    sourceChurchSelect.addEventListener('change', filterPreachers);
    
    // Initial run
    filterPreachers();
});
</script>

<?php require_once '../src/Views/layouts/footer.php'; ?>
