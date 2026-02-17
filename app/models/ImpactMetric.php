<?php
class ImpactMetric extends Model {
    protected $table = 'impact_metrics';

    public function getByType($type) {
        return $this->where('metric_type', $type);
    }

    public function getTotalByType($type) {
        $stmt = $this->query("SELECT SUM(metric_value) as total FROM {$this->table} WHERE metric_type = ?", [$type]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    public function getAllMetrics() {
        return $this->query("SELECT metric_type, SUM(metric_value) as total FROM {$this->table} GROUP BY metric_type")->fetchAll();
    }
}
