<?php
class Partner extends Model {
    protected $table = 'partners';

    public function getActive() {
        return $this->query("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();
    }
}
