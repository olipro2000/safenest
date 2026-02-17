<?php
class AdminController extends Controller {
    public function __construct() {
        Middleware::auth();
    }

    public function dashboard() {
        $caseModel = new CaseModel();
        $donationModel = new Donation();
        $impactModel = new ImpactMetric();
        
        $data = [
            'layout' => 'admin',
            'totalCases' => count($caseModel->all()),
            'openCases' => count($caseModel->getByStatus('open')),
            'totalDonations' => $donationModel->getTotalAmount(),
            'recentDonations' => $donationModel->getRecentDonations(5),
            'metrics' => $impactModel->getAllMetrics()
        ];
        
        $this->view('admin.dashboard', $data);
    }

    public function users() {
        Middleware::role(['super_admin', 'admin']);
        
        $userModel = new User();
        $users = $userModel->getAllUsers();
        
        $this->view('admin.users', ['layout' => 'admin', 'users' => $users]);
    }

    public function cases() {
        $caseModel = new CaseModel();
        $cases = $caseModel->getAllWithDetails();
        
        $this->view('admin.cases', ['layout' => 'admin', 'cases' => $cases]);
    }

    public function addCase() {
        Middleware::role(['super_admin', 'admin', 'counselor']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/cases');
            }

            $data = [
                'case_number' => 'CASE-' . time(),
                'client_name' => Security::sanitize($_POST['client_name'] ?? ''),
                'client_phone' => Security::sanitize($_POST['client_phone'] ?? ''),
                'client_email' => Security::sanitize($_POST['client_email'] ?? ''),
                'case_type' => Security::sanitize($_POST['case_type'] ?? ''),
                'status' => Security::sanitize($_POST['status'] ?? 'open'),
                'priority' => Security::sanitize($_POST['priority'] ?? 'medium'),
                'assigned_to' => $_POST['assigned_to'] ?? null,
                'notes' => $_POST['notes'] ?? '',
                'created_by' => Auth::id()
            ];

            $caseModel = new CaseModel();
            $caseModel->createCase($data);

            logActivity(Auth::id(), 'add_case', 'Added case: ' . $data['case_number']);
            setFlash('success', 'Case added successfully');
            redirect('/admin/cases');
        }
        
        $userModel = new User();
        $counselors = $userModel->query("SELECT id, full_name FROM users WHERE role IN ('super_admin', 'admin', 'counselor') AND is_active = 1")->fetchAll();
        
