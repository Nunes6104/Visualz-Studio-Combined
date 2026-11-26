<?php defined('BASEPATH') or exit('No direct script access allowed');

/* ----------------------------------------------------------------------------
 * Easy!Appointments - Online Appointment Scheduler
 *
 * @package     EasyAppointments
 * @author      A.Tselegidis <alextselegidis@gmail.com>
 * @copyright   Copyright (c) Alex Tselegidis
 * @license     https://opensource.org/licenses/GPL-3.0 - GPLv3
 * @link        https://easyappointments.org
 * @since       v1.3.2
 * ---------------------------------------------------------------------------- */

/**
 * Privacy controller.
 *
 * Handles the privacy related operations.
 *
 * @package Controllers
 */
class Privacy extends EA_Controller
{
    /**
     * Privacy constructor.
     */
    public function __construct()
    {
        parent::__construct();

        $this->load->driver('cache', ['adapter' => 'file']);
        $this->load->model('customers_model');
    }

    /**
     * Remove all customer data (including appointments) from the system.
     */
    public function delete_personal_information(): void
    {
        try {
            if ($this->input->method() !== 'post') {
                abort(405, 'Method not allowed');
            }

            $this->apply_privacy_rate_limit();

            $display_delete_personal_information = setting('display_delete_personal_information');

            if (!$display_delete_personal_information) {
                abort(403, 'Forbidden');
            }

            $customer_token = request('customer_token');

            if (empty($customer_token)) {
                throw new InvalidArgumentException('Invalid customer token value provided.');
            }

            if (!preg_match('/^[a-fA-F0-9]{32}$/', $customer_token)) {
                throw new InvalidArgumentException('Invalid customer token format.');
            }
            $customer_id = $this->cache->get('customer-token-' . $customer_token);

            if (empty($customer_id)) {
                throw new InvalidArgumentException(
                    'Customer ID does not exist, please reload the page ' . 'and try again.',
                );
            }

            $this->customers_model->delete($customer_id);

            json_response([
                'success' => true,
            ]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }
    /**
     * Apply rate limiting for privacy deletion requests.
     *
     * @throws RuntimeException If rate limit is exceeded.
     */
    private function apply_privacy_rate_limit(): void
    {
        try {
            $ip = $this->input->ip_address();
            $cache_key = 'privacy_delete_attempts_' . str_replace([':', '.'], '_', $ip);

            $attempts = $this->cache->get($cache_key);

            if ($attempts === false) {
                $this->cache->save($cache_key, 1, 900); // 15 minutes
                return;
            }

            $this->cache->save($cache_key, $attempts + 1, 900);

            if ($attempts >= 3) {
                log_message('error', 'Privacy deletion rate limit exceeded for IP: ' . $ip);
                throw new RuntimeException('Too many deletion attempts. Please try again later.');
            }
        } catch (RuntimeException $e) {
            throw $e;
        } catch (Throwable $e) {
            log_message('error', 'Cache error in privacy rate limiting: ' . $e->getMessage());
        }
    }
}
