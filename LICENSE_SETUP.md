# License activation for new installations

Existing installations remain unchanged because LICENSE_REQUIRED defaults to false.
For a new installation, copy .env.example to .env, configure the MySQL
credentials and application URL, and generate a unique APP_KEY. The example
enables licensing for new installations without changing existing .env files. Set:

    APP_URL=https://your-installation.example
    LICENSE_REQUIRED=true
    LICENSE_VALIDATOR_ITEM_ID=87054867

Configure the same product ID on the license server and issue a key for it.
LICENSE_VALIDATOR_URL defaults to the same validator used by Buysell and can be
changed in .env if your server uses a different endpoint. Run php artisan
config:clear after changing .env, ensure storage/app is writable and private,
then visit /install/license and enter the key. The application blocks normal
HTTP requests until verification succeeds. Configure the database and normal
Laravel prerequisites separately; this is an activation step, not a database
installer. Keep APP_KEY, APP_URL and the activation record across deployments;
changing the URL requires activation again. Protect the setup URL and configure
the installation before making it publicly accessible.

The local activation record stores the verified key encrypted with APP_KEY. This
implementation checks the server during activation; it does not periodically
check license expiration, revocation, or renewals. A server outage prevents a
new activation but does not block an already activated installation.

Run php tests/license_validator_check.php and php tests/installation_license_check.php.

Unlike Buysell, TDastrology does not currently provide a database setup wizard.
The buyer must create and configure a database and populate its application
tables separately. Setting database credentials alone does not create tables.


Before delivery, provide the buyer with the matching application database schema
and data and instructions to import them. No SQL dump or migrations are present
in this project checkout. Set APP_URL to the buyer's actual application URL,
replace the example MySQL values, run php artisan key:generate and php artisan
jwt:secret, and configure SMTP and other required integrations for their site.
MAIL_MAILER=log records messages in the log; it does not send email. The license
product ID and validator must be confirmed on the license server before sale.
