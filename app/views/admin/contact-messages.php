<div class="card">
    <h2>Contact Messages</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($messages)): ?>
            <tr>
                <td colspan="6" style="text-align: center;">No messages yet.</td>
            </tr>
            <?php else: ?>
            <?php foreach ($messages as $message): ?>
            <tr style="<?= !$message['is_read'] ? 'background: #f0f8ff; font-weight: 600;' : '' ?>">
                <td><?= e($message['name']) ?></td>
                <td><?= e($message['email']) ?></td>
                <td><?= e($message['subject']) ?></td>
                <td><?= date('M d, Y H:i', strtotime($message['created_at'])) ?></td>
                <td><?= $message['is_read'] ? 'Read' : 'Unread' ?></td>
                <td>
                    <a href="<?= url('/admin/contact-messages/view/' . $message['id']) ?>" class="btn">View</a>
                    <a href="<?= url('/admin/contact-messages/delete/' . $message['id']) ?>" class="btn btn-danger" onclick="return confirm('Delete this message?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
