<?php
/**
 * Program Controller
 */
class ProgramController extends Controller {
    
    public function index() {
        $programModel = $this->model('Program');
        $programs = $programModel->getActivePrograms();

        $this->view('programs/index', [
            'programs' => $programs,
            'title' => 'Our Programs',
            'metaDescription' => 'Explore the programs offered by Safe Nest Family'
        ]);
    }

    public function show($id) {
        // The router passes $id, but our routes might be defined as slug or id?
        // Route: $router->get('/programs/{id}', 'ProgramController@show');
        // Let's assume it could be a slug or ID. 
        // Best practice for public URLs is slug.
        
        $programModel = $this->model('Program');
        
        if (is_numeric($id)) {
            $program = $programModel->find($id);
        } else {
            $program = $programModel->findBySlug($id);
        }

        if (!$program || $program['status'] !== 'active') {
            http_response_code(404);
            $this->view('errors/404', ['title' => 'Program Not Found']);
            return;
        }

        $this->view('programs/show', [
            'program' => $program,
            'title' => $program['title'],
            'metaDescription' => substr(strip_tags($program['description']), 0, 160)
        ]);
    }
}
