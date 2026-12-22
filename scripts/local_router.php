<?php
// Local development router (mimics .htaccess clean URLs for php -S)
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$root = dirname(__DIR__);

// 1. Clean URL for /articles/<slug> and /kira
if (preg_match('#^/articles/([a-zA-Z0-9_-]+)/?$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    require $root . '/article.php';
    return true;
}
if (preg_match('#^/kira/?$#', $uri)) {
    require $root . '/tools/kira.php';
    return true;
}
if (preg_match('#^/tools/?$#', $uri)) {
    require $root . '/tools/index.php';
    return true;
}

// 2. Serve existing static files directly
$fullPath = $root . $uri;
if ($uri !== '/' && file_exists($fullPath) && !is_dir($fullPath)) {
    return false;
}

// 3. Root -> index.php
if ($uri === '/') {
    require $root . '/index.php';
    return true;
}

// 4. Clean URL -> <path>.php
$phpFile = $root . rtrim($uri, '/') . '.php';
if (file_exists($phpFile)) {
    require $phpFile;
    return true;
}

http_response_code(404);
require $root . '/404.php';
return true;
