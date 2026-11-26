/* Password reset HTTP client. */
App.Http.PasswordReset = (function () {
    function complete(token, password, passwordConfirm) {
        const url = App.Utils.Url.siteUrl('recovery/complete');

        return $.post(url, {
            csrf_token: vars('csrf_token'),
            token,
            password,
            password_confirm: passwordConfirm,
        });
    }

    return { complete };
})();