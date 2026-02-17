<div class="card">
    <h2>Audit Logs</h2>
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Action</th>
                <th>Details</th>
                <th>IP Address</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
            <tr>
                <td><?= e($log['user_name'] ?? 'System') ?></td>
                <td><?= e($log['action']) ?></td>
                <td><?= e($log['details']) ?></td>
                <td><?= e($log['ip_address']) ?></td>
                <td><?= date('M d, Y H:i', strtotime($log['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
