# Portfolio setup

Use PHP 8.3, Composer and a configured database. For a fresh checkout copy .env.example to .env, configure the database and mail service, run composer install and php artisan key:generate. Keep existing application keys when upgrading.

Back up existing data, run php artisan migrate and php artisan db:seed --class=AboutSeeder. On a fresh install, run php artisan db:seed --class=UserSeeder interactively once. If you previously used the original seeded account, rotate its password and invalidate existing sessions before deploying. Only the owner may have an account. Registration is disabled. Configure the mail transport for password resets.

Run php artisan serve. Sign in at /login and manage content at /dashboard. The profile email is public and independent of the login address. Review the initial project and article copy before publication. Messages are stored in the dashboard without email notifications. Back up the database and local storage disk (PDF uploads). The original PDF remains a public static asset and in Git history.

Use php artisan config:clear and php artisan test with isolated SQLite in memory. Never run tests with cached production configuration.

## Upgrading from the shared content table

Back up the database and storage first. Pause writes with php artisan down, clear cached configuration with php artisan optimize:clear, then run php artisan migrate. Check the output before php artisan up. Do not use migrate:fresh. Existing IDs, drafts, timestamps and ordering are copied. The old table is retained as entries_archive; the application reads only the six new tables. Restrict backups and archive access as you would the live database.

On rollback the split migration reconstructs entries from the current tables. New entries with colliding numeric IDs get distinct IDs during rollback, so check links after a downgrade. Back up before downgrading. Existing profile, PDF and inbox storage remain in place.

## Portfolio seeders

After migration run `php artisan db:seed --class=PortfolioSeeder` for portfolio content only. The standard `php artisan db:seed` also invokes the existing UserSeeder and AboutSeeder. ProfileSeeder is called by SocialLinkSeeder and ResumeSeeder, allowing either to run independently.

SkillSeeder, ProjectSeeder, BlogSeeder, ExperienceSeeder, CertificationSeeder and EducationSeeder populate **empty tables only**. Existing nonempty sections are left untouched. Empty sections intentionally cleared by an editor will be populated again when seeded. The original migration already initializes content, so seeding is optional for upgraded installations. ResumeSeeder imports the original bundled PDF to private storage only when no CV path is set. SocialLinkSeeder only fills null links.

For a local demo inbox only, use `php artisan db:seed --class=MessageSeeder`. It is excluded from the default seeders.
