<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## bKash checkout

The cart supports bKash alongside the existing COD and SSLCommerz options. Configure
`BKASH_SANDBOX`, `BKASH_USERNAME`, `BKASH_PASSWORD`,
`BKASH_APP_KEY`, `BKASH_APP_SECRET`, and
`BKASH_CALLBACK_URL` in the environment. The callback base must end in
`/bkash/callback` and must be reachable by the customer's browser. Use a public HTTPS
URL for production and sandbox testing. Never commit credentials. Run the migrations
and clear the Laravel configuration cache after changing these settings. Set
`BKASH_ENABLED=true` in a sandbox environment to test the checkout; enable it in
production only after successful sandbox testing.

The integration calls the tokenized API directly, without a bKash package. Use a
shared cache driver that supports atomic locks when running multiple application
processes or servers. Debugbar is disabled for gateway calls to avoid exposing
credentials and tokens. Configure web server and proxy logs not to record the
callback URL, which contains a bearer token.

The payment amount is recalculated from the cart, district and valid coupon on the
server. bKash orders use whole-taka prices and round percentage discounts to whole
taka, matching the existing integer order and transaction columns. On an uncertain
execute result, the order stays reserved and the customer can refresh the callback
page to check its status. Unverified cancellation/failure callbacks also remain
pending. Support must verify such payments with bKash before manually resolving
them; do not retry execution or restore stock while the outcome is uncertain.
The callback token depends on `APP_KEY`: resolve pending payments before rotating it.

Test the complete checkout, cancellation, failure, and callback flow using bKash
sandbox credentials and a reachable callback URL before enabling live credentials.
Set `APP_DEBUG=false` in production.

## Google Drive image backups

Set `GOOGLE_DRIVE_CLIENT_ID`, `GOOGLE_DRIVE_CLIENT_SECRET`,
`GOOGLE_DRIVE_REFRESH_TOKEN`, and `GOOGLE_DRIVE_ROOT_FOLDER_ID` in the
environment, and run a persistent queue worker. Restart the worker after deploying
changes or updating configuration. The authenticated Google account must have
access to the root folder. Keep credentials private.

When a backup job encounters a deleted, trashed, or inaccessible saved folder, it
creates or reuses a replacement under the configured root and logs a warning.
Google Drive may also report an access problem as a 404, so check folder access
if replacements appear unexpectedly. Missing or moved backup files are recreated.
Only products and entities whose backup jobs run are resynced; this does not
automatically enqueue all existing images. Inspect failed jobs before selectively
retrying them, and check the application logs for other errors.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
