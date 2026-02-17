<div class="card">
    <form action="<?= baseUrl('/admin/cases/store') ?>" method="POST">
        <?= CSRF::field() ?>
        
        <div class="row">
            <div class="col-6">
                 <div class="form-group">
                    <label for="client_name">Client Name</label>
                    <input type="text" id="client_name" name="client_name" class="form-control" required>
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="client_contact">Contact Phone</label>
                    <input type="text" id="client_contact" name="client_contact" class="form-control">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="client_email">Client Email (Optional)</label>
            <input type="email" id="client_email" name="client_email" class="form-control">
        </div>

        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label for="case_type">Case Type</label>
                    <select id="case_type" name="case_type" class="form-control">
                        <option value="family_counseling">Family Counseling</option>
                        <option value="child_protection">Child Protection</option>
                        <option value="parenting_education">Parenting Education</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>
            <div class="col-6">
                 <div class="form-group">
                    <label for="priority">Priority</label>
                    <select id="priority" name="priority" class="form-control">
                        <option value="medium">Medium</option>
                        <option value="low">Low</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="assigned_to">Assign To</label>
            <select id="assigned_to" name="assigned_to" class="form-control">
                <option value="">Assign to Me</option>
                <?php if (isset($counselors) && is_array($counselors)): ?>
                    <?php foreach ($counselors as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= e($c['username']) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="description">Case Description</label>
            <textarea id="description" name="description" class="form-control" rows="3" required></textarea>
        </div>

        <div class="form-group">
            <label for="initial_note">Initial Confidential Note (Encrypted)</label>
            <textarea id="initial_note" name="initial_note" class="form-control" rows="4" placeholder="Enter sensitive case details here..."></textarea>
        </div>

        <div class="form-actions">
            <a href="<?= baseUrl('/admin/cases') ?>" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Open Case</button>
        </div>
    </form>
</div>
