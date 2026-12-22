# Demo mode

Demo mode is intended only for a separate installation with a separate database,
separate demo accounts, and sandbox or disabled payment, notification, SMS,
streaming, mail, and other external integrations. Do not enable it on the
production installation or copy real customers, credentials, or personal data
into the demo database. Stop scheduled tasks and queue workers unless they have
been separately reviewed for demo use: HTTP middleware does not protect them.

Set `DEMO_MODE=true` in the demo installation's `.env`, then run
`php artisan config:clear` there. Set `DEMO_MODE=false` and clear the config
cache to disable it. The default is false. Keep each installation's `.env`
private and separate.

The guard allows selected read-only website and admin pages, admin sign-in,
existing user/astrologer sign-in, sign-out, and the homepage intake lookup.
Other routes return HTTP 403, including payment, notification and editing
routes. Some pages or widgets may not work because their APIs are not yet on the
allowlist. Authentication and sign-out can still update session, token, or
device records; website sign-in may contact its configured authentication
provider. An unknown customer cannot be registered through the allowed login
endpoint in demo mode. Do not treat this as data isolation or a substitute for
network, database, account and integration isolation. Do not expose a demo
publicly until permissions, test data, integrations and every desired browse flow
have been reviewed and tested.

Run the focused checks with `php tests/demo_mode_check.php`.

The admin notification, horoscope generation, call/chat cleanup, and TDS/GST
approval HTTP actions use POST rather than GET. The approval form includes a
CSRF token. Existing external callers of the old GET endpoints must be updated;
Laravel's scheduled horoscope, notification and cleanup jobs invoke console
commands or controller methods directly. The TDS/GST approval route points to
`WithdrawlController@changeStatus`, which is not present in this checkout and
must be restored or implemented before that approval can work.
To allow one private owner account to manage the demo installation while demo
mode remains enabled, set `DEMO_OWNER_USER_ID` to that account's numeric `users.id`
in the demo installation's `.env`, and run `php artisan config:clear`. Leave it
unset to disable the exception. Use a dedicated account with a strong private
password; never assign the shared demo account's ID. The exception applies only
to authenticated web sessions on admin routes. Normal authentication and route
permissions still apply. API and website requests do not inherit this exception;
admin workflows that depend on those routes can remain blocked and require
separate review. The visitor page allowlist remains in place; this setting does
not make all admin pages available to demo visitors.

Run `php tests/demo_owner_check.php` for the owner exception checks.
