<?php
/**
 * Blog Controller
 */
class BlogController extends Controller {
    
    public function index() {
        $postModel = $this->model('BlogPost');
        $posts = $postModel->getAllPublished();

        $this->view('blog/index', [
            'posts' => $posts,
            'title' => 'Blog',
            'metaDescription' => 'Latest news and updates from Safe Nest Family'
        ]);
    }

    public function show($slug) {
        $postModel = $this->model('BlogPost');
        $post = $postModel->findBySlug($slug);

        if (!$post) {
            http_response_code(404);
            $this->view('errors/404', ['title' => 'Post Not Found']);
            return;
        }

        $this->view('blog/show', [
            'post' => $post,
            'title' => $post['title'],
            'metaDescription' => $post['excerpt'] ? $post['excerpt'] : substr(strip_tags($post['content']), 0, 160)
        ]);
    }
}
