<?php
class CaseModel extends Model {
    protected $table = 'cases';

    public function getAllWithDetails() {
        return $this->query("SELECT c.*, u.full_name as assigned_name, u2.full_name as created_name 
            FROM {$this->table} c 
            LEFT JOIN users u ON c.assigned_to = u.id 
            LEFT JOIN users u2 ON c.created_by = u2.id 
            ORDER BY c.created_at DESC")->fetchAll();
    }

    public function getByStatus($status) {
        return $this->query("SELECT c.*, u.full_name as assigned_name 
            FROM {$this->table} c 
            LEFT JOIN users u ON c.assigned_to = u.id 
            WHERE c.status = ? 
            ORDER BY c.created_at DESC", [$status])->fetchAll();
    }

    public function createCase($data) {
        if (!empty($data['notes'])) {
            $data['notes_encrypted'] = Security::encrypt($data['notes']);
            unset($data['notes']);
        }
        return $this->insert($data);
    }

    public function updateCase($id, $data) {
        if (isset($data['notes'])) {
            $data['notes_encrypted'] = Security::encrypt($data['notes']);
            unset($data['notes']);
        }
        return $this->update($id, $data);
    }

    public function getDecryptedNotes($id) {
        $case = $this->find($id);
        if ($case && !empty($case['notes_encrypted'])) {
            return Security::decrypt($case['notes_encrypted']);
        }
        return '';
    }
}
