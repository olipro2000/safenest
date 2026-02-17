<?php
class HomeController extends Controller {
    public function index() {
        $heroModel = new HeroSlide();
        $programModel = new Program();
        $blogModel = new BlogPost();
        $partnerModel = new Partner();
        
        $data = [
            'layout' => 'public',
            'heroSlides' => $heroModel->getActive(),
            'programs' => $programModel->getActive(),
            'recentPosts' => array_slice($blogModel->getPublished(), 0, 3),
            'partners' => $partnerModel->getActive()
        ];
        
        $this->view('home.index', $data);
    }

    public function about() {
        $pageModel = new Page();
        $aboutPage = $pageModel->getBySlug('about');
        
        $this->view('home.about', ['layout' => 'public', 'page' => $aboutPage]);
    }

    public function programs() {
        $programModel = new Program();
        $this->view('home.programs', ['layout' => 'public', 'programs' => $programModel->getActive()]);
    }

    public function impact() {
        $impactModel = new ImpactMetric();
        $this->view('home.impact', ['layout' => 'public', 'metrics' => $impactModel->getAllMetrics()]);
    }

    public function blog() {
        $blogModel = new BlogPost();
        $this->view('home.blog', ['layout' => 'public', 'posts' => $blogModel->getPublished()]);
    }

    public function blogPost($slug) {
        $blogModel = new BlogPost();
        $post = $blogModel->getBySlug($slug);
        
        if (!$post || !$post['is_published']) {
            http_response_code(404);
            echo "Post not found";
            return;
        }
        
        $this->view('home.blog-post', ['layout' => 'public', 'post' => $post]);
    }

    public function contact() {
        $this->view('home.contact', ['layout' => 'public']);
    }

    public function contactSubmit() {
        if (!CSRF::verify($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Invalid request');
            redirect('/contact');
        }

        $data = [
            'name' => Security::sanitize($_POST['name'] ?? ''),
            'email' => Security::sanitize($_POST['email'] ?? ''),
            'phone' => Security::sanitize($_POST['phone'] ?? ''),
            'subject' => Security::sanitize($_POST['subject'] ?? ''),
            'message' => Security::sanitize($_POST['message'] ?? ''),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
        ];

        if (empty($data['name']) || empty($data['email']) || empty($data['message'])) {
            setFlash('error', 'Please fill all required fields');
            redirect('/contact');
        }

        $contactModel = new ContactSubmission();
        $contactModel->insert($data);

        setFlash('success', 'Thank you for contacting us. We will get back to you soon.');
        redirect('/contact');
    }

    public function donate() {
        $this->view('home.donate', ['layout' => 'public']);
    }
}
