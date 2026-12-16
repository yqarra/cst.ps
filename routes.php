<?php
declare(strict_types=1);

// إظهار الأخطاء لأي مشكلة
ini_set('display_errors', '1');
error_reporting(E_ALL);

$router = new \Core\Http\Router();

// Auth Routes
$router->get("/login",  [\App\Controllers\AuthController::class, "showLogin"]);
$router->post("/login", [\App\Controllers\AuthController::class, "login"]);
$router->get("/logout", [\App\Controllers\AuthController::class, "logout"]);
$router->get("/",       [\App\Controllers\AuthController::class, "showLogin"]);

// Dashboard (مؤقت للاختبار)
$router->get("/dashboard", function() {
    if (!\App\Core\Auth::check()) { 
        header('Location: ' . APP_URL . '?route=/login'); 
        exit; 
    }
    echo "<h1 style='font-family:sans-serif; padding:50px; text-align:center;'>مرحباً بك، " . htmlspecialchars(\App\Core\Auth::user()['full_name']) . "!</h1>";
    echo "<p style='text-align:center;'><a href='" . APP_URL . "?route=/logout'>تسجيل الخروج</a></p>";
});

$route  = $_GET["route"] ?? "/";
$method = $_SERVER["REQUEST_METHOD"];

try {
    $router->dispatch($method, $route);
} catch (\Core\Http\RouteNotFoundException $e) {
    http_response_code(404);
    echo "<h1>404 - المسار غير موجود: " . htmlspecialchars($route) . "</h1>";
} catch (\Throwable $e) {
    http_response_code(500);
    echo "<div style='padding:20px; background:#fee2e2; color:#991b1b; font-family:sans-serif;'>";
    echo "<h2>خطأ في النظام</h2>";
    echo "<p><strong>السبب:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>الملف:</strong> " . $e->getFile() . " السطر: " . $e->getLine() . "</p>";
    echo "</div>";
}