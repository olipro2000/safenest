<?php
/**
 * Audit Log Controller
 */
class AuditLogController extends Controller {
    
    public function __construct() {
        parent::__construct();
        Middleware::admin();
    }

    public function index() {
        $auditModel = $this->model('AuditLog');
        $logs = $auditModel->getRecent(50); // Get last 50

        $this->view('admin/audit-logs/index', [
            'title' => 'Audit Logs',
            'pageTitle' => 'System Audit Logs',
            'logs' => $logs
        ], 'admin');
    }
}
