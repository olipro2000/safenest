<div class="card">
    <form action="<?= baseUrl('/admin/blog/update') ?>" method="POST" enctype="multipart/form-data">
        <?= CSRF::field() ?>
        <input type="hidden" name="id" value="<?= e($post['id']) ?>">
        
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" class="form-control" value="<?= e($post['title']) ?>" required>
        </div>

        <div class="form-group">
            <label for="slug">Slug</label>
            <input type="text" id="slug" name="slug" class="form-control" value="<?= e($post['slug']) ?>" required>
        </div>

        <div class="form-group">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" class="form-control">
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $post['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="image">Featured Image</label>
            <?php if ($post['featured_image']): ?>
                <div style="margin-bottom: 5px;">
                    <img src="<?= asset('uploads/blog/' . e($post['featured_image'])) ?>" alt="Current" style="height: 100px;">
                </div>
            <?php endif; ?>
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
            <label for="excerpt">Excerpt</label>
            <textarea id="excerpt" name="excerpt" class="form-control" rows="3"><?= e($post['excerpt']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="content">Content</label>
            <textarea id="content" name="content" class="form-control" rows="12"><?= e($post['content']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="draft" <?= $post['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="published" <?= $post['status'] == 'published' ? 'selected' : '' ?>>Published</option>
            </select>
        </div>

        <div class="form-actions">
            <a href="<?= baseUrl('/admin/blog') ?>" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Post</button>
        </div>
    </form>
</div>
