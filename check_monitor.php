<?php
// تشخيص متطلبات المراقبة — يعمل من سطر الأوامر فقط. احذفه بعد الانتهاء.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
error_reporting(E_ALL);
ini_set('display_errors', '1');

require __DIR__ . '/config/config.php';
require __DIR__ . '/autoload.php';

function line(string $label, bool $ok): void
{
    echo ($ok ? '[OK]      ' : '[MISSING] ') . $label . PHP_EOL;
}

$methods = [
    'App\\Core\\AdminGuard' => ['require', 'write', 'isAdmin', 'can'],
    'App\\Core\\Database'   => ['getInstance', 'getConnection'],
    'App\\Core\\AuditLog'   => ['record'],
    'App\\Core\\Security'   => ['generateCsrfToken'],
    'App\\Controllers\\Admin\\MonitorController'    => ['dashboard', 'audit', 'security'],
    'App\\Controllers\\Admin\\MonitorOpsController' => ['alerts', 'blocklist', 'integrity'],
];

foreach ($methods as $class => $list) {
    try {
        $exists = class_exists($class);
        line($class, $exists);
        if ($exists) {
            foreach ($list as $m) {
                line("    $class::$m", method_exists($class, $m));
            }
        }
    } catch (Throwable $e) {
        echo '[ERROR]   ' . $class . ': ' . $e->getMessage() . PHP_EOL;
    }
}

foreach (['admin/monitor/dashboard', 'admin/monitor/audit', 'admin/monitor/security', 'layouts/app'] as $view) {
    line("resources/views/$view.php", is_file(__DIR__ . "/resources/views/$view.php"));
}
