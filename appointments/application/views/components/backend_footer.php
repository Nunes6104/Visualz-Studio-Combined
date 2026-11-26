<?php
/**
 * Local variables.
 *
 * @var string $user_display_name
 */
?>
<footer id="footer" class="backend-footer d-lg-flex justify-content-lg-start align-items-lg-center p-2 text-center text-lg-left mt-auto">


    <div class="backend-footer-language mb-3 me-lg-5 mb-lg-0">
        <div class="dropup backend-language">
            <button id="select-language" class="btn btn-dark dropdown-toggle dropdown-toggle-split" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
            <span aria-hidden="true">🌐</span>
                <?= ucfirst(config('language')) ?>
            </button>
            <ul id="language-list" class="dropdown-menu dropdown-menu-dark dropdown-menu-end"
                aria-labelledby="select-language"></ul>
        </div>
    </div>

    <div class="backend-footer-booking mb-3 me-lg-5 mb-lg-0">
        <a href="<?= site_url('appointments') ?>">
            <?= lang('go_to_booking_page') ?>
        </a>
    </div>

    <div class="backend-footer-user ms-lg-auto">
        <strong id="footer-user-display-name">
            <?= lang('hello') . ', ' . e($user_display_name) ?>!
        </strong>
    </div>
</footer>


