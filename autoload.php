<?php
declare(strict_types=1);

// مكتبات Composer إن وُجدت (phpdotenv وغيرها)
if (is_file(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

// حزمة mPDF الجاهزة (بديل عن composer require mpdf/mpdf)
if (!class_exists(\Mpdf\Mpdf::class, false) && is_file(__DIR__ . '/third_party/autoload.php')) {
    require_once __DIR__ . '/third_party/autoload.php';
}

spl_autoload_register(function (string $class): void {
    $prefixes = ["App\\" => __DIR__ . "/app/", "Core\\" => __DIR__ . "/src/Core/", "Shared\\" => __DIR__ . "/src/Shared/", "Modules\\" => __DIR__ . "/src/Modules/"];
    foreach ($prefixes as $prefix => $baseDir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) continue;
        $relative = substr($class, $len);
        $file = $baseDir . str_replace("\\", "/", $relative) . ".php";
        if (file_exists($file)) { require $file; return; }
    }
});