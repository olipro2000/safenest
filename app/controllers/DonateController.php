<?php
/**
 * Donate Controller
 */
class DonateController extends Controller {
    
    public function index() {
        $this->view('donate/index', [
            'title' => 'Donate',
            'metaDescription' => 'Support Safe Nest Family with your donation',
            'csrf_token' => CSRF::generateToken()
        ]);
    }

    public function checkout() {
        CSRF::verify();
        
        $data = [
            'amount' => (float)$_POST['amount'],
            'currency' => $_POST['currency'] ?? 'RWF',
            'email' => Security::sanitizeEmail($_POST['email'] ?? ''),
        ];

        if ($data['amount'] <= 0) {
            $this->setFlash('error', 'Please enter a valid amount');
            $this->redirect(baseUrl('/donate'));
        }

        $stripe = new StripeService();
        $session = $stripe->createCheckoutSession($data);

        if (isset($session['url'])) {
            // Record pending donation
            $donationModel = $this->model('Donation');
            $donationModel->insert([
                'donor_name' => 'Pending Donor',
                'donor_email' => $data['email'],
                'amount' => $data['amount'],
                'currency' => $data['currency'],
                'payment_method' => 'stripe',
                'status' => 'pending',
                'transaction_reference' => $session['id']
            ]);

            $this->redirect($session['url']);
        } else {
            $this->setFlash('error', 'Payment initialization failed: ' . ($session['error'] ?? 'Unknown error'));
            $this->redirect(baseUrl('/donate'));
        }
    }

    public function success() {
        $sessionId = $_GET['session_id'] ?? null;
        if ($sessionId) {
            $donationModel = $this->model('Donation');
            $donation = $donationModel->findOne(['transaction_reference' => $sessionId]);
            
            if ($donation) {
                $donationModel->update($donation['id'], ['status' => 'completed']);
                $this->setFlash('success', 'Thank you for your generous donation!');
            }
        }
        $this->view('donate/success', ['title' => 'Donation Successful']);
    }

    public function cancel() {
        $this->setFlash('info', 'Donation was cancelled.');
        $this->redirect(baseUrl('/donate'));
    }
}
