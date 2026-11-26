<?php

/*
 * Shared image helpers for the main site and the appointments app.
 *
 * When running locally, images under assets/img/ that are missing from disk are
 * downloaded once from the live website and then served from localhost.
 * Function names are prefixed to avoid clashing with the appointments helpers.
 */

const VISUALZ_LIVE_URL = 'https://visualz-studio.com';
const VISUALZ_LOCAL_URL = 'http://localhost:8000';
const VISUALZ_IMAGE_DIR = 'assets/img/';
const VISUALZ_FAILED_RETRY_SECONDS = 3600;

function visualz_root_path(): string
{
	return dirname(__DIR__);
}

function visualz_is_local(): bool
{
	foreach ([$_SERVER['HTTP_HOST'] ?? '', $_SERVER['SERVER_NAME'] ?? '', $_SERVER['REMOTE_ADDR'] ?? ''] as $value) {
		if ($value === 'localhost' || str_starts_with($value, 'localhost:') || $value === '127.0.0.1' || str_starts_with($value, '127.0.0.1:') || $value === '::1') {
			return true;
		}
	}

	return false;
}

function visualz_public_base_url(): string
{
	return visualz_is_local() ? VISUALZ_LOCAL_URL : VISUALZ_LIVE_URL;
}

/**
 * Normalizes "assets/img/foo.jpg?v=2" to "assets/img/foo.jpg". Returns null for anything
 * outside assets/img/ or containing path traversal.
 */
function visualz_image_relative_path(string $path): ?string
{
	$path = ltrim(str_replace('\\', '/', (string) parse_url($path, PHP_URL_PATH)), '/');

	if (!str_starts_with($path, VISUALZ_IMAGE_DIR) || str_contains($path, '..') || !preg_match('/\.(png|jpe?g|gif|webp|svg|ico)$/i', $path)) {
		return null;
	}

	return $path;
}

function visualz_failed_downloads_file(): string
{
	return sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'visualz_failed_image_downloads.json';
}

function visualz_recently_failed(string $relativePath): bool
{
	$file = visualz_failed_downloads_file();
	if (!is_file($file)) {
		return false;
	}

	$failed = json_decode((string) @file_get_contents($file), true);

	return is_array($failed) && isset($failed[$relativePath]) && (time() - (int) $failed[$relativePath]) < VISUALZ_FAILED_RETRY_SECONDS;
}

function visualz_remember_failure(string $relativePath): void
{
	$file = visualz_failed_downloads_file();
	$failed = is_file($file) ? json_decode((string) @file_get_contents($file), true) : [];
	$failed = is_array($failed) ? $failed : [];
	$failed[$relativePath] = time();
	@file_put_contents($file, json_encode($failed), LOCK_EX);
}

function visualz_env(string $name): ?string
{
	$value = getenv($name);
	if ($value === false) {
		// The PHP built-in web server doesn't expose process env vars through the SAPI lookup.
		$value = getenv($name, true);
	}

	return is_string($value) && $value !== '' ? $value : null;
}

function visualz_image_source_url(): string
{
	return rtrim(visualz_env('VISUALZ_IMAGE_SOURCE_URL') ?? VISUALZ_LIVE_URL, '/');
}

function visualz_download(string $url): ?string
{
	$headers = ['Accept: image/*'];
	$token = visualz_env('VISUALZ_IMAGE_SYNC_TOKEN');
	if ($token !== null) {
		// Lets a Cloudflare WAF rule skip the bot challenge for local image syncing.
		$headers[] = 'X-Visualz-Image-Sync: ' . $token;
	}

	if (function_exists('curl_init')) {
		$curl = curl_init($url);
		curl_setopt_array($curl, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_CONNECTTIMEOUT => 5,
			CURLOPT_TIMEOUT => 15,
			CURLOPT_USERAGENT => 'Visualz-Local-Image-Sync',
			CURLOPT_HTTPHEADER => $headers,
		]);
		if (defined('CURLSSLOPT_NATIVE_CA') && !ini_get('curl.cainfo')) {
			curl_setopt($curl, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
		}
		$body = curl_exec($curl);
		$status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$contentType = (string) curl_getinfo($curl, CURLINFO_CONTENT_TYPE);

		return is_string($body) && $status === 200 && str_starts_with(strtolower($contentType), 'image/') ? $body : null;
	}

	$context = stream_context_create(['http' => ['timeout' => 15, 'user_agent' => 'Visualz-Local-Image-Sync', 'header' => implode("\r\n", $headers), 'ignore_errors' => true]]);
	$body = @file_get_contents($url, false, $context);
	$headers = implode("\n", $http_response_header ?? []);

	return is_string($body) && preg_match('#^HTTP/\S+ 200#', $headers) && preg_match('#content-type:\s*image/#i', $headers) ? $body : null;
}

/**
 * Makes sure an image under assets/img/ exists locally, downloading it from the live
 * website if needed. Only downloads when running locally. Returns true if the file exists.
 */
function visualz_ensure_local_image(string $path): bool
{
	static $checked = [];

	$relativePath = visualz_image_relative_path($path);
	if ($relativePath === null) {
		return false;
	}

	if (isset($checked[$relativePath])) {
		return $checked[$relativePath];
	}

	$localFile = visualz_root_path() . '/' . $relativePath;
	if (is_file($localFile)) {
		return $checked[$relativePath] = true;
	}

	if (!visualz_is_local() || visualz_recently_failed($relativePath)) {
		return $checked[$relativePath] = false;
	}

	$body = visualz_download(visualz_image_source_url() . '/' . implode('/', array_map('rawurlencode', explode('/', $relativePath))));
	if ($body === null || $body === '') {
		visualz_remember_failure($relativePath);
		return $checked[$relativePath] = false;
	}

	$directory = dirname($localFile);
	if (!is_dir($directory)) {
		@mkdir($directory, 0775, true);
	}

	$tempFile = $localFile . '.' . bin2hex(random_bytes(4)) . '.tmp';
	if (@file_put_contents($tempFile, $body) === false || !@rename($tempFile, $localFile)) {
		@unlink($tempFile);
		return $checked[$relativePath] = is_file($localFile);
	}

	return $checked[$relativePath] = true;
}

/**
 * Returns the URL to use for an image under assets/img/. Locally it is served from
 * localhost (downloaded first if missing); otherwise, or if the download fails, the
 * live website URL is used.
 */
function visualz_image_url(string $path): string
{
	$path = ltrim($path, '/');

	if (visualz_is_local() && !visualz_ensure_local_image($path)) {
		return VISUALZ_LIVE_URL . '/' . $path;
	}

	return visualz_public_base_url() . '/' . $path;
}
