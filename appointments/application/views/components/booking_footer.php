<?php
/**
 * Local variables.
 *
 * @var bool $display_login_button
 */
?>

<footer id="frame-footer" class="booking-footer">
    <div class="booking-footer__inner">
        <div class="booking-footer__brand">
            <div class="booking-footer__back-link">
                <span class="booking-footer__back-label">Go Back to</span>
                <a class="booking-footer__logo" href="https://visualz-studio.com">
                    <img src="<?= htmlspecialchars(image_url('assets/img/logoWhite.png')) ?>" alt="Visualz Studio" loading="lazy" decoding="async">
                </a>
            </div>
            <p class="booking-footer__copyright">
                &copy; <?= date('Y') ?> Visualz Studio.
                <a href="<?= site_url('privacy') ?>"><?= htmlspecialchars(lang('privacy_policy')) ?></a>
            </p>
        </div>

        <div class="booking-footer__actions">
            <div class="booking-footer__links">
                <div class="dropup booking-language">
                    <button id="select-language" class="btn btn-dark dropdown-toggle dropdown-toggle-split" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <span aria-hidden="true">🌐</span>
                        <?= htmlspecialchars(ucfirst(config('language'))) ?>
                    </button>
                    <ul id="language-list" class="dropdown-menu dropdown-menu-dark dropdown-menu-end"
                        aria-labelledby="select-language"></ul>
                </div>
            </div>
        </div>
    </div>
</footer>
