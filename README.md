# Visualz Studio and appointments

This working copy combines the Visualz Studio website at the document root with
the customized Easy!Appointments application in `appointments/`. Existing
website links point to `/appointments`, optionally with a provider ID.

## Status

This is a provisional local merge, not a production-ready release. The booking
source is the committed state of local branch
`71-enha-merge-easyappointments-updates-into-project`; the separate uncommitted
admin appointment-notes change has not been included. Confirm the intended
source and that change against production before release.

No Git histories have been imported. Before creating a public repository, audit
all included files for credentials, customer data and other private material;
decide whether to use clean history or audit any history to be imported.
`appointments/config.php`, dependencies and generated storage files are ignored,
but ignore rules alone cannot remove secrets already committed to a history.

## Local setup

1. Use PHP 8.1 or later with the extensions required by
   `appointments/composer.json`, including mysqli for MariaDB. Configure GD,
   curl, mbstring, SimpleXML and fileinfo.
2. The copied local `appointments/vendor/` directory is ignored by Git. For a
   fresh checkout, install Composer dependencies in `appointments/`. There is
   no committed lock file in the source installation, so dependency resolution
   is not reproducible until a compatible lock file is generated and tested.
   Do not assume newly resolved versions match production.
3. Copy `appointments/config-sample.php` to `appointments/config.php` and set
   the local base URL to `http://localhost:8000/appointments` and database
   settings to an isolated local MariaDB database. Never commit this file.
4. Ensure the booking app's `storage/backups`, `storage/cache`, `storage/logs`,
   `storage/sessions` and `storage/uploads` directories are writable by PHP.
   Protect private storage from direct web access, including on non-Apache
   servers where `.htaccess` is not honored.
5. From the repository root, start the website with `php -S localhost:8000`.
   With this machine's XAMPP PHP configuration, GD can be enabled for that
   process with `C:\xampp3\php\php.exe -d extension=gd -S localhost:8000`.
   The website's local URL configuration currently assumes this host and port.
   The built-in server is for local development only and does not enforce
   Apache `.htaccess` rules; do not expose it publicly.
6. Configure a disposable database and complete the booking app's installation.
   Do not use production customer data for routine testing.

### Local images

When the site runs on `localhost`, images under `assets/img/` that are missing
locally are downloaded once from `https://visualz-studio.com` and then served
from `http://localhost:8000` (see `includes/remote_images.php`). If a download
fails, the live URL is used and the download is retried after an hour.

The live site is behind a Cloudflare bot challenge, which blocks these
server-side downloads. To allow them, set `VISUALZ_IMAGE_SYNC_TOKEN` to a secret
value before starting PHP and add a Cloudflare WAF skip rule for requests whose
`X-Visualz-Image-Sync` header equals that value. `VISUALZ_IMAGE_SOURCE_URL`
overrides the download source.

### Seasonal effects

The shared website header and the public booking layouts load the Christmas
effect from `assets/effects/xmas/`. It is static and decorative, and does not
intercept pointer interactions. To disable or change it, remove or replace the
stylesheet links in `includes/header.php` and in
`appointments/application/views/layouts/booking_layout.php` and
`appointments/application/views/layouts/message_layout.php`. Update the
version in all three URLs when changing an effect. The booking administration
area is unaffected.

## Production migration and rollback

Do not deploy this provisional copy until source, dependencies, configuration,
licenses, production PHP/extensions and database compatibility are verified.
Before any cutover:

1. Back up the website and booking code, the MariaDB database, configuration
   and any required uploads or other persistent files; verify restoration.
2. Compare the deployed booking version, custom changes, database schema and
   provider IDs with the selected source. The local branch contains migration
   061; determine whether migrations are needed and compatible before applying
   them. Do not initialize a new empty database over production data.
3. Deploy to staging with an isolated restored database and the intended server
   configuration. Test the website, provider links, bookings, rescheduling,
   cancellations, admin login, notifications and enabled integrations without
   contacting real customers.
4. At an approved cutover, back up again, prevent concurrent booking writes
   as needed, deploy the tested code and compatible dependencies, retain the
   production configuration and persistent files, and apply only validated
   migrations. Verify the existing `/appointments` routes and live data.
5. If verification fails, stop writes and restore the matching pre-cutover code,
   configuration, persistent files and database backup together. Account for
   any bookings made after the backup before restoring.

## Production reliability: Cloudflare and InfinityFree

Cloudflare error **521** means the origin refused Cloudflare's connection.
It is not, by itself, evidence of a PHP error or an account resource-limit
breach. Check the actual incident before changing application code. A healthy
sample after an outage does not establish that the intermittent problem is fixed.

The following configuration must be applied and verified in the provider
dashboards; changing this README does not change the live site. Do not deploy
this provisional application copy just to change CDN or certificate settings.

### Cache only public static files

A Cloudflare rule that bypasses cache for every request also bypasses images,
CSS and JavaScript. Reduce unnecessary origin requests without caching bookings:

1. Save the existing Cache Rules and their order for rollback. Review other
   effective cache settings, including Page Rules.
2. Edit the existing blanket bypass rule, keeping its action **Bypass cache**,
   and replace its match expression with:

   ```text
   not (
     lower(http.host) in {"visualz-studio.com" "www.visualz-studio.com"}
     and http.request.method in {"GET" "HEAD"}
     and (
       starts_with(http.request.uri.path, "/assets/")
       or starts_with(http.request.uri.path, "/appointments/assets/")
     )
     and (
       ends_with(lower(http.request.uri.path), ".css")
       or ends_with(lower(http.request.uri.path), ".js")
       or ends_with(lower(http.request.uri.path), ".jpg")
       or ends_with(lower(http.request.uri.path), ".jpeg")
       or ends_with(lower(http.request.uri.path), ".png")
       or ends_with(lower(http.request.uri.path), ".gif")
       or ends_with(lower(http.request.uri.path), ".webp")
       or ends_with(lower(http.request.uri.path), ".avif")
       or ends_with(lower(http.request.uri.path), ".svg")
       or ends_with(lower(http.request.uri.path), ".ico")
       or ends_with(lower(http.request.uri.path), ".woff")
       or ends_with(lower(http.request.uri.path), ".woff2")
       or ends_with(lower(http.request.uri.path), ".ttf")
       or ends_with(lower(http.request.uri.path), ".otf")
       or ends_with(lower(http.request.uri.path), ".eot")
     )
   )
   ```

3. Keep the caching level **Standard**, with query strings included in cache
   keys. Exempted assets should use Cloudflare's default extension-based
   caching and respect origin headers. Do not enable Cache Everything, force
   TTLs, ignore `no-store`/`private`/`Set-Cookie`, or cache error responses.
   The last matching Cache Rule wins for conflicting settings; verify that no
   other rule reverses these boundaries.
4. Confirm the exempted production asset directories contain only public
   static content, matching the repository. Never place private exports or
   customer files in them. PHP/HTML, booking availability, APIs, admin, sessions,
   language-changing routes and all private storage must continue to bypass.

Validate actual network responses for representative CSS, JS, images and fonts.
After warming a cacheable URL, repeated requests from the same Cloudflare
location should show `CF-Cache-Status: HIT` and appropriate cache metadata,
with correct content and MIME types. A browser-memory response or a challenge
page is not a successful cache test.

Confirm public HTML and booking responses never become shared cache hits.
Check language behavior in separate browser sessions and browse services,
providers and availability without making a real booking or sending customer
notifications. Authenticated/write tests belong in an approved test environment.

For deployments, change asset filenames or query versions when content changes,
and purge affected URLs in Cloudflare as needed. A CDN purge does **not** clear
visitors' browser caches. Preserve query-string versioning.

Rollback by restoring the original bypass condition and purging any affected
URLs. Static caching reduces origin dependence; it cannot keep dynamic bookings
working during an origin outage.

### Origin certificate and Full (strict)

Cloudflare's edge certificate and the certificate installed on InfinityFree
are separate. The live certificate displayed through Cloudflare, or an Origin
Certificate listed in Cloudflare, does not prove which certificate is installed
on the hosting account.

To use the selected Origin CA configuration:

1. Keep apex and `www` DNS records proxied and pointing at the hosting account's
   current assigned IP. Securely retain the previous installed certificate and
   matching private key for rollback; record the current SSL mode.
