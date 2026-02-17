<div class="card">
    <h2>Contact Message</h2>
    
    <div style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 4px;">
        <div style="display: grid; grid-template-columns: 150px 1fr; gap: 10px; margin-bottom: 10px;">
            <strong>From:</strong>
            <span><?= e($message['name']) ?></span>
        </div>
        <div style="display: grid; grid-template-columns: 150px 1fr; gap: 10px; margin-bottom: 10px;">
            <strong>Email:</strong>
            <span><a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a></span>
        </div>
        <?php if (!empty($message['phone'])): ?>
        <div style="display: grid; grid-template-columns: 150px 1fr; gap: 10px; margin-bottom: 10px;">
            <strong>Phone:</strong>
            <span><?= e($message['phone']) ?></span>
        </div>
        <?php endif; ?>
        <div style="display: grid; grid-template-columns: 150px 1fr; gap: 10px; margin-bottom: 10px;">
            <strong>Subject:</strong>
            <span><?= e($message['subject']) ?></span>
        </div>
        <div style="display: grid; grid-template-columns: 150px 1fr; gap: 10px; margin-bottom: 10px;">
            <strong>Date:</strong>
            <span><?= date('F d, Y H:i', strtotime($message['created_at'])) ?></span>
        </div>
    </div>
    
    <div style="margin-bottom: 20px;">
        <strong style="display: block; margin-bottom: 10px;">Message:</strong>
        <div style="padding: 15px; background: white; border: 1px solid #ddd; border-radius: 4px;"><?= nl2br(e($message['message'])) ?></div>
    </div>
    
    <div style="display: flex; gap: 10px;">
        <a href="<?= url('/admin/contact-messages') ?>" class="btn">Back to Messages</a>
        <a href="mailto:<?= e($message['email']) ?>" class="btn btn-success">Reply via Email</a>
        <a href="<?= url('/admin/contact-messages/delete/' . $message['id']) ?>" class="btn btn-danger" onclick="return confirm('Delete?')">Delete</a>
    </div>
</div>
