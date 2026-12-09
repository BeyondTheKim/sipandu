<?php

declare(strict_types=1);

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$publicDir = __DIR__ . '/public';
$filePath = $publicDir . $uri;

// Jika file statis ada di folder public/, layani langsung
if ($uri !== '/' && is_file($filePath)) {
    return false;
}

// Selain itu, teruskan ke front controller public/index.php
require $publicDir . '/index.php';
