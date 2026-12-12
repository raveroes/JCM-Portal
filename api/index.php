<?php
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$relPath = trim($uriPath, '/');
$rootDir = realpath(__DIR__ . '/..');

if ($relPath === '') {
    $relPath = 'index.php';
} elseif (is_dir($rootDir . '/' . $relPath)) {
    $relPath .= '/index.php';
}

$target = realpath($rootDir . '/' . $relPath);

// Fallback jika membuka folder tanpa nama file dan tidak ada index.php, arahkan ke list.php
if ((!$target || !is_file($target)) && basename($relPath) === 'index.php') {
    $altTarget = realpath($rootDir . '/' . dirname($relPath) . '/list.php');
    if ($altTarget && is_file($altTarget)) {
        $target = $altTarget;
    }
}

// Pastikan target berada di dalam project dan merupakan file .php
if (!$target || strpos($target, $rootDir) !== 0 || pathinfo($target, PATHINFO_EXTENSION) !== 'php' || !is_file($target)) {
    http_response_code(404);
    echo "404 Not Found";
    exit;
}

// Set working directory ke folder file tujuan agar include 'db.php' berjalan normal
chdir(dirname($target));
$_SERVER['SCRIPT_FILENAME'] = $target;
$_SERVER['SCRIPT_NAME']     = '/' . ltrim(str_replace('\\', '/', substr($target, strlen($rootDir))), '/');

require $target;