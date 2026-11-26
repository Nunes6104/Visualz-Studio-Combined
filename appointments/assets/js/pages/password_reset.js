/* Password reset page. */
App.Pages.PasswordReset = (function () {
    const $form = $('#password-reset-form');
    const $alert = $('.alert');

    function onFormSubmit(event) {
        event.preventDefault();

        const password = $('#password').val();
        const passwordConfirm = $('#password-confirm').val();
        const token = $('#token').val();

        $alert.addClass('d-none');

        if (!password) {
            $alert.removeClass('d-none').addClass('alert-danger').text(lang('no_password_provided'));
            return;
        }

        if (password.length < 7 || password !== passwordConfirm) {
            $alert.removeClass('d-none').addClass('alert-danger').text(
                password.length < 7 ? lang('password_length_notice').replace('$number', 7) : lang('passwords_mismatch'),
            );
            return;
        }

        $('#reset-password').prop('disabled', true);

        App.Http.PasswordReset.complete(token, password, passwordConfirm)
            .done((response) => {
                if (response.success) {
                    $alert.removeClass('d-none').addClass('alert-success').text(lang('password_reset_success'));
                    $form.hide();
                    setTimeout(() => {
                        window.location.href = App.Utils.Url.siteUrl('login');
                    }, 1500);
                } else {
                    $alert.removeClass('d-none').addClass('alert-danger').text(lang('password_reset_failed'));
                }
            })
            .fail((jqXHR) => {
                const response = jqXHR.responseJSON;
                $alert.removeClass('d-none').addClass('alert-danger').text(
                    response && response.message ? response.message : lang('password_reset_failed'),
                );
            })
            .always(() => $('#reset-password').prop('disabled', false));
    }

    $form.on('submit', onFormSubmit);

    return {};
})();