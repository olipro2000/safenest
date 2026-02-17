<?php
/**
 * User Management Controller
 * Handles CRUD for Users
 */
class UserManagementController extends Controller {
    
    public function __construct() {
        parent::__construct();
        // Only Admin/Super Admin can manage users
        Middleware::admin();
    }

    public function index() {
        $userModel = $this->model('User');
        // Simple pagination
        $users = $userModel->getAllUsers(1, 100); // 100 limit for now

        $this->view('admin/users/index', [
            'title' => 'User Management',
            'pageTitle' => 'Users',
            'users' => $users
        ], 'admin');
    }

    public function create() {
        $this->view('admin/users/create', [
            'title' => 'Add New User',
            'pageTitle' => 'Add User',
            'csrf_token' => CSRF::generateToken() // Pass manually if not using global helper in view
        ], 'admin');
    }

    public function store() {
        CSRF::verify();
        Middleware::admin(); // Reinforce

        $data = [
            'username' => Security::sanitizeString($_POST['username']),
            'email' => Security::sanitizeEmail($_POST['email']),
            'password' => $_POST['password'],
            'role' => $_POST['role'],
            'status' => 'active'
        ];

        // Validation
        $rules = [
            'username' => 'required|min:3|max:50',
            'email' => 'required|email',
            'password' => 'required|min:8',
            'role' => 'required'
        ];

        $errors = $this->validate($_POST, $rules);
        
        // Custom uniqueness check
        $userModel = $this->model('User');
        if ($userModel->findOne(['username' => $data['username']])) {
            $errors['username'] = 'Username already exists';
        }
        if ($userModel->findOne(['email' => $data['email']])) {
            $errors['email'] = 'Email already exists';
        }

        if (!empty($errors)) {
            storeOldInput();
            $this->setFlash('error', 'Validation failed');
            $this->setFlash('errors', $errors);
            $this->redirect(baseUrl('/admin/users/create'));
        }

        // Logic
        if ($userModel->createUser($data)) {
            $this->logAudit('create', 'users', $this->db->lastInsertId(), null, ['username' => $data['username']]);
            $this->setFlash('success', 'User created successfully');
            $this->redirect(baseUrl('/admin/users'));
        } else {
            $this->setFlash('error', 'Failed to create user');
            $this->redirect(baseUrl('/admin/users/create'));
        }
    }

    public function edit($id) {
        $userModel = $this->model('User');
        $user = $userModel->find($id);

        if (!$user) {
            $this->setFlash('error', 'User not found');
            $this->redirect(baseUrl('/admin/users'));
        }

        $this->view('admin/users/edit', [
            'title' => 'Edit User',
            'pageTitle' => 'Edit User',
            'user' => $user
        ], 'admin');
    }

    public function update() {
        CSRF::verify();
        Middleware::admin();

        $id = $_POST['id'];
        $data = [
            'username' => Security::sanitizeString($_POST['username']),
            'email' => Security::sanitizeEmail($_POST['email']),
            'role' => $_POST['role'],
            'status' => $_POST['status']
        ];

        // Password update only if provided
        if (!empty($_POST['password'])) {
            $data['password'] = $_POST['password']; // Model handles hashing if we logic it right, or we hash here. 
            // Better to hash here or in Model. Let's hash here to be safe if Model behaves differently.
            // Wait, Model::createUser likely hashes. Let's check Model::updateUser if it exists or generic update.
            // Generic update doesn't hash. So we MUST hash here.
            $data['password_hash'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            unset($data['password']);
        }

        $userModel = $this->model('User');
        // We need to handle specific logic. Generic update is simple.
        
        // Validation (simplified for update)
        if (empty($data['username']) || empty($data['email'])) {
             $this->setFlash('error', 'Username and Email are required');
             $this->redirect(baseUrl('/admin/users/edit/' . $id));
        }

        if ($userModel->update($id, $data)) {
            $this->logAudit('update', 'users', $id, null, $data);
            $this->setFlash('success', 'User updated successfully');
            $this->redirect(baseUrl('/admin/users'));
        } else {
            $this->setFlash('error', 'Failed to update user');
             $this->redirect(baseUrl('/admin/users/edit/' . $id));
        }
    }

    public function delete() {
        CSRF::verify();
        Middleware::role('super_admin'); // Only super admin can delete

        $id = $_POST['id'];
        if ($id == $_SESSION['user_id']) {
            $this->setFlash('error', 'Cannot delete yourself');
            $this->redirect(baseUrl('/admin/users'));
        }

        $userModel = $this->model('User');
        if ($userModel->delete($id)) {
            $this->logAudit('delete', 'users', $id, null, null);
            $this->setFlash('success', 'User deleted');
        } else {
            $this->setFlash('error', 'Failed to delete user');
        }
        $this->redirect(baseUrl('/admin/users'));
    }
    
    private function logAudit($action, $table, $id, $old, $new) {
        $audit = $this->model('AuditLog');
        $audit->insert([
            'user_id' => $_SESSION['user_id'] ?? null,
            'action' => $action,
            'table_name' => $table,
            'record_id' => $id,
            'old_values' => $old ? json_encode($old) : null,
            'new_values' => $new ? json_encode($new) : null,
            'ip_address' => getClientIp()
        ]);
    }
}
