<div class="actions-toolbar">
    <a href="<?= baseUrl('/admin/cases/create') ?>" class="btn btn-primary">Open New Case</a>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Case #</th>
                <th>Client</th>
                <th>Type</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Assigned To</th>
                <th>Opened</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cases as $case): ?>
            <tr>
                <td><strong><?= e($case['case_number']) ?></strong></td>
                <td><?= e($case['client_name']) ?></td>
                <td><?= ucfirst(str_replace('_', ' ', $case['case_type'])) ?></td>
                <td><span class="badge badge-priority <?= e($case['priority']) ?>"><?= ucfirst($case['priority']) ?></span></td>
                <td><span class="badge badge-status <?= e($case['status']) ?>"><?= ucfirst($case['status']) ?></span></td>
                <td><?= $case['assigned_to'] ?></td> <!-- Should resolve user name -->
                <td><?= formatDate($case['created_at'], 'Y-m-d') ?></td>
                <td>
                    <a href="<?= baseUrl('/admin/cases/view/' . $case['id']) ?>" class="btn-sm">View Details</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<style>
.badge-priority.high, .badge-priority.urgent { background-color: #e74c3c; }
.badge-priority.medium { background-color: #f39c12; }
.badge-priority.low { background-color: #3498db; }
</style>
