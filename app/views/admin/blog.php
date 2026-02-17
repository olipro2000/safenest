<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2 style="margin: 0;">Blog Posts</h2>
        <a href="<?= url('/admin/blog/add') ?>" class="btn btn-success">Add New Post</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Published</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($posts)): ?>
            <tr>
                <td colspan="6" style="text-align: center;">No blog posts yet. Add your first post!</td>
            </tr>
            <?php else: ?>
            <?php foreach ($posts as $post): ?>
            <tr>
                <td><?= e($post['title']) ?></td>
                <td><?= e($post['slug']) ?></td>
                <td><?= $post['is_published'] ? 'Published' : 'Draft' ?></td>
                <td><?= $post['published_at'] ? date('M d, Y', strtotime($post['published_at'])) : '-' ?></td>
                <td><?= date('M d, Y', strtotime($post['created_at'])) ?></td>
                <td>
                    <a href="<?= url('/admin/blog/edit/' . $post['id']) ?>" class="btn">Edit</a>
                    <a href="<?= url('/admin/blog/delete/' . $post['id']) ?>" class="btn btn-danger" onclick="return confirm('Delete this post?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
