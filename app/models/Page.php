<?php
class Page extends Model {
    protected $table = 'pages';

    public function getBySlug($slug) {
        return $this->first('slug', $slug);
    }

    public function getPublished() {
        return $this->where('is_published', 1);
    }
}
