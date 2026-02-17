<?php
/**
 * Program Management Controller
 */
class ProgramManagementController extends Controller {
    
    public function __construct() {
        parent::__construct();
        Middleware::admin();
    }

    public function index() {
        $programModel = $this->model('Program');
        $programs = $programModel->findAll([], 'display_order ASC');

        $this->view('admin/programs/index', [
            'title' => 'Programs',
            'pageTitle' => 'Manage Programs',
            'programs' => $programs
        ], 'admin');
    }

    public function create() {
        $this->view('admin/programs/create', [
            'title' => 'Add Program',
            'pageTitle' => 'Add Program'
        ], 'admin');
    }

    public function store() {
        CSRF::verify();
        
        $data = [
            'title' => Security::sanitizeString($_POST['title']),
            'slug' => Security::sanitizeString($_POST['slug']),
            'description' => Security::sanitizeString($_POST['description']),
            'full_description' => $_POST['full_description'], // Allow HTML for full description (handled byWYSIWYG usually, but we'll trust admin or use a purifier if rigorous)
            'status' => $_POST['status'],
            'display_order' => (int)$_POST['display_order']
        ];

        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload = Security::validateFileUpload($_FILES['image'], ['image/jpeg', 'image/png', 'image/webp']);
            if ($upload['valid']) {
                $filename = 'program_' . time() . '_' . strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $target = ROOT_PATH . '/public/uploads/programs/' . $filename;
                
                if (!is_dir(dirname($target))) mkdir(dirname($target), 0755, true);
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $data['image'] = $filename;
                }
            } else {
                $this->setFlash('error', $upload['error']);
                $this->redirect(baseUrl('/admin/programs/create'));
            }
        }

        $programModel = $this->model('Program');
        if ($programModel->insert($data)) {
            $this->setFlash('success', 'Program created successfully');
            $this->redirect(baseUrl('/admin/programs'));
        } else {
            $this->setFlash('error', 'Failed to create program');
            $this->redirect(baseUrl('/admin/programs/create'));
        }
    }

    public function edit($id) {
        $programModel = $this->model('Program');
        $program = $programModel->find($id);

        if (!$program) {
            $this->setFlash('error', 'Program not found');
            $this->redirect(baseUrl('/admin/programs'));
        }

        $this->view('admin/programs/edit', [
            'title' => 'Edit Program',
            'pageTitle' => 'Edit Program',
            'program' => $program
        ], 'admin');
    }

    public function update() {
        CSRF::verify();
        
        $id = $_POST['id'];
        $data = [
            'title' => Security::sanitizeString($_POST['title']),
            'slug' => Security::sanitizeString($_POST['slug']),
            'description' => Security::sanitizeString($_POST['description']),
            'full_description' => $_POST['full_description'],
            'status' => $_POST['status'],
            'display_order' => (int)$_POST['display_order']
        ];

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload = Security::validateFileUpload($_FILES['image'], ['image/jpeg', 'image/png', 'image/webp']);
            if ($upload['valid']) {
                $filename = 'program_' . time() . '_' . strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $target = ROOT_PATH . '/public/uploads/programs/' . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $data['image'] = $filename;
                }
            }
        }

        $programModel = $this->model('Program');
        if ($programModel->update($id, $data)) {
            $this->setFlash('success', 'Program updated');
        } else {
            $this->setFlash('error', 'Failed to update program');
        }
        $this->redirect(baseUrl('/admin/programs'));
    }

    public function delete() {
        CSRF::verify();
        $id = $_POST['id'];
        $programModel = $this->model('Program');
        $programModel->delete($id);
        $this->setFlash('success', 'Program deleted');
        $this->redirect(baseUrl('/admin/programs'));
    }
}
