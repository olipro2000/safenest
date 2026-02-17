<?php
/**
 * Impact Metrics Controller
 */
class ImpactMetricsController extends Controller {
    
    public function __construct() {
        parent::__construct();
        Middleware::admin();
    }

    public function index() {
        $metricModel = $this->model('ImpactMetric');
        $metrics = $metricModel->findAll();

        $this->view('admin/metrics/index', [
            'title' => 'Impact Metrics',
            'pageTitle' => 'Manage Impact Metrics',
            'metrics' => $metrics
        ], 'admin');
    }

    public function update() {
        CSRF::verify();
        
        $id = $_POST['id'];
        $value = Security::sanitizeString($_POST['value']);
        
        $metricModel = $this->model('ImpactMetric');
        // Simple update logic
        if ($metricModel->update($id, ['metric_value' => $value])) {
            $this->setFlash('success', 'Metric updated');
        } else {
            $this->setFlash('error', 'Failed to update metric');
        }
        $this->redirect(baseUrl('/admin/metrics'));
    }
}
