<?php
/**
 * Local variables.
 *
 * @var string $subject
 * @var string $message
 * @var string $reset_link
 * @var array $settings
 */
?>
<html lang="en">
<head>
    <title><?= e($subject) ?></title>
</head>
<body style="font: 15px arial, helvetica, tahoma;">
<div class="email-container" style="width: 650px; border: 1px solid #eee; margin: 30px auto;">
    <div style="background-color: <?= e($settings['company_color'] ?? '#414141ff') ?>; padding: 20px 15px;">
        <strong style="color: white; font-size: 20px;"><?= e($settings['company_name']) ?></strong>
    </div>
    <div style="padding: 20px 15px; min-height: 220px;">
        <h2><?= e($subject) ?></h2>
        <p><?= e($message) ?></p>
        <p>
            <a href="<?= e($reset_link) ?>" style="display: inline-block; padding: 12px 20px; color: #fff; background: #429a82; text-decoration: none;">
                <?= e(lang('reset_password')) ?>
            </a>
        </p>
    </div>
    <div style="padding: 10px; text-align: center; border-top: 1px solid #eee; background: #fafafa;">
        <a href="<?= e($settings['company_link']) ?>"><?= e($settings['company_name']) ?></a>
    </div>
</div>
</body>
</html>