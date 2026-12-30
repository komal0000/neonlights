# NeoNew Lights

Laravel 13 and Filament 5. The public site has no cart or customer login: visitors ask for a price. Staff change all content at `/admin`.

## Start on a new computer

1. Create the MySQL databases `neonlights` and `neonlights_test` (the tests use the second one).
2. Run `composer setup`. It makes `.env` from `.env.example`.
3. Run `php artisan db:seed`. It loads the content of the old site. It does nothing when content is already there.
4. Run `php artisan make:filament-user`. The first account is always the admin.
5. Run `php artisan serve`. Tests: `php artisan test`.

## On the live server

- PHP 8.3 or newer with the `zip` extension, and the `mysqldump` program.
- In `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://neonlightsnepal.com`, `SESSION_SECURE_COOKIE=true`, the database, and the `MAIL_*` values of a real mailbox. With `MAIL_MAILER=log` no email goes out.
- In the admin panel, Site settings: fill in "Send quotes and messages to". While it is empty, no email is sent.
- Meetings: visitors do not get a video call link by themselves. Staff send it to each visitor. To send it automatically, fill in "Video call room for meetings" in Site settings; then it goes in the confirmation email.
- Behind a proxy such as Cloudflare: set `trustProxies` in `bootstrap/app.php`, or all visitors share one daily limit for meetings.
- One cron job, or the daily backup does not run: `* * * * * cd /path/to/site && php artisan schedule:run >> /dev/null 2>&1`

## Backup

`php artisan site:backup` runs each night at 02:00. It saves the database and `public/media` in `storage/app/private/backups` and keeps the 7 newest files. They hold customer phone numbers, so keep them private. They are on the same server, so also copy them to another place.

To go back: unzip the file, load `database.sql` with `mysql neonlights < database.sql`, and copy `media` over `public/media`.
