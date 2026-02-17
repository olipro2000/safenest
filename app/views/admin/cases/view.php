<div class="row">
    <div class="col-8">
        <div class="card mb-3">
            <h3>Details</h3>
            <table class="data-table">
                <tr>
                    <th>Client Name</th>
                    <td><?= e($case['client_name']) ?></td>
                </tr>
                <tr>
                    <th>Contact</th>
                    <td><?= e($case['client_contact']) ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= e($case['client_email']) ?></td>
                </tr>
                <tr>
                    <th>Type</th>
                    <td><?= ucfirst(str_replace('_', ' ', $case['case_type'])) ?></td>
                </tr>
                <tr>
                    <th>Assigned To</th>
                    <td><?= $assignedUser ? e($assignedUser['username']) : 'Unassigned' ?></td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td><?= nl2br(e($case['description'])) ?></td>
                </tr>
            </table>
        </div>

        <div class="card">
            <h3>Case Notes (Confidential)</h3>
            <div class="notes-list" style="max-height: 400px; overflow-y: auto; margin-bottom: 2rem;">
                <?php foreach ($notes as $note): ?>
                    <div class="note-item" style="border-bottom: 1px solid #eee; padding: 1rem 0;">
                        <div class="note-meta" style="font-size: 0.85rem; color: #666; margin-bottom: 0.5rem;">
                            <strong><?= e($note['author_name']) ?></strong> &bull; <?= formatDate($note['created_at'], 'M d, Y H:i') ?>
                        </div>
                        <div class="note-content">
                            <?= nl2br(e($note['content'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($notes)): ?>
                    <p class="text-muted">No notes yet.</p>
                <?php endif; ?>
            </div>

            <hr>

            <form action="<?= baseUrl('/admin/cases/add-note') ?>" method="POST">
                <?= CSRF::field() ?>
                <input type="hidden" name="case_id" value="<?= e($case['id']) ?>">
                <div class="form-group">
                    <label for="note_content">Add Confidential Note</label>
                    <textarea id="note_content" name="note_content" class="form-control" rows="3" required placeholder="Type new note..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Add Note</button>
            </form>
        </div>
    </div>

    <div class="col-4">
        <div class="card">
            <h3>Status</h3>
            <div class="status-display mb-2">
                <span class="badge badge-status <?= e($case['status']) ?>" style="font-size: 1.2rem; display: block; padding: 0.5rem;"><?= ucfirst(str_replace('_', ' ', $case['status'])) ?></span>
            </div>
            
            <form action="<?= baseUrl('/admin/cases/update-status') ?>" method="POST">
                <?= CSRF::field() ?>
                <input type="hidden" name="case_id" value="<?= e($case['id']) ?>">
                <div class="form-group">
                    <label for="status">Update Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="open" <?= $case['status'] == 'open' ? 'selected' : '' ?>>Open</option>
                        <option value="in_progress" <?= $case['status'] == 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                        <option value="on_hold" <?= $case['status'] == 'on_hold' ? 'selected' : '' ?>>On Hold</option>
                        <option value="closed" <?= $case['status'] == 'closed' ? 'selected' : '' ?>>Closed</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary btn-block">Update Status</button>
            </form>
        </div>

        <div class="card mt-3">
             <h3>Meta</h3>
             <p><strong>Created:</strong> <?= formatDate($case['created_at']) ?></p>
             <p><strong>Last Update:</strong> <?= formatDate($case['updated_at']) ?></p>
        </div>
        
        <div class="mt-3">
            <a href="<?= baseUrl('/admin/cases') ?>" class="btn btn-outline">&laquo; Back to Cases</a>
        </div>
    </div>
</div>

<style>
.row { display: flex; flex-wrap: wrap; margin: 0 -15px; }
.col-8 { width: 66.666667%; padding: 0 15px; }
.col-4 { width: 33.333333%; padding: 0 15px; }
.mb-3 { margin-bottom: 1rem; }
.mt-3 { margin-top: 1rem; }
.btn-block { width: 100%; }
.btn-outline { 
    display: inline-block; 
    padding: 0.375rem 0.75rem; 
    border: 1px solid #ced4da; 
    background: transparent; 
    color: #495057; 
    border-radius: 0.25rem; 
    text-decoration: none; 
}
.btn-outline:hover { background: #e2e6ea; }
</style>
