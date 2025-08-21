<?php

$reutes = require __DIR__ . '/../routes/web.php';

$requestUri = $_SERVER['REQUEST_URI'];

$route = $reutes[$requestUri] ?? null;
if ($route) {
    require __DIR__ . '/../' . $route;
} else {
    http_response_code(404);
    echo "404 Not Found";
}