<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/content.php';

$page_context = $page_context ?? [];
$page_type = $page_context['type'] ?? 'home';
$page_title = $page_context['title'] ?? $site_name;
$page_description = $page_context['description'] ?? trans('meta.description');
$canonical_path = $page_context['canonical_path'] ?? 'index.php';
$page_is_localized = $page_context['localized'] ?? true;
$page_robots = $page_context['robots'] ?? 'index, follow';
$locale = current_locale();
$content = site_content();

set_locale_cookie($locale);

if ($page_is_localized) {
    ensure_locale_route($canonical_path);
}

// Gera um número baseado no ano, mês e dia (ex: 20260918)
$css_version = date('Ymd'); 

$stylesheets = ["/assets/css/style.css?v=$css_version"];
if ($page_type === 'home' && $locale === 'pt') {
    $stylesheets[] = "/assets/css/style_pt.css?v=$css_version";
}
if ($page_type === 'team') {
    $stylesheets[] = "/assets/css/style_team.css?v=$css_version";
}
if ($page_type === 'privacy') {
    $stylesheets[] = "/assets/css/stylepp.css?v=$css_version";
}

$page_url = $page_is_localized ? localized_url($canonical_path, $locale) : asset_url($canonical_path);
$structured_data = [
    '@context' => 'https://schema.org',
    '@type' => 'LocalBusiness',
    'name' => 'Visualz Studio',
    'image' => asset_url('assets/img/headerlogo.png'),
    'email' => $content['contact']['email'],
    'telephone' => $content['telephone'],
    'description' => $page_description,
    'address' => array_merge(['@type' => 'PostalAddress'], $content['structured_address']),
    'url' => $page_url,
];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(trans('meta.locale')) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link rel="canonical" href="<?= htmlspecialchars($page_url) ?>">
    <meta name="description" content="<?= htmlspecialchars($page_description) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($content['keywords']) ?>">
    <meta name="robots" content="<?= htmlspecialchars($page_robots) ?>">
    <meta property="og:image" content="<?= htmlspecialchars(asset_url('assets/img/headerlogo.png')) ?>">
    <meta property="og:title" content="Visualz Studio">
    <meta property="og:description" content="<?= htmlspecialchars($page_description) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($page_url) ?>">
    <meta property="og:type" content="website">
    <script src="<?= htmlspecialchars(asset_url('assets/js/instagram_browser_redirect.js?v=3')) ?>"></script>
    <script type="application/ld+json"><?= json_encode($structured_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <link rel="icon" type="image/png" href="<?= htmlspecialchars(asset_url('assets/img/headerlogo.png')) ?>">
    <link href="https://fonts.googleapis.com/css2?family=Abel&family=Bebas+Neue&family=Rajdhani:wght@300&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<?php foreach ($stylesheets as $stylesheet): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($stylesheet) ?>">
<?php endforeach; ?>
    <link rel="stylesheet" href="<?= htmlspecialchars(asset_url('assets/effects/xmas/xmas.css?v=1')) ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.0.1/css/all.min.css">
</head>
<body>
