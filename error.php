<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/content.php';

$supportedErrorCodes = [400, 401, 403, 404, 405, 408, 429, 500, 502, 503, 504];
$requestedStatus = $_GET['code'] ?? $_SERVER['REDIRECT_STATUS'] ?? 404;
$statusCode = is_numeric($requestedStatus) ? (int) $requestedStatus : 404;

if (!in_array($statusCode, $supportedErrorCodes, true)) {
    $statusCode = 404;
}

http_response_code($statusCode);

$errorTitles = [
    400 => trans('error.bad_request'),
    401 => trans('error.unauthorized'),
    403 => trans('error.forbidden'),
    404 => trans('error.not_found'),
    405 => trans('error.method_not_allowed'),
    408 => trans('error.timeout'),
    429 => trans('error.too_many_requests'),
    500 => trans('error.server'),
    502 => trans('error.gateway'),
    503 => trans('error.unavailable'),
    504 => trans('error.gateway_timeout'),
];

$errorTitle = $errorTitles[$statusCode];
$page_context = [
    'type' => 'error',
    'canonical_path' => 'error.php',
    'title' => $site_name . ' | ' . $statusCode . ' - ' . $errorTitle,
    'description' => trans('error.description'),
    'localized' => false,
    'robots' => 'noindex, nofollow',
];

include __DIR__ . '/includes/header.php';
?>
<div class="page-index error-page">
<?php include __DIR__ . '/includes/navbar.php'; ?>

<main class="error-main container text-center" aria-labelledby="error-title">
    <div>
        <p class="error-code" aria-hidden="true"><?= $statusCode ?></p>
        <h1 id="error-title" class="error-title"><?= htmlspecialchars($errorTitle) ?></h1>
        <p class="error-description"><?= htmlspecialchars(trans('error.description')) ?></p>
        <a class="btn btn-dark error-home-link" href="<?= htmlspecialchars(localized_path('index.php')) ?>">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            <?= htmlspecialchars(trans('error.home')) ?>
        </a>
    </div>
</main>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>