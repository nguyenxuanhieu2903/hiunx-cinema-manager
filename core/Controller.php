<?php

class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);

        $viewPath = __DIR__ . '/../views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            die("View not found: " . $view);
        }

        require $viewPath;
    }

    protected function redirect(string $url): void
    {
        header("Location: " . $url);
        exit;
    }
}