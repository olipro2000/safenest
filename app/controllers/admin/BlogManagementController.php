<?php
/**
 * Blog Management Controller
 */
class BlogManagementController extends Controller {
    
    public function __construct() {
        parent::__construct();
        Middleware::admin(); // or counselor if they can write blogs? Let's check plan. "Admin Dashboard" usually implies Admin.
    }

    public function index() {
        $blogModel = $this->model('BlogPost');
        // Admin sees all posts, not just published
        $posts = $blogModel->findAll([], 'created_at DESC');

        $this->view('admin/blog/index', [
            'title' => 'Blog Posts',
            'pageTitle' => 'Manage Blog Posts',
            'posts' => $posts
        ], 'admin');
    }

    public function create() {
        $categoryModel = $this->model('BlogCategory'); // Need to ensure this model exists or use generic
        $categories = $categoryModel->findAll();

        $this->view('admin/blog/create', [
            'title' => 'New Post',
            'pageTitle' => 'Create Blog Post',
            'categories' => $categories
        ], 'admin');
    }

    public function store() {
        CSRF::verify();
        
        $data = [
            'title' => Security::sanitizeString($_POST['title']),
            'slug' => Security::sanitizeString($_POST['slug']),
            'excerpt' => Security::sanitizeString($_POST['excerpt']),
            'content' => $_POST['content'], // Allow HTML
            'category_id' => $_POST['category_id'] ?: null,
            'author_id' => $_SESSION['user_id'],
            'status' => $_POST['status'],
            'published_at' => $_POST['status'] === 'published' ? date('Y-m-d H:i:s') : null
        ];

        // Image upload logic similar to programs
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload = Security::validateFileUpload($_FILES['image'], ['image/jpeg', 'image/png', 'image/webp']);
            if ($upload['valid']) {
                $filename = 'blog_' . time() . '_' . strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $target = ROOT_PATH . '/public/uploads/blog/' . $filename;
                if (!is_dir(dirname($target))) mkdir(dirname($target), 0755, true);
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $data['featured_image'] = $filename;
                }
            }
        }

        $blogModel = $this->model('BlogPost');
        if ($blogModel->insert($data)) {
            $this->setFlash('success', 'Post created successfully');
            $this->redirect(baseUrl('/admin/blog'));
        } else {
            $this->setFlash('error', 'Failed to create post');
            $this->redirect(baseUrl('/admin/blog/create'));
        }
    }

    public function edit($id) {
        $blogModel = $this->model('BlogPost');
        $post = $blogModel->find($id);

        if (!$post) {
            $this->setFlash('error', 'Post not found');
            $this->redirect(baseUrl('/admin/blog'));
        }

        $categoryModel = $this->model('BlogCategory');
        $categories = $categoryModel->findAll();

        $this->view('admin/blog/edit', [
            'title' => 'Edit Post',
            'pageTitle' => 'Edit Post',
            'post' => $post,
            'categories' => $categories
        ], 'admin');
    }

    public function update() {
        CSRF::verify();
        
        $id = $_POST['id'];
        $data = [
            'title' => Security::sanitizeString($_POST['title']),
            'slug' => Security::sanitizeString($_POST['slug']),
            'excerpt' => Security::sanitizeString($_POST['excerpt']),
            'content' => $_POST['content'],
            'category_id' => $_POST['category_id'] ?: null,
            'status' => $_POST['status'],
        ];

        // If published_at was null and now status is published, set it
        // Or we can just let user edit it manually? For now, auto-set if not set.
        if ($data['status'] === 'published') {
            // Check current
            $blogModel = $this->model('BlogPost');
            $current = $blogModel->find($id);
            if (!$current['published_at']) {
                $data['published_at'] = date('Y-m-d H:i:s');
            }
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload = Security::validateFileUpload($_FILES['image'], ['image/jpeg', 'image/png', 'image/webp']);
            if ($upload['valid']) {
                $filename = 'blog_' . time() . '_' . strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $target = ROOT_PATH . '/public/uploads/blog/' . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $data['featured_image'] = $filename;
                }
            }
        }

        $blogModel = $this->model('BlogPost');
        if ($blogModel->update($id, $data)) {
            $this->setFlash('success', 'Post updated');
        } else {
            $this->setFlash('error', 'Failed to update post');
        }
        $this->redirect(baseUrl('/admin/blog'));
    }

    public function delete() {
        CSRF::verify();
        $id = $_POST['id'];
        $blogModel = $this->model('BlogPost');
        $blogModel->delete($id);
        $this->setFlash('success', 'Post deleted');
        $this->redirect(baseUrl('/admin/blog'));
    }
}
