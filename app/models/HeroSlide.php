<?php
class HeroSlide extends Model {
    protected $table = 'hero_slides';

    public function getActive() {
        return $this->query("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();
    }
}
