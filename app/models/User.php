<?php
class User extends Model {
    protected $table = 'users';

    public function createUser($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->insert($data);
    }

    public function updatePassword($id, $newPassword) {
        return $this->update($id, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
    }

    public function getAllUsers() {
        return $this->query("SELECT id, username, email, full_name, role, is_active, last_login, created_at FROM {$this->table} ORDER BY created_at DESC")->fetchAll();
    }
}
