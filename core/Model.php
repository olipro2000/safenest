<?php
class Model {
    protected $db;
    protected $table;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function query($sql, $params = []) {
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query Error: " . $e->getMessage());
            throw $e;
        }
    }

    public function all() {
        $stmt = $this->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->query("SELECT * FROM {$this->table} WHERE id = ?", [$id]);
        return $stmt->fetch();
    }

    public function where($column, $value) {
        $stmt = $this->query("SELECT * FROM {$this->table} WHERE {$column} = ?", [$value]);
        return $stmt->fetchAll();
    }

    public function first($column, $value) {
        $stmt = $this->query("SELECT * FROM {$this->table} WHERE {$column} = ? LIMIT 1", [$value]);
        return $stmt->fetch();
    }

    public function insert($data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $this->query($sql, array_values($data));
        
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $set = implode(', ', array_map(fn($col) => "{$col} = ?", array_keys($data)));
        $sql = "UPDATE {$this->table} SET {$set} WHERE id = ?";
        
        $params = array_values($data);
        $params[] = $id;
        
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }

    public function delete($id) {
        $stmt = $this->query("DELETE FROM {$this->table} WHERE id = ?", [$id]);
        return $stmt->rowCount();
    }
}
