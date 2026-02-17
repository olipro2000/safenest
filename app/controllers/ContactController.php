<?php
/**
 * Contact Controller
 */
class ContactController extends Controller {
    
    public function index() {
        $this->view('contact/index', [
            'title' => 'Contact Us',
            'metaDescription' => 'Get in touch with Safe Nest Family',
            'csrf_token' => CSRF::generateToken()
        ]);
    }

    public function submit() {
        CSRF::verify();
        
        // Rate limiting for contact form
        if (!Security::checkRateLimit('contact_' . getClientIp(), 3, 3600)) {
            $this->setFlash('error', 'Too many requests. Please try again later.');
            $this->redirect(baseUrl('/contact'));
        }

        $rules = [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email',
            'subject' => 'required|min:3|max:200',
            'message' => 'required|min:10|max:2000'
        ];

        $errors = $this->validate($_POST, $rules);

        if (!empty($errors)) {
            storeOldInput();
            $this->setFlash('error', 'Please correct the errors below.');
            $this->setFlash('errors', $errors);
            $this->redirect(baseUrl('/contact'));
        }

        $data = [
            'name' => Security::sanitizeString($_POST['name']),
            'email' => Security::sanitizeEmail($_POST['email']),
            'subject' => Security::sanitizeString($_POST['subject']),
            'message' => Security::sanitizeString($_POST['message']),
            'ip_address' => getClientIp()
        ];

        $contactModel = $this->model('ContactSubmission');
        if ($contactModel->insert($data)) {
            Mail::sendContactNotification($data);
            $this->setFlash('success', 'Thank you for your message. We will get back to you soon.');
        } else {
            $this->setFlash('error', 'Something went wrong. Please try again.');
        }

        $this->redirect(baseUrl('/contact'));
    }
}
