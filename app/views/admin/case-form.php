<div class="card">
    <h2><?= $case ? 'Edit' : 'Add' ?> Case</h2>
    
    <form method="POST">
        <?= CSRF::field() ?>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Client Name *</label>
            <input type="text" name="client_name" required value="<?= e($case['client_name'] ?? '') ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Client Phone</label>
            <input type="text" name="client_phone" value="<?= e($case['client_phone'] ?? '') ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Client Email</label>
            <input type="email" name="client_email" value="<?= e($case['client_email'] ?? '') ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Case Type *</label>
            <select name="case_type" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">Select Type</option>
                <option value="counseling" <?= ($case['case_type'] ?? '') === 'counseling' ? 'selected' : '' ?>>Counseling</option>
                <option value="child_protection" <?= ($case['case_type'] ?? '') === 'child_protection' ? 'selected' : '' ?>>Child Protection</option>
                <option value="family_support" <?= ($case['case_type'] ?? '') === 'family_support' ? 'selected' : '' ?>>Family Support</option>
                <option value="other" <?= ($case['case_type'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
            </select>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Status *</label>
            <select name="status" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="open" <?= ($case['status'] ?? 'open') === 'open' ? 'selected' : '' ?>>Open</option>
                <option value="in_progress" <?= ($case['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                <option value="closed" <?= ($case['status'] ?? '') === 'closed' ? 'selected' : '' ?>>Closed</option>
                <option value="follow_up" <?= ($case['status'] ?? '') === 'follow_up' ? 'selected' : '' ?>>Follow-up</option>
            </select>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Priority *</label>
            <select name="priority" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="low" <?= ($case['priority'] ?? '') === 'low' ? 'selected' : '' ?>>Low</option>
                <option value="medium" <?= ($case['priority'] ?? 'medium') === 'medium' ? 'selected' : '' ?>>Medium</option>
                <option value="high" <?= ($case['priority'] ?? '') === 'high' ? 'selected' : '' ?>>High</option>
                <option value="urgent" <?= ($case['priority'] ?? '') === 'urgent' ? 'selected' : '' ?>>Urgent</option>
            </select>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Assign To</label>
            <select name="assigned_to" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">Unassigned</option>
                <?php foreach ($counselors as $counselor): ?>
                <option value="<?= $counselor['id'] ?>" <?= ($case['assigned_to'] ?? '') == $counselor['id'] ? 'selected' : '' ?>><?= e($counselor['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Notes (Encrypted)</label>
            <textarea name="notes" rows="6" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"><?= e($case['notes'] ?? '') ?></textarea>
            <small style="color: #666;">These notes are encrypted with AES-256</small>
        </div>
        
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Save</button>
            <a href="<?= url('/admin/cases') ?>" class="btn">Cancel</a>
        </div>
    </form>
</div>
