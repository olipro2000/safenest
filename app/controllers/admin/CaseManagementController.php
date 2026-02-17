<?php
/**
 * Case Management Controller
 * Handles sensitive case data with encryption
 */
class CaseManagementController extends Controller {
    
    public function __construct() {
        parent::__construct();
        // Counselors and Admins can access cases
        Middleware::role(['super_admin', 'admin', 'counselor']);
    }

    public function index() {
        $caseModel = $this->model('CaseModel');
        $cases = $caseModel->findAll([], 'updated_at DESC');

        $this->view('admin/cases/index', [
            'title' => 'Case Management',
            'pageTitle' => 'Cases',
            'cases' => $cases
        ], 'admin');
    }

    public function create() {
        $userModel = $this->model('User');
        $counselors = $userModel->findAll(['role' => 'counselor']); // Or admin/super_admin too

        $this->view('admin/cases/create', [
            'title' => 'New Case',
            'pageTitle' => 'Open New Case',
            'counselors' => $counselors
        ], 'admin');
    }

    public function store() {
        CSRF::verify();
        
        $data = [
            'case_number' => 'CASE-' . date('Y') . '-' . strtoupper(Security::generateRandomString(4)),
            'client_name' => Security::sanitizeString($_POST['client_name']),
            'client_contact' => Security::sanitizeString($_POST['client_contact']),
            'client_email' => Security::sanitizeString($_POST['client_email']),
            'case_type' => $_POST['case_type'],
            'priority' => $_POST['priority'],
            'status' => 'open',
            'assigned_to' => !empty($_POST['assigned_to']) ? $_POST['assigned_to'] : $_SESSION['user_id'],
            'description' => Security::sanitizeString($_POST['description'])
        ];

        $caseModel = $this->model('CaseModel');
        $caseId = $caseModel->insert($data);

        if ($caseId) {
            // Handle initial encrypted note if provided
            if (!empty($_POST['initial_note'])) {
                $this->addNoteInternal($caseId, $_POST['initial_note']);
            }

            $this->logAudit('create', 'cases', $caseId, null, ['case_number' => $data['case_number']]);
            $this->setFlash('success', 'Case opened successfully. Case # ' . $data['case_number']);
            $this->redirect(baseUrl('/admin/cases'));
        } else {
            $this->setFlash('error', 'Failed to open case');
            $this->redirect(baseUrl('/admin/cases/create'));
        }
    }

    private function logAudit($action, $table, $id, $old, $new) {
        $audit = $this->model('AuditLog');
        $audit->insert([
            'user_id' => $_SESSION['user_id'],
            'action' => $action,
            'table_name' => $table,
            'record_id' => $id,
            'old_values' => $old ? json_encode($old) : null,
            'new_values' => $new ? json_encode($new) : null,
            'ip_address' => getClientIp()
        ]);
    }

    public function view($id) {
        $caseModel = $this->model('CaseModel');
        $case = $caseModel->find($id);

        if (!$case) {
            $this->setFlash('error', 'Case not found');
            $this->redirect(baseUrl('/admin/cases'));
        }

        // Fetch user assigned
        $userModel = $this->model('User');
        $assignedUser = $case['assigned_to'] ? $userModel->find($case['assigned_to']) : null;

        // Fetch notes
        $noteModel = $this->model('CaseNote');
        // We need a way to filter by case_id. findAll supports it.
        $notes = $noteModel->findAll(['case_id' => $id], 'created_at DESC');

        // Decrypt notes
        $key = getenv('APP_KEY') ?: 'base64:default_insecure_development_key_change_me';
        foreach ($notes as &$note) {
            $note['content'] = Security::decrypt($note['note_encrypted'], $key);
            // Fetch author
            $author = $userModel->find($note['user_id']);
            $note['author_name'] = $author ? $author['username'] : 'Unknown';
        }

        $this->view('admin/cases/view', [
            'title' => 'Case ' . $case['case_number'],
            'pageTitle' => 'Case Details: ' . $case['case_number'],
            'case' => $case,
            'assignedUser' => $assignedUser,
            'notes' => $notes
        ], 'admin');
    }

    public function updateStatus() {
        CSRF::verify();
        $id = $_POST['case_id'];
        $status = $_POST['status'];
        
        $caseModel = $this->model('CaseModel');
        $caseModel->update($id, ['status' => $status]);
        
        $this->logAudit('update_status', 'cases', $id, null, ['status' => $status]);
        $this->setFlash('success', 'Status updated');
        $this->redirect(baseUrl('/admin/cases/view/' . $id));
    }

    public function addNote() {
        CSRF::verify();
        $id = $_POST['case_id'];
        $content = $_POST['note_content'];

        if (!empty($content)) {
            $this->addNoteInternal($id, $content);
            $this->setFlash('success', 'Note added');
        } else {
            $this->setFlash('error', 'Note cannot be empty');
        }
        $this->redirect(baseUrl('/admin/cases/view/' . $id));
    }

    private function addNoteInternal($caseId, $noteContent) {
        $key = getenv('APP_KEY') ?: 'base64:default_insecure_development_key_change_me';
        $encryptedNote = Security::encrypt($noteContent, $key);

        $noteModel = $this->model('CaseNote');
        $noteModel->insert([
            'case_id' => $caseId,
            'user_id' => $_SESSION['user_id'],
            'note_encrypted' => $encryptedNote,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}
