<?php extend('layouts/account_layout'); ?>

<?php section('content'); ?>

<h2><?= lang('reset_password') ?></h2>

<?php if (vars('token_valid')): ?>
    <p>
        <small><?= lang('enter_new_password') ?></small>
    </p>

    <hr>

    <div class="alert d-none"></div>

    <form id="password-reset-form" class="mb-5">
        <input type="hidden" id="token" value="<?= e(vars('token')) ?>">

        <div class="mb-3 mt-5">
            <label for="password" class="form-label"><?= lang('new_password') ?></label>
            <input type="password" id="password" placeholder="<?= lang('enter_password_here') ?>" class="form-control" autocomplete="new-password">
            <small class="text-muted">
                <?= str_replace('$number', MIN_PASSWORD_LENGTH, lang('password_length_notice')) ?>
            </small>
        </div>

        <div class="mb-5">
            <label for="password-confirm" class="form-label"><?= lang('retype_password') ?></label>
            <input type="password" id="password-confirm" placeholder="<?= lang('enter_password_here') ?>" class="form-control" autocomplete="new-password">
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a href="<?= site_url('login') ?>" class="user-login"><?= lang('go_to_login') ?></a>
            <button type="submit" id="reset-password" class="btn btn-primary btn-large">
                <i class="fas fa-key me-2"></i>
                <?= lang('reset_password') ?>
            </button>
        </div>
    </form>
<?php else: ?>
    <div class="alert alert-danger mt-5">
        <?= e(vars('error_message')) ?>
    </div>

    <a href="<?= site_url('recovery') ?>" class="user-login"><?= lang('forgot_your_password') ?></a>
<?php endif; ?>

<?php end_section('content'); ?>

<?php section('scripts'); ?>

<script src="<?= asset_url('assets/js/http/password_reset_http_client.js') ?>"></script>
<script src="<?= asset_url('assets/js/pages/password_reset.js') ?>"></script>

<?php end_section('scripts'); ?>