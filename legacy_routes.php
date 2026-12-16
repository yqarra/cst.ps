<?php
declare(strict_types=1);

$oldIndex = __DIR__ . "/../sys/public/index.php";
if (file_exists($oldIndex)) {
    require $oldIndex;
} else {
    http_response_code(404);
    echo "<h1>404</h1><p>النظام القديم غير موجود في: " . htmlspecialchars($oldIndex) . "</p>";
}
