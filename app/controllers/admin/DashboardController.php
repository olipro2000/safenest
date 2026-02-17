<?php
/**
 * Admin Dashboard Controller
 */
class DashboardController extends Controller {
    
    public function __construct() {
        parent::__construct();
        // Ensure user is logged in
        Middleware::auth();
    }

    public function index() {
        // Fetch stats for the dashboard
        $userModel = $this->model('User');
        $caseModel = $this->model('CaseModel'); // Ensure this model exists
        $donationModel = $this->model('Donation'); // Ensure this model exists
        $programModel = $this->model('Program');

        $stats = [
            'users_count' => $userModel->count(),
            'cases_active' => $caseModel->count(['status' => 'open']) + $caseModel->count(['status' => 'in_progress']),
            'donations_total' => $donationModel->getTotalAmount(),
            'programs_active' => $programModel->count(['status' => 'active'])
        ];

        // Fetch recent activities (audit logs)
        $auditModel = $this->model('AuditLog');
        $recentActivity = $auditModel->getRecent(5);

        $this->view('admin/dashboard/index', [
            'title' => 'Dashboard',
            'pageTitle' => 'Dashboard Overview',
            'stats' => $stats,
            'recentActivity' => $recentActivity
        ], 'admin');
    }
}
