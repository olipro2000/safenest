<div class="actions-toolbar">
    <a href="<?= baseUrl('/admin/blog/create') ?>" class="btn btn-primary">New Post</a>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Status</th>
                <th>Published</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posts as $post): ?>
            <tr>
                <td><?= e(truncate($post['title'], 50)) ?></td>
                 <!-- We need to fetch author name if not joined. In admin view controller usually simpler to just show ID or join.
                      The model findAll() doesn't join. Let's assume for now we might just show ID or blank if we don't want to complicate.
                      Actually, let's just show text for now. -->
                <td><?= e($post['author_id']) ?></td> 
                <td><span class="badge badge-status <?= e($post['status']) ?>"><?= ucfirst($post['status']) ?></span></td>
                <td><?= $post['published_at'] ? formatDate($post['published_at'], 'Y-m-d') : '-' ?></td>
                <td>
                    <a href="<?= baseUrl('/admin/blog/edit/' . $post['id']) ?>" class="btn-sm">Edit</a>
                    <form action="<?= baseUrl('/admin/blog/delete') ?>" method="POST" style="display:inline;" onsubmit="return confirm('Delete post?');">
                        <?= CSRF::field() ?>
                        <input type="hidden" name="id" value="<?= $post['id'] ?>">
                        <button type="submit" class="btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
