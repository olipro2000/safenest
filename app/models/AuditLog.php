<?php
class AuditLog extends Model {
    protected $table = 'audit_logs';

    public function getRecent($limit = 100) {
        return $this->query("SELECT a.*, u.full_name as user_name FROM {$this->table} a LEFT JOIN users u ON a.user_id = u.id ORDER BY a.created_at DESC LIMIT ?", [$limit])->fetchAll();
    }

    public function getByUser($userId) {
        return $this->query("SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC", [$userId])->fetchAll();
    }
}
