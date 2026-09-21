<?php

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// This file is meant to be copied or used with PHP's built-in server from each
// legacy project root. Use the current working directory as document root.
$projectFile = getcwd() . DIRECTORY_SEPARATOR . ltrim($path, '/');
if ($path !== '/' && is_file($projectFile)) {
    return false;
}

$publicFile = getcwd() . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . ltrim($path, '/');
if ($path !== '/' && is_file($publicFile)) {
    $extension = strtolower(pathinfo($publicFile, PATHINFO_EXTENSION));
    $mimes = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'json' => 'application/json',
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'map' => 'application/json',
    ];
    $mime = $mimes[$extension] ?? (function_exists('mime_content_type') ? mime_content_type($publicFile) : null);
    if ($mime) {
        header('Content-Type: ' . $mime);
    }
    readfile($publicFile);
    return true;
}

require getcwd() . DIRECTORY_SEPARATOR . 'index.php';
