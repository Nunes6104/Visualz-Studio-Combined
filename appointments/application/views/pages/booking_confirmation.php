<?php extend('layouts/message_layout'); ?>

<?php section('content'); ?>
<div class="booking-success__content">
    <div class="booking-success__brand">
        <img src="<?= htmlspecialchars(image_url('assets/img/logoWhite.png')) ?>" alt="Visualz Studio" loading="eager">
    </div>

    <div class="booking-success__status" aria-hidden="true">
        <span class="booking-success__check"><i class="fas fa-check"></i></span>
    </div>

    <h1 class="booking-success__title"><?= lang('appointment_registered') ?></h1>

    <div class="booking-success__actions">
        <a href="https://visualz-studio.com" class="btn booking-success__btn booking-success__btn--primary">
            <?= lang('go_to_web') ?>
        </a>
        
        <a href="<?= site_url() ?>" class="btn booking-success__btn booking-success__btn--secondary">
            <i class="fas fa-calendar-alt me-2"></i>
            <?= lang('go_to_booking_page') ?>
        </a>
        
        <a href="<?= vars('add_to_google_url') ?>" id="add-to-google-calendar" class="btn booking-success__btn booking-success__btn--secondary" target="_blank" rel="noopener">
            <i class="fas fa-plus me-2"></i>
            <?= lang('add_to_google_calendar') ?>
        </a>
    </div>

    <p class="booking-success__notice">
        <?= lang('appointment_details_was_sent_to_you') ?>
    </p>
    <p class="booking-success__warning">
        <?= lang('check_spam_folder') ?>
    </p>
</div>

<?php end_section('content'); ?>

<?php section('scripts'); ?>

<?php component('google_analytics_script', ['google_analytics_code' => vars('google_analytics_code')]); ?>
<?php component('matomo_analytics_script', [
    'matomo_analytics_url' => vars('matomo_analytics_url'),
    'matomo_analytics_site_id' => vars('matomo_analytics_site_id'),
]); ?>

<?php end_section('scripts'); ?>
