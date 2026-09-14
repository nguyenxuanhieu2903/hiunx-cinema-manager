<?php

session_start();

// Load Core
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Model.php';

// Load Routes
$routes = require_once __DIR__ . '/../routes/web.php';

// Lấy URL hiện tại
$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

// Chuẩn hóa URL (bỏ trailing slash, ngoại trừ root '/')
$requestUri = rtrim($requestUri, '/') ?: '/';

// Kiểm tra route
if (!isset($routes[$requestUri])) {
    http_response_code(404);
    echo "404 - Page Not Found: " . htmlspecialchars($requestUri);
    exit;
}

$route = $routes[$requestUri];
$httpMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Xác định Controller và Method theo HTTP Method hoặc cấu hình route
if (isset($route[$httpMethod])) {
    $target = $route[$httpMethod];
    $controllerName = $target['controller'];
    $method = $target['method'];
} elseif (isset($route['controller'])) {
    $controllerName = $route['controller'];
    $method = $route['method'];
} else {
    http_response_code(405);
    echo "405 - Method Not Allowed";
    exit;
}

// Đường dẫn Controller
$controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(500);
    die("Controller not found: " . htmlspecialchars($controllerName));
}

require_once $controllerFile;

if (!class_exists($controllerName)) {
    http_response_code(500);
    die("Controller class not found: " . htmlspecialchars($controllerName));
}

$controller = new $controllerName();

if (!method_exists($controller, $method)) {
    http_response_code(500);
    die("Method not found: " . htmlspecialchars($controllerName . '::' . $method));
}

// Thực thi Controller action
$controller->$method();