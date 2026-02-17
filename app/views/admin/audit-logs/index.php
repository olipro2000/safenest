<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Timestamp</th>
                <th>User</th>
                <th>Action</th>
                <th>Target</th>
                <th>IP Address</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
            <tr>
                <td><?= formatDate($log['created_at'], 'Y-m-d H:i:s') ?></td>
                <td><?= e($log['username'] ?? 'System') ?></td>
                <td><strong><?= e(strtoupper($log['action'])) ?></strong></td>
                <td><?= e($log['table_name']) ?> #<?= e($log['record_id']) ?></td>
                <td><?= e($log['ip_address']) ?></td>
            </tr>
             <!-- Could add a detail row here to show old_values/new_values json -->
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
