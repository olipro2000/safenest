<?php
/**
 * Donation Management Controller
 */
class DonationManagementController extends Controller {
    
    public function __construct() {
        parent::__construct();
        Middleware::admin();
    }

    public function create() {
        $this->view('admin/donations/create', [
            'title' => 'Record Donation',
            'pageTitle' => 'Record Manual Donation'
        ], 'admin');
    }

    public function store() {
        CSRF::verify();
        
        $data = [
            'donor_name' => Security::sanitizeString($_POST['donor_name']),
            'donor_email' => Security::sanitizeString($_POST['donor_email']),
            'amount' => (float)$_POST['amount'],
            'currency' => $_POST['currency'],
            'payment_method' => $_POST['payment_method'],
            'status' => $_POST['status'],
            'transaction_reference' => Security::sanitizeString($_POST['reference']),
            'notes' => Security::sanitizeString($_POST['notes'])
        ];

        $donationModel = $this->model('Donation');
        if ($donationModel->insert($data)) {
             $this->setFlash('success', 'Donation recorded');
             $this->redirect(baseUrl('/admin/donations'));
        } else {
             $this->setFlash('error', 'Failed');
             $this->redirect(baseUrl('/admin/donations/create'));
        }
    }
}
