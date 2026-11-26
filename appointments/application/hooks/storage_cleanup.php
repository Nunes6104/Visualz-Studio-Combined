<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Remove storage files older than the configured retention period.
 */
function storage_cleanup(): void
{
    try {
        if (random_int(1, 100) > 1) {
            return;
        }

        $storage_path = APPPATH . '../storage';
        $cutoff_time = time() - (STORAGE_RETENTION_DAYS * 86400);
        $patterns = [
            $storage_path . '/sessions/ea_session*',
            $storage_path . '/logs/log-*.php',
            $storage_path . '/cache/*',
        ];
        $protected_files = ['.htaccess', 'index.html', '.gitkeep'];

        foreach ($patterns as $pattern) {
            foreach (glob($pattern) ?: [] as $file) {
                if (!is_file($file) || in_array(basename($file), $protected_files, true)) {
                    continue;
                }

                if (filemtime($file) < $cutoff_time) {
                    @unlink($file);
                }
            }
        }
    } catch (Throwable $e) {
        log_message('error', 'Storage cleanup failed: ' . $e->getMessage());
    }
}