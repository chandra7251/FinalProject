<?php

require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/../config/Config.php";
require_once __DIR__ . "/../config/Routes.php";

$method = $_SERVER["REQUEST_METHOD"];
$uri = strtok($_SERVER["REQUEST_URI"], "?");

// SESUAIKAN DENGAN NAMA FOLDER ASLI (Final_project)
$base = "/Final_project/public";

// NORMALISASI PATH
$path = str_replace($base, "", $uri);
$path = rtrim($path, "/");
if ($path === "") $path = "/";

$key = "$method $path";

if (isset($routes[$key])) {
    [$class, $func] = $routes[$key];
    $controller = new $class();
    $controller->$func();
} else {
    http_response_code(404);
    echo "404 Not Found: $key";
}
