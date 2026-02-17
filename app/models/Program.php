<?php
class Program extends Model {
    protected $table = 'programs';

    public function getActive() {
        return $this->where('is_active', 1);
    }

    public function getBySlug($slug) {
        return $this->first('slug', $slug);
    }
}
