<?php
class BlogPost extends Model {
    protected $table = 'blog_posts';

    public function getPublished() {
        return $this->query("SELECT * FROM {$this->table} WHERE is_published = 1 ORDER BY published_at DESC")->fetchAll();
    }

    public function getBySlug($slug) {
        return $this->first('slug', $slug);
    }

    public function getWithAuthor($id) {
        $stmt = $this->query("SELECT b.*, u.full_name as author_name FROM {$this->table} b LEFT JOIN users u ON b.author_id = u.id WHERE b.id = ?", [$id]);
        return $stmt->fetch();
    }
}
