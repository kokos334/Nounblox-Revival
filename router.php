<?php
// Router for PHP built-in server: emulates the site's .htaccess rewrites
$uri = urldecode(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));
$docroot = __DIR__;
$file = $docroot . $uri;

if ($uri !== '/' && (is_file($file))) {
    return false; // serve static file as-is
}

if (is_dir($file)) {
    if (is_file($file . '/index.php')) { require $file . '/index.php'; return; }
    if (is_file($file . '/index.html')) { require $file . '/index.html'; return; }
}

// strip .aspx / .ashx / .html then try .php
$base = preg_replace('/\.(aspx|ashx|html)$/i', '', $uri);
$phpfile = $docroot . $base . '.php';
if (is_file($phpfile)) {
    // pages use includes relative to their own folder (like Apache did)
    $olddir = getcwd();
    chdir(dirname($phpfile));
    require $phpfile;
    chdir($olddir);
    return;
}

// unknown -> error page
http_response_code(404);
require $docroot . '/error.php';
