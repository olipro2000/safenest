<div class="card">
    <h2><?= $post ? 'Edit' : 'Add' ?> Blog Post</h2>
    
    <form method="POST" enctype="multipart/form-data">
        <?= CSRF::field() ?>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Title *</label>
            <input type="text" name="title" required value="<?= e($post['title'] ?? '') ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Slug</label>
            <input type="text" name="slug" value="<?= e($post['slug'] ?? '') ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            <small style="color: #666;">Leave empty to auto-generate from title</small>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Excerpt</label>
            <textarea name="excerpt" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"><?= e($post['excerpt'] ?? '') ?></textarea>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Content *</label>
            <textarea name="content" required rows="10" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"><?= e($post['content'] ?? '') ?></textarea>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 600;">Featured Image</label>
            <input type="file" name="image" accept="image/*" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            <?php if (!empty($post['image'])): ?>
            <p style="margin-top: 5px; color: #666;">Current: <?= e($post['image']) ?></p>
            <?php endif; ?>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: flex; align-items: center; gap: 10px;">
                <input type="checkbox" name="is_published" <?= ($post['is_published'] ?? 0) ? 'checked' : '' ?>>
                <span>Published</span>
            </label>
        </div>
        
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Save</button>
            <a href="<?= url('/admin/blog') ?>" class="btn">Cancel</a>
        </div>
    </form>
</div>
