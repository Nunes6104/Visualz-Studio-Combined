<?php defined('BASEPATH') or exit('No direct script access allowed');

/* ----------------------------------------------------------------------------
 * Easy!Appointments - Online Appointment Scheduler
 *
 * @package     EasyAppointments
 * @author      A.Tselegidis <alextselegidis@gmail.com>
 * @copyright   Copyright (c) Alex Tselegidis
 * @license     https://opensource.org/licenses/GPL-3.0 - GPLv3
 * @link        https://easyappointments.org
 * @since       v1.0.0
 * ---------------------------------------------------------------------------- */

/**
 * Recovery controller.
 *
 * Handles the recovery page functionality.
 *
 * @package Controllers
 */
class Recovery extends EA_Controller
{
    /**
     * User constructor.
     */
    public function __construct()
    {
        parent::__construct();

        $this->load->library('accounts');
        $this->load->library('email_messages');
    }

    /**
     * Display the password recovery page.
     */
    public function index(): void
    {
        $company_name = setting('company_name');

        html_vars([
            'page_title' => lang('forgot_your_password'),
            'dest_url' => session('dest_url', site_url('backend')),
            'company_name' => $company_name,
        ]);

        $this->load->view('pages/recovery');
    }

    /**
     * Send a password reset link to the user.
     */
    public function perform(): void
    {
        try {
            if ($this->input->method() !== 'post') {
                abort(405, 'Method not allowed');
            }

            $username = trim((string) request('username'));
            $email = trim((string) request('email'));

            if ($username !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                try {
                    $reset_data = $this->accounts->generate_reset_token($username, $email);
                    $company_color = setting('company_color');
                    $settings = [
                        'company_name' => setting('company_name'),
                        'company_link' => setting('company_link'),
                        'company_email' => setting('company_email'),
                        'company_color' =>
                            !empty($company_color) && $company_color != DEFAULT_COMPANY_COLOR ? $company_color : null,
                    ];

                    $reset_link = site_url('recovery/reset?token=' . rawurlencode($reset_data['token']));
                    $this->email_messages->send_password_reset_link($reset_link, $reset_data['email'], $settings);
                } catch (Throwable $e) {
                    log_message('error', 'Password reset request failed: ' . $e->getMessage());
                }
            }

            json_response([
                'success' => true,
            ]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }

    /**
     * Display the password reset form.
     */
    public function reset(): void
    {
        if ($this->input->method() !== 'get') {
            abort(405, 'Method not allowed');
        }

        $token = (string) $this->input->get('token');
        $token_valid = preg_match('/^[a-f0-9]{64}$/', $token) === 1 && $this->accounts->validate_reset_token($token);

        html_vars([
            'page_title' => lang('reset_password'),
            'token_valid' => (bool) $token_valid,
            'token' => $token,
            'error_message' => lang('invalid_or_expired_token'),
            'company_name' => setting('company_name'),
        ]);

        $this->load->view('pages/password_reset');
    }

    /**
     * Complete a password reset with a valid token.
     */
    public function complete(): void
    {
        try {
            if ($this->input->method() !== 'post') {
                abort(405, 'Method not allowed');
            }

            $token = (string) request('token');
            $password = (string) request('password');
            $password_confirm = (string) request('password_confirm');

            if (preg_match('/^[a-f0-9]{64}$/', $token) !== 1) {
                throw new InvalidArgumentException('Invalid password reset token.');
            }

            if ($password === '') {
                throw new InvalidArgumentException('No password provided.');
            }

            if (strlen($password) < MIN_PASSWORD_LENGTH) {
                throw new InvalidArgumentException(
                    str_replace('$number', MIN_PASSWORD_LENGTH, lang('password_length_notice')),
                );
            }

            if ($password !== $password_confirm) {
                throw new InvalidArgumentException(lang('passwords_mismatch'));
            }

            $this->accounts->reset_password_with_token($token, $password);

            json_response([
                'success' => true,
            ]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }
}
