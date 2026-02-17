<?php
/**
 * Export Controller
 * Handles data export to CSV/PDF
 */
class ExportController extends Controller {
    
    public function __construct() {
        parent::__construct();
        Middleware::admin();
    }

    public function donations() {
        $donationModel = $this->model('Donation');
        $donations = $donationModel->findAll();

        $filename = 'donations_export_' . date('Y-m-d_H-i') . '.csv';
        
        $header = ['ID', 'Date', 'Donor Name', 'Email', 'Amount', 'Currency', 'Method', 'Status', 'Reference'];
        $data = [];
        
        foreach ($donations as $d) {
            $data[] = [
                $d['id'],
                $d['created_at'],
                $d['donor_name'],
                $d['donor_email'],
                $d['amount'],
                $d['currency'],
                $d['payment_method'],
                $d['status'],
                $d['transaction_reference']
            ];
        }

        CSVExporter::download($data, $header, $filename);
    }

    public function cases() {
        // Only for appropriate roles
        Middleware::role(['super_admin', 'admin', 'counselor']);

        $caseModel = $this->model('CaseModel');
        $cases = $caseModel->findAll();

        $filename = 'cases_export_' . date('Y-m-d_H-i') . '.csv';
        
        $header = ['Case Number', 'Client', 'Type', 'Priority', 'Status', 'Opened Date', 'Closed Date'];
        $data = [];
        
        foreach ($cases as $c) {
            $data[] = [
                $c['case_number'],
                $c['client_name'],
                $c['case_type'],
                $c['priority'],
                $c['status'],
                $c['created_at'],
                $c['closed_at']
            ];
        }

        CSVExporter::download($data, $header, $filename);
    }
}
