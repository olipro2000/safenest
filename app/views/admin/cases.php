<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2 style="margin: 0;">Case Management</h2>
        <div>
            <a href="<?= url('/admin/cases/add') ?>" class="btn btn-success">Add New Case</a>
            <a href="<?= url('/admin/cases/export') ?>" class="btn btn-success">Export CSV</a>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Case #</th>
                <th>Client</th>
                <th>Type</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Assigned To</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($cases)): ?>
            <tr>
                <td colspan="8" style="text-align: center;">No cases yet. Add your first case!</td>
            </tr>
            <?php else: ?>
            <?php foreach ($cases as $case): ?>
            <tr>
                <td><?= e($case['case_number']) ?></td>
                <td><?= e($case['client_name']) ?></td>
                <td><?= e($case['case_type']) ?></td>
                <td><?= e($case['status']) ?></td>
                <td><?= e($case['priority']) ?></td>
                <td><?= e($case['assigned_name'] ?? 'Unassigned') ?></td>
                <td><?= date('M d, Y', strtotime($case['created_at'])) ?></td>
                <td>
                    <a href="<?= url('/admin/cases/edit/' . $case['id']) ?>" class="btn">Edit</a>
                    <?php if (Auth::hasRole(['super_admin', 'admin'])): ?>
                    <a href="<?= url('/admin/cases/delete/' . $case['id']) ?>" class="btn btn-danger" onclick="return confirm('Delete this case?')">Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