        $this->view('admin.case-form', ['layout' => 'admin', 'case' => null, 'counselors' => $counselors]);
    }

    public function editCase($id) {
        Middleware::role(['super_admin', 'admin', 'counselor']);
        
        $caseModel = new CaseModel();
        $case = $caseModel->find($id);
        
        if (!$case) {
            setFlash('error', 'Case not found');
            redirect('/admin/cases');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/cases');
            }

            $data = [
                'client_name' => Security::sanitize($_POST['client_name'] ?? ''),
                'client_phone' => Security::sanitize($_POST['client_phone'] ?? ''),
                'client_email' => Security::sanitize($_POST['client_email'] ?? ''),
                'case_type' => Security::sanitize($_POST['case_type'] ?? ''),
                'status' => Security::sanitize($_POST['status'] ?? 'open'),
                'priority' => Security::sanitize($_POST['priority'] ?? 'medium'),
                'assigned_to' => $_POST['assigned_to'] ?? null,
                'notes' => $_POST['notes'] ?? ''
            ];

            $caseModel->updateCase($id, $data);

            logActivity(Auth::id(), 'edit_case', 'Edited case: ' . $case['case_number']);
            setFlash('success', 'Case updated successfully');
            redirect('/admin/cases');
        }
        
        $case['notes'] = $caseModel->getDecryptedNotes($id);
        
        $userModel = new User();
        $counselors = $userModel->query("SELECT id, full_name FROM users WHERE role IN ('super_admin', 'admin', 'counselor') AND is_active = 1")->fetchAll();
        
        $this->view('admin.case-form', ['layout' => 'admin', 'case' => $case, 'counselors' => $counselors]);
    }

    public function deleteCase($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $caseModel = new CaseModel();
        $caseModel->delete($id);
        
        logActivity(Auth::id(), 'delete_case', 'Deleted case ID: ' . $id);
        setFlash('success', 'Case deleted');
        redirect('/admin/cases');
    }

    public function programs() {
        Middleware::role(['super_admin', 'admin']);
        
        $programModel = new Program();
        $programs = $programModel->all();
        
        $this->view('admin.programs', ['layout' => 'admin', 'programs' => $programs]);
    }

    public function addProgram() {
        Middleware::role(['super_admin', 'admin']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/programs');
            }

            $data = [
                'title' => Security::sanitize($_POST['title'] ?? ''),
                'slug' => strtolower(str_replace(' ', '-', Security::sanitize($_POST['slug'] ?? $_POST['title'] ?? ''))),
                'description' => Security::sanitize($_POST['description'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'program_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $filename);
                $data['image'] = $filename;
            }

            $programModel = new Program();
            $programModel->insert($data);

            logActivity(Auth::id(), 'add_program', 'Added program: ' . $data['title']);
            setFlash('success', 'Program added successfully');
            redirect('/admin/programs');
        }
        
        $this->view('admin.program-form', ['layout' => 'admin', 'program' => null]);
    }

    public function editProgram($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $programModel = new Program();
        $program = $programModel->find($id);
        
        if (!$program) {
            setFlash('error', 'Program not found');
            redirect('/admin/programs');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/programs');
            }

            $data = [
                'title' => Security::sanitize($_POST['title'] ?? ''),
                'slug' => strtolower(str_replace(' ', '-', Security::sanitize($_POST['slug'] ?? $_POST['title'] ?? ''))),
                'description' => Security::sanitize($_POST['description'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'program_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $filename);
                $data['image'] = $filename;
            }

            $programModel->update($id, $data);

            logActivity(Auth::id(), 'edit_program', 'Edited program: ' . $data['title']);
            setFlash('success', 'Program updated successfully');
            redirect('/admin/programs');
        }
        
        $this->view('admin.program-form', ['layout' => 'admin', 'program' => $program]);
    }

    public function deleteProgram($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $programModel = new Program();
        $programModel->delete($id);
        
        logActivity(Auth::id(), 'delete_program', 'Deleted program ID: ' . $id);
        setFlash('success', 'Program deleted');
        redirect('/admin/programs');
    }

    public function blog() {
        Middleware::role(['super_admin', 'admin']);
        
        $blogModel = new BlogPost();
        $posts = $blogModel->all();
        
        $this->view('admin.blog', ['layout' => 'admin', 'posts' => $posts]);
    }

    public function addBlogPost() {
        Middleware::role(['super_admin', 'admin']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/blog');
            }

            $data = [
                'title' => Security::sanitize($_POST['title'] ?? ''),
                'slug' => strtolower(str_replace(' ', '-', Security::sanitize($_POST['slug'] ?? $_POST['title'] ?? ''))),
                'content' => $_POST['content'] ?? '',
                'excerpt' => Security::sanitize($_POST['excerpt'] ?? ''),
                'author_id' => Auth::id(),
                'is_published' => isset($_POST['is_published']) ? 1 : 0,
                'published_at' => isset($_POST['is_published']) ? date('Y-m-d H:i:s') : null
            ];

            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'blog_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $filename);
                $data['image'] = $filename;
            }

            $blogModel = new BlogPost();
            $blogModel->insert($data);

            logActivity(Auth::id(), 'add_blog_post', 'Added blog post: ' . $data['title']);
            setFlash('success', 'Blog post added successfully');
            redirect('/admin/blog');
        }
        
        $this->view('admin.blog-form', ['layout' => 'admin', 'post' => null]);
    }

    public function editBlogPost($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $blogModel = new BlogPost();
        $post = $blogModel->find($id);
        
        if (!$post) {
            setFlash('error', 'Post not found');
            redirect('/admin/blog');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/blog');
            }

            $data = [
                'title' => Security::sanitize($_POST['title'] ?? ''),
                'slug' => strtolower(str_replace(' ', '-', Security::sanitize($_POST['slug'] ?? $_POST['title'] ?? ''))),
                'content' => $_POST['content'] ?? '',
                'excerpt' => Security::sanitize($_POST['excerpt'] ?? ''),
                'is_published' => isset($_POST['is_published']) ? 1 : 0
            ];

            if (isset($_POST['is_published']) && !$post['is_published']) {
                $data['published_at'] = date('Y-m-d H:i:s');
            }

            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'blog_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $filename);
                $data['image'] = $filename;
            }

            $blogModel->update($id, $data);

            logActivity(Auth::id(), 'edit_blog_post', 'Edited blog post: ' . $data['title']);
            setFlash('success', 'Blog post updated successfully');
            redirect('/admin/blog');
        }
        
        $this->view('admin.blog-form', ['layout' => 'admin', 'post' => $post]);
    }

    public function deleteBlogPost($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $blogModel = new BlogPost();
        $blogModel->delete($id);
        
        logActivity(Auth::id(), 'delete_blog_post', 'Deleted blog post ID: ' . $id);
        setFlash('success', 'Blog post deleted');
        redirect('/admin/blog');
    }

    public function donations() {
        $donationModel = new Donation();
        $donations = $donationModel->all();
        
        $this->view('admin.donations', ['layout' => 'admin', 'donations' => $donations]);
    }

    public function addDonation() {
        Middleware::role(['super_admin', 'admin']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/donations');
            }

            $data = [
                'donor_name' => Security::sanitize($_POST['donor_name'] ?? ''),
                'donor_email' => Security::sanitize($_POST['donor_email'] ?? ''),
                'donor_phone' => Security::sanitize($_POST['donor_phone'] ?? ''),
                'amount' => (float)($_POST['amount'] ?? 0),
                'currency' => Security::sanitize($_POST['currency'] ?? 'RWF'),
                'donation_type' => Security::sanitize($_POST['donation_type'] ?? 'one_time'),
                'payment_method' => Security::sanitize($_POST['payment_method'] ?? ''),
                'reference_number' => Security::sanitize($_POST['reference_number'] ?? ''),
                'notes' => Security::sanitize($_POST['notes'] ?? ''),
                'donated_at' => $_POST['donated_at'] ?? date('Y-m-d H:i:s')
            ];

            $donationModel = new Donation();
            $donationModel->insert($data);

            logActivity(Auth::id(), 'add_donation', 'Added donation: ' . $data['amount'] . ' ' . $data['currency']);
            setFlash('success', 'Donation added successfully');
            redirect('/admin/donations');
        }
        
        $this->view('admin.donation-form', ['layout' => 'admin', 'donation' => null]);
    }

    public function editDonation($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $donationModel = new Donation();
        $donation = $donationModel->find($id);
        
        if (!$donation) {
            setFlash('error', 'Donation not found');
            redirect('/admin/donations');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/donations');
            }

            $data = [
                'donor_name' => Security::sanitize($_POST['donor_name'] ?? ''),
                'donor_email' => Security::sanitize($_POST['donor_email'] ?? ''),
                'donor_phone' => Security::sanitize($_POST['donor_phone'] ?? ''),
                'amount' => (float)($_POST['amount'] ?? 0),
                'currency' => Security::sanitize($_POST['currency'] ?? 'RWF'),
                'donation_type' => Security::sanitize($_POST['donation_type'] ?? 'one_time'),
                'payment_method' => Security::sanitize($_POST['payment_method'] ?? ''),
                'reference_number' => Security::sanitize($_POST['reference_number'] ?? ''),
                'notes' => Security::sanitize($_POST['notes'] ?? ''),
                'donated_at' => $_POST['donated_at'] ?? date('Y-m-d H:i:s')
            ];

            $donationModel->update($id, $data);

            logActivity(Auth::id(), 'edit_donation', 'Edited donation ID: ' . $id);
            setFlash('success', 'Donation updated successfully');
            redirect('/admin/donations');
        }
        
        $this->view('admin.donation-form', ['layout' => 'admin', 'donation' => $donation]);
    }

    public function deleteDonation($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $donationModel = new Donation();
        $donationModel->delete($id);
        
        logActivity(Auth::id(), 'delete_donation', 'Deleted donation ID: ' . $id);
        setFlash('success', 'Donation deleted');
        redirect('/admin/donations');
    }

    public function impactMetrics() {
        Middleware::role(['super_admin', 'admin']);
        
        $impactModel = new ImpactMetric();
        $metrics = $impactModel->all();
        
        $this->view('admin.impact', ['layout' => 'admin', 'metrics' => $metrics]);
    }

    public function addImpactMetric() {
        Middleware::role(['super_admin', 'admin']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/impact');
            }

            $data = [
                'metric_name' => Security::sanitize($_POST['metric_name'] ?? ''),
                'metric_value' => (int)($_POST['metric_value'] ?? 0),
                'metric_type' => Security::sanitize($_POST['metric_type'] ?? ''),
                'description' => Security::sanitize($_POST['description'] ?? ''),
                'recorded_at' => $_POST['recorded_at'] ?? date('Y-m-d')
            ];

            $impactModel = new ImpactMetric();
            $impactModel->insert($data);

            logActivity(Auth::id(), 'add_impact_metric', 'Added impact metric: ' . $data['metric_name']);
            setFlash('success', 'Impact metric added successfully');
            redirect('/admin/impact');
        }
        
        $this->view('admin.impact-form', ['layout' => 'admin', 'metric' => null]);
    }

    public function editImpactMetric($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $impactModel = new ImpactMetric();
        $metric = $impactModel->find($id);
        
        if (!$metric) {
            setFlash('error', 'Metric not found');
            redirect('/admin/impact');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/impact');
            }

            $data = [
                'metric_name' => Security::sanitize($_POST['metric_name'] ?? ''),
                'metric_value' => (int)($_POST['metric_value'] ?? 0),
                'metric_type' => Security::sanitize($_POST['metric_type'] ?? ''),
                'description' => Security::sanitize($_POST['description'] ?? ''),
                'recorded_at' => $_POST['recorded_at'] ?? date('Y-m-d')
            ];

            $impactModel->update($id, $data);

            logActivity(Auth::id(), 'edit_impact_metric', 'Edited impact metric: ' . $data['metric_name']);
            setFlash('success', 'Impact metric updated successfully');
            redirect('/admin/impact');
        }
        
        $this->view('admin.impact-form', ['layout' => 'admin', 'metric' => $metric]);
    }

    public function deleteImpactMetric($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $impactModel = new ImpactMetric();
        $impactModel->delete($id);
        
        logActivity(Auth::id(), 'delete_impact_metric', 'Deleted impact metric ID: ' . $id);
        setFlash('success', 'Impact metric deleted');
        redirect('/admin/impact');
    }

    public function auditLogs() {
        Middleware::role(['super_admin']);
        
        $auditModel = new AuditLog();
        $logs = $auditModel->getRecent(100);
        
        $this->view('admin.audit-logs', ['layout' => 'admin', 'logs' => $logs]);
    }

    public function contactMessages() {
        Middleware::role(['super_admin', 'admin']);
        
        $contactModel = new ContactSubmission();
        $messages = $contactModel->all();
        
        $this->view('admin.contact-messages', ['layout' => 'admin', 'messages' => $messages]);
    }

    public function viewContactMessage($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $contactModel = new ContactSubmission();
        $message = $contactModel->find($id);
        
        if (!$message) {
            setFlash('error', 'Message not found');
            redirect('/admin/contact-messages');
        }

        $contactModel->markAsRead($id);
        
        $this->view('admin.contact-message-view', ['layout' => 'admin', 'message' => $message]);
    }

    public function deleteContactMessage($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $contactModel = new ContactSubmission();
        $contactModel->delete($id);
        
        logActivity(Auth::id(), 'delete_contact_message', 'Deleted contact message ID: ' . $id);
        setFlash('success', 'Message deleted');
        redirect('/admin/contact-messages');
    }

    public function partners() {
        Middleware::role(['super_admin', 'admin']);
        
        $partnerModel = new Partner();
        $partners = $partnerModel->all();
        
        $this->view('admin.partners', ['layout' => 'admin', 'partners' => $partners]);
    }

    public function addPartner() {
        Middleware::role(['super_admin', 'admin']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/partners');
            }

            $data = [
                'name' => Security::sanitize($_POST['name'] ?? ''),
                'website' => Security::sanitize($_POST['website'] ?? ''),
                'display_order' => (int)($_POST['display_order'] ?? 0),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
                $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
                $filename = 'partner_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['logo']['tmp_name'], __DIR__ . '/../../public/uploads/' . $filename);
                $data['logo'] = $filename;
            }

            $partnerModel = new Partner();
            $partnerModel->insert($data);

            logActivity(Auth::id(), 'add_partner', 'Added partner: ' . $data['name']);
            setFlash('success', 'Partner added successfully');
            redirect('/admin/partners');
        }
        
        $this->view('admin.partner-form', ['layout' => 'admin', 'partner' => null]);
    }

    public function editPartner($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $partnerModel = new Partner();
        $partner = $partnerModel->find($id);
        
        if (!$partner) {
            setFlash('error', 'Partner not found');
            redirect('/admin/partners');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/partners');
            }

            $data = [
                'name' => Security::sanitize($_POST['name'] ?? ''),
                'website' => Security::sanitize($_POST['website'] ?? ''),
                'display_order' => (int)($_POST['display_order'] ?? 0),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
                $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
                $filename = 'partner_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['logo']['tmp_name'], __DIR__ . '/../../public/uploads/' . $filename);
                $data['logo'] = $filename;
            }

            $partnerModel->update($id, $data);

            logActivity(Auth::id(), 'edit_partner', 'Edited partner: ' . $data['name']);
            setFlash('success', 'Partner updated successfully');
            redirect('/admin/partners');
        }
        
        $this->view('admin.partner-form', ['layout' => 'admin', 'partner' => $partner]);
    }

    public function deletePartner($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $partnerModel = new Partner();
        $partnerModel->delete($id);
        
        logActivity(Auth::id(), 'delete_partner', 'Deleted partner ID: ' . $id);
        setFlash('success', 'Partner deleted');
        redirect('/admin/partners');
    }

    public function pages() {
        Middleware::role(['super_admin', 'admin']);
        
        $pageModel = new Page();
        $pages = $pageModel->all();
        
        $this->view('admin.pages', ['layout' => 'admin', 'pages' => $pages]);
    }

    public function editPage($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $pageModel = new Page();
        $page = $pageModel->find($id);
        
        if (!$page) {
            setFlash('error', 'Page not found');
            redirect('/admin/pages');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/pages');
            }

            $data = [
                'title' => Security::sanitize($_POST['title'] ?? ''),
                'content' => $_POST['content'] ?? '',
                'is_published' => isset($_POST['is_published']) ? 1 : 0
            ];

            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'page_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $filename);
                $data['image'] = $filename;
            }

            $pageModel->update($id, $data);

            logActivity(Auth::id(), 'edit_page', 'Edited page: ' . $data['title']);
            setFlash('success', 'Page updated successfully');
            redirect('/admin/pages');
        }
        
        $this->view('admin.page-form', ['layout' => 'admin', 'page' => $page]);
    }

    public function heroSlides() {
        Middleware::role(['super_admin', 'admin']);
        
        $heroModel = new HeroSlide();
        $slides = $heroModel->all();
        
        $this->view('admin.hero-slides', ['layout' => 'admin', 'slides' => $slides]);
    }

    public function addHeroSlide() {
        Middleware::role(['super_admin', 'admin']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/hero-slides');
            }

            $data = [
                'title' => Security::sanitize($_POST['title'] ?? ''),
                'subtitle' => Security::sanitize($_POST['subtitle'] ?? ''),
                'link_text' => Security::sanitize($_POST['link_text'] ?? ''),
                'link_url' => Security::sanitize($_POST['link_url'] ?? ''),
                'display_order' => (int)($_POST['display_order'] ?? 0),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'hero_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $filename);
                $data['image'] = $filename;
            }

            $heroModel = new HeroSlide();
            $heroModel->insert($data);

            logActivity(Auth::id(), 'add_hero_slide', 'Added hero slide: ' . $data['title']);
            setFlash('success', 'Hero slide added successfully');
            redirect('/admin/hero-slides');
        }
        
        $this->view('admin.hero-slide-form', ['layout' => 'admin', 'slide' => null]);
    }

    public function editHeroSlide($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $heroModel = new HeroSlide();
        $slide = $heroModel->find($id);
        
        if (!$slide) {
            setFlash('error', 'Slide not found');
            redirect('/admin/hero-slides');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
                setFlash('error', 'Invalid request');
                redirect('/admin/hero-slides');
            }

            $data = [
                'title' => Security::sanitize($_POST['title'] ?? ''),
                'subtitle' => Security::sanitize($_POST['subtitle'] ?? ''),
                'link_text' => Security::sanitize($_POST['link_text'] ?? ''),
                'link_url' => Security::sanitize($_POST['link_url'] ?? ''),
                'display_order' => (int)($_POST['display_order'] ?? 0),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'hero_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $filename);
                $data['image'] = $filename;
            }

            $heroModel->update($id, $data);

            logActivity(Auth::id(), 'edit_hero_slide', 'Edited hero slide: ' . $data['title']);
            setFlash('success', 'Hero slide updated successfully');
            redirect('/admin/hero-slides');
        }
        
        $this->view('admin.hero-slide-form', ['layout' => 'admin', 'slide' => $slide]);
    }

    public function deleteHeroSlide($id) {
        Middleware::role(['super_admin', 'admin']);
        
        $heroModel = new HeroSlide();
        $heroModel->delete($id);
        
        logActivity(Auth::id(), 'delete_hero_slide', 'Deleted hero slide ID: ' . $id);
        setFlash('success', 'Hero slide deleted');
        redirect('/admin/hero-slides');
    }

    public function exportCases() {
        Middleware::auth();
        
        $caseModel = new CaseModel();
        $cases = $caseModel->getAllWithDetails();
        
        logActivity(Auth::id(), 'export_cases', 'Exported cases to CSV');
        CSVExporter::exportCases($cases);
    }

    public function exportDonations() {
        Middleware::auth();
        
        $donationModel = new Donation();
        $donations = $donationModel->all();
        
        logActivity(Auth::id(), 'export_donations', 'Exported donations to CSV');
        CSVExporter::exportDonations($donations);
    }

    public function exportImpact() {
        Middleware::role(['super_admin', 'admin']);
        
        $impactModel = new ImpactMetric();
        $metrics = $impactModel->all();
        
        logActivity(Auth::id(), 'export_impact', 'Exported impact metrics to CSV');
        CSVExporter::exportImpactMetrics($metrics);
    }
}
