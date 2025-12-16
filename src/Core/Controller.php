<?php

namespace App\Core;

class Controller {
    protected function view($view, $data = []) {
        extract($data);
        $viewFile = "../src/Views/" . $view . ".php";
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            echo "View file not found: $viewFile";
        }
    }

    protected function redirect($url) {
        if (defined('BASE_URL') && strpos($url, '/') === 0 && strpos($url, BASE_URL) !== 0) {
            $url = BASE_URL . $url;
        }
        header("Location: $url");
        exit;
    }

    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}
