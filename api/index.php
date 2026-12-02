<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

chdir(__DIR__ . '/../pages');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$page = ltrim($uri, '/');

if ($page === '' || $page === 'index.php') {
    require 'home.php';
} elseif (preg_match('/^[a-zA-Z0-9_-]+\.php$/', $page) && file_exists($page)) {
    require $page;
} else {
    http_response_code(404);
    echo "404 Not Found";
}
?>