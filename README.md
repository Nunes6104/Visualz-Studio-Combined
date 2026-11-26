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

## Licenses

The booking application's Composer manifest declares GPL-3.0; its upstream
license is provided in `appointments/LICENSE`. Retain existing third-party
notices and review the obligations of all distributed components before
publishing.
