<?php

require_once __DIR__ . '/config.php';

$lang = ($_GET['lang'] ?? 'en') === 'pt' ? 'pt' : 'en';
set_locale_cookie($lang);

$referrer = $_SERVER['HTTP_REFERER'] ?? localized_url('index.php', $lang);
$path = parse_url($referrer, PHP_URL_PATH) ?: '/index.php';

if ($path === '/' || $path === '/pt' || $path === '/pt/') {
    $path = '/index.php';
}

if (str_starts_with($path, '/pt/')) {
    $path = substr($path, 3);
}

if ($path === '') {
    $path = '/index.php';
}

if ($path === '/privacy-policy.php') {
    header('Location: ' . $path);
    exit;
}

header('Location: ' . localized_path(ltrim($path, '/'), $lang));
exit;
