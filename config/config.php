<?php

require_once __DIR__ . '/../includes/remote_images.php';

$site_name = 'Visualz - Studio';
$site_domain = 'visualz-studio.com';
$default_locale = 'pt';
$supported_locales = ['en', 'pt'];

function is_local_environment(): bool
{
	$host = $_SERVER['HTTP_HOST'] ?? '';
	$serverName = $_SERVER['SERVER_NAME'] ?? '';
	$remoteAddress = $_SERVER['REMOTE_ADDR'] ?? '';

	foreach ([$host, $serverName, $remoteAddress] as $value) {
		if ($value === 'localhost' || str_starts_with($value, 'localhost:') || $value === '127.0.0.1' || $value === '::1') {
			return true;
		}
	}

	return false;
}

function base_url(): string
{
	global $site_domain;

	if (is_local_environment()) {
		return 'http://localhost:8000';
	}

	return 'https://' . $site_domain;
}

function asset_url(string $path = ''): string
{
	if (visualz_image_relative_path($path) !== null) {
		return visualz_image_url($path);
	}

	return base_url() . '/' . ltrim($path, '/');
}

function current_locale(): string
{
	global $default_locale, $supported_locales;

	$cookieLocale = $_COOKIE['lang'] ?? null;
	if (is_string($cookieLocale) && in_array($cookieLocale, $supported_locales, true)) {
		return $cookieLocale;
	}

	if (route_locale_from_path() === 'pt') {
		return 'pt';
	}

	$acceptedLanguages = strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
	if (str_contains($acceptedLanguages, 'pt-br') || str_contains($acceptedLanguages, 'pt-pt') || preg_match('/\bpt\b/', $acceptedLanguages) === 1) {
		return 'pt';
	}

	return $default_locale;
}

function set_locale_cookie(string $locale): void
{
	setcookie('lang', $locale, time() + (86400 * 30), '/');
	$_COOKIE['lang'] = $locale;
}

function localized_path(string $path, ?string $locale = null): string
{
	$locale ??= current_locale();
	$trimmedPath = ltrim($path, '/');

	if ($locale === 'pt') {
		return '/pt/' . $trimmedPath;
	}

	return '/' . $trimmedPath;
}

function localized_url(string $path, ?string $locale = null): string
{
	return base_url() . localized_path($path, $locale);
}

function appointments_url(?int $providerId = null): string
{
	$url = asset_url('appointments');

	if ($providerId !== null) {
		$url .= '?provider=' . $providerId;
	}

	return $url;
}

function team_member_url(string $slug, ?string $locale = null): string
{
	return localized_path('team/' . $slug . '.php', $locale);
}

function lang(): array
{
	static $translations = [];
	$locale = current_locale();

	if (!isset($translations[$locale])) {
		$translations[$locale] = require __DIR__ . '/../languages/' . $locale . '.php';
	}

	return $translations[$locale];
}

function trans(string $key): string
{
	$translations = lang();

	return $translations[$key] ?? $key;
}

function route_locale_from_path(): string
{
	$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

	return str_starts_with($requestPath, '/pt/') ? 'pt' : 'en';
}

function ensure_locale_route(string $canonicalPath): void
{
	$locale = current_locale();
	$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
	$expectedPath = localized_path($canonicalPath, $locale);

	if ($requestPath !== $expectedPath) {
		header('Location: ' . $expectedPath);
		exit;
	}
}
