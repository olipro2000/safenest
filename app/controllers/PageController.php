<?php
/**
 * Page Controller
 * Handles generic static pages stored in database
 */
class PageController extends Controller {
    
    public function about() {
        $this->renderPage('about');
    }

    public function impact() {
        // We might want to fetch metrics too specifically for impact page
        $metricModel = $this->model('ImpactMetric');
        $metrics = $metricModel->getAll(); // Need to create ImpactMetric model
        
        $pageModel = $this->model('Page');
        $page = $pageModel->findBySlug('impact');

        if (!$page) {
            // Fallback if DB content missing
            $page = [
                'title' => 'Our Impact',
                'content' => 'Content coming soon.',
                'meta_description' => 'Impact of Safe Nest Family'
            ];
        }

        $this->view('pages/impact', [
            'page' => $page,
            'metrics' => $metrics,
            'title' => $page['title'],
            'metaDescription' => $page['meta_description']
        ]);
    }

    private function renderPage($slug) {
        $pageModel = $this->model('Page');
        $page = $pageModel->findBySlug($slug);

        if (!$page) {
            // If strictly DB driven, 404. For dev/demo, maybe a fallback?
            // Strict requirement: "All content must come from database."
            http_response_code(404);
            $this->view('errors/404', ['title' => 'Page Not Found']); 
            return;
        }

        $this->view('pages/show', [
            'page' => $page,
            'title' => $page['title'],
            'metaDescription' => $page['meta_description']
        ]);
    }
}
