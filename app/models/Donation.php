<?php
class Donation extends Model {
    protected $table = 'donations';

    public function getTotalAmount() {
        $stmt = $this->query("SELECT amount, currency FROM {$this->table}");
        $donations = $stmt->fetchAll();
        
        $total = 0;
        foreach ($donations as $donation) {
            $amount = $donation['amount'];
            $currency = $donation['currency'];
            
            // Convert to RWF
            if ($currency === 'USD') {
                $amount *= 1300; // 1 USD = 1300 RWF
            } elseif ($currency === 'EUR') {
                $amount *= 1400; // 1 EUR = 1400 RWF
            }
            
            $total += $amount;
        }
        
        return $total;
    }

    public function getRecentDonations($limit = 10) {
        return $this->query("SELECT * FROM {$this->table} ORDER BY donated_at DESC LIMIT ?", [$limit])->fetchAll();
    }

    public function getDonationsByDateRange($startDate, $endDate) {
        return $this->query("SELECT * FROM {$this->table} WHERE donated_at BETWEEN ? AND ? ORDER BY donated_at DESC", [$startDate, $endDate])->fetchAll();
    }
}
