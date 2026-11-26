<?php defined('BASEPATH') or exit('No direct script access allowed');

require_once __DIR__ . '/../../../includes/remote_images.php';

/* ----------------------------------------------------------------------------
 * Easy!Appointments - Online Appointment Scheduler
 *
 * @package     EasyAppointments
 * @author      A.Tselegidis <alextselegidis@gmail.com>
 * @copyright   Copyright (c) Alex Tselegidis
 * @license     https://opensource.org/licenses/GPL-3.0 - GPLv3
 * @link        https://easyappointments.org
 * @since       v1.3.0
 * ---------------------------------------------------------------------------- */

/**
 * Assets URL helper function.
 *
 * This function will create an asset file URL that includes a cache busting parameter in order
 * to invalidate the browser cache in case of an update.
 *
 * @param string $uri Relative URI (just like the one used in the base_url helper).
 * @param string|null $protocol Valid URI protocol.
 *
 * @return string Returns the final asset URL.
 */
function asset_url(string $uri = '', ?string $protocol = null): string
{
    $debug = config('debug');

    $cache_busting_token = '?' . config('cache_busting_token');

    if (str_contains(basename($uri), '.js') && !str_contains(basename($uri), '.min.js') && !$debug) {
        $uri = str_replace('.js', '.min.js', $uri);
    }

    if (str_contains(basename($uri), '.css') && !str_contains(basename($uri), '.min.css') && !$debug) {
        $uri = str_replace('.css', '.min.css', $uri);
    }

    return base_url($uri . $cache_busting_token, $protocol);
}

/**
 * Image URL helper for images hosted at the Visualz public asset path (root assets/img/).
 *
 * When running locally, missing images are downloaded from the live website and served from localhost.
 *
 * @param string $uri Relative image URI (e.g. "assets/img/logoWhite.png").
 * @param string|null $protocol Unused, kept for backwards compatibility.
 *
 * @return string Returns the final image URL.
 */
function image_url(string $uri = '', ?string $protocol = null): string
{
    return visualz_image_url($uri);
}

/**
 * Makes sure the given Visualz public images exist locally (downloads missing ones when running locally).
 *
 * @param string ...$uris Relative image URIs (e.g. "assets/img/team/2.jpg").
 */
function ensure_local_images(string ...$uris): void
{
    foreach ($uris as $uri) {
        visualz_ensure_local_image($uri);
    }
}