2. Use an unexpired Cloudflare Origin Certificate covering
   `visualz-studio.com` and `*.visualz-studio.com`, with its matching private
   key. InfinityFree's manual installer requires a 2048-bit RSA key. If the
   existing pair is incompatible or its key was not retained, create a replacement
   certificate in Cloudflare; a lost private key cannot be redisplayed.
   Export the certificate as **PEM**. PEM, PKCS#7 and DER are file formats,
   not the key algorithm or size.
3. Use the hosting account's **Control Panel > SSL/TLS > Configure** for the
   domain, not the **Free SSL Certificates > New SSL Certificate** order form.
   In the manual installer, upload the matching private key with **Upload Key**,
   then the Origin Certificate with **Upload Certificate**, including their
   complete PEM boundaries. Do not generate a new key/CSR for an existing pair.
   Complete both uploads consecutively: a mismatched active pair can interrupt
   TLS. Restore the backed-up pair if installation fails. Enter keys only
   through trusted provider workflows. Never commit, paste into chat, log or
   screenshot private keys.
4. Verify the certificate actually served for both apex and `www`: hostname
   coverage, validity, expected certificate identity and a successful HTTP
   response. Direct checks must preserve the real hostname and TLS SNI while
   connecting to the assigned origin IP. The installation summary can update
   before the serving endpoint; do not assume activation or repeatedly replace
   the pair just because the summary and endpoint differ.
5. Origin CA is not publicly trusted. For direct-origin verification, use the
   official Cloudflare Origin CA trust root in a scoped diagnostic client.
   Do not disable certificate validation or modify machine-wide trust.
6. Only after validation, change **Full** to **Full (strict)**. Test proxied
   HTTPS, redirects, the main site and booking entry point on both hostnames.
   A bot challenge must not be mistaken for an application response.

Keep Cloudflare proxying enabled: DNS-only access or pausing Cloudflare would
expose an Origin CA certificate that ordinary browsers do not trust.
If validation fails, restore the previous certificate/key and **Full** mode.
Do not use Flexible, turn TLS off or disable security globally.

This is TLS hardening, not proof of a 521 fix. Full mode does not validate
certificate expiry; changing to strict does not repair an unavailable origin.

### Capture and escalate an intermittent 521

For each incident, record the affected URL, UTC timestamp, complete Cloudflare
Ray ID, location and full error page. Collect the available 521 breakdown:
aggregate 5xx counts can include other errors. Check InfinityFree status,
suspension notices and resource graphs, but do not assume normal account graphs
exclude shared-host outages.

Use a small number of paired proxied/direct checks for the homepage, booking
entry and one known static asset. Record TCP/TLS/HTTP results and verify actual
content. Preserve Host/SNI in direct checks; do not change public DNS for testing.
If one client fails while the browser works, cross-check with another client or
network before attributing the result to the host.

Send a redacted report through InfinityFree's supported channel. Ask the provider
to correlate the incident with frontend/backend outages, service restarts,
domain routing and blocked/rate-limited Cloudflare source ranges. Include the
assigned IP, timestamp, SSL mode/port, Ray ID when available and paired results.
Never post credentials, private keys, session cookies or customer data.

If the failure cannot be reproduced or correlated with provider evidence, keep
the historical cause **unresolved**. Report caching/TLS improvements separately
from a verified origin fix; do not patch PHP speculatively.

References:
[Cloudflare 521](https://developers.cloudflare.com/support/troubleshooting/http-status-codes/cloudflare-5xx-errors/error-521/),
[default caching](https://developers.cloudflare.com/cache/concepts/default-cache-behavior/),
[Cache Rule priority](https://developers.cloudflare.com/cache/how-to/cache-rules/order/),
[Origin CA](https://developers.cloudflare.com/ssl/origin-configuration/origin-ca/),
[InfinityFree's manual installer](https://forum.infinityfree.com/t/how-to-install-an-ssl-certificate/49324),
[InfinityFree's current Origin CA guidance](https://forum.infinityfree.com/t/getting-conflicting-txt-records-were-found-when-using-cloudflare/120946).

## Licenses

The booking application's Composer manifest declares GPL-3.0; its upstream
license is provided in `appointments/LICENSE`. Retain existing third-party
notices and review the obligations of all distributed components before
publishing.
