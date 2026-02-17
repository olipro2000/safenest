<?php
class CSVExporter {
    public static function export($filename, $headers, $data) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        
        fputcsv($output, $headers);
        
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit;
    }

    public static function exportCases($cases) {
        $headers = ['Case Number', 'Client Name', 'Phone', 'Email', 'Type', 'Status', 'Priority', 'Assigned To', 'Created At'];
        
        $data = array_map(function($case) {
            return [
                $case['case_number'],
                $case['client_name'],
                $case['client_phone'],
                $case['client_email'],
                $case['case_type'],
                $case['status'],
                $case['priority'],
                $case['assigned_name'] ?? 'Unassigned',
                $case['created_at']
            ];
        }, $cases);
        
        self::export('cases_' . date('Y-m-d') . '.csv', $headers, $data);
    }

    public static function exportDonations($donations) {
        $headers = ['Donor Name', 'Email', 'Phone', 'Amount', 'Currency', 'Type', 'Payment Method', 'Reference', 'Date'];
        
        $data = array_map(function($donation) {
            return [
                $donation['donor_name'],
                $donation['donor_email'],
                $donation['donor_phone'],
                $donation['amount'],
                $donation['currency'],
                $donation['donation_type'],
                $donation['payment_method'],
                $donation['reference_number'],
                $donation['donated_at']
            ];
        }, $donations);
        
        self::export('donations_' . date('Y-m-d') . '.csv', $headers, $data);
    }

    public static function exportImpactMetrics($metrics) {
        $headers = ['Metric Name', 'Type', 'Value', 'Description', 'Date'];
        
        $data = array_map(function($metric) {
            return [
                $metric['metric_name'],
                $metric['metric_type'],
                $metric['metric_value'],
                $metric['description'],
                $metric['recorded_at']
            ];
        }, $metrics);
        
        self::export('impact_metrics_' . date('Y-m-d') . '.csv', $headers, $data);
    }
}
