# Portfolio setup

Use PHP 8.3, Composer and a configured database. For a fresh checkout copy .env.example to .env, configure the database and mail service, run composer install and php artisan key:generate. Keep existing application keys when upgrading.

Back up existing data, run php artisan migrate and php artisan db:seed --class=AboutSeeder. On a fresh install, run php artisan db:seed --class=UserSeeder interactively once. If you previously used the original seeded account, rotate its password and invalidate existing sessions before deploying. Only the owner may have an account. Registration is disabled. Configure the mail transport for password resets.

Run php artisan serve. Sign in at /login and manage content at /dashboard. The profile email is public and independent of the login address. Review the initial project and article copy before publication. Messages are stored in the dashboard without email notifications. Back up the database and local storage disk (PDF uploads). The original PDF remains a public static asset and in Git history.

Use php artisan config:clear and php artisan test with isolated SQLite in memory. Never run tests with cached production configuration.
