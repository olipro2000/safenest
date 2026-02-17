<?php
class Controller {
    protected function view($view, $data = []) {
        extract($data);
        
        $viewFile = __DIR__ . '/../app/views/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewFile)) {
            throw new Exception("View not found: {$view}");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Check if view has layout
        if (isset($layout) && $layout) {
            $layoutFile = __DIR__ . '/../app/views/layouts/' . $layout . '.php';
            if (file_exists($layoutFile)) {
                require $layoutFile;
            } else {
                echo $content;
            }
        } else {
            echo $content;
        }
    }

    protected function redirect($path) {
        $basePath = str_replace('/public', '', dirname($_SERVER['SCRIPT_NAME']));
        $basePath = ($basePath === '/' || $basePath === '\\') ? '' : $basePath;
        header("Location: {$basePath}{$path}");
        exit;
    }

    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
