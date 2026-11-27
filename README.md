# POS Foundations TFA8

IT0049 TFA8 continues the TFA7 POS customer/user directories, completes both resource controllers, and requires Breeze login for every management page and action. The earlier validated forms, unique usernames, prepared avatars, placeholders and public-disk storage remain.

## Quick start

Use PHP 8.2–8.5 with GD, mbstring, fileinfo, PDO SQLite and the standard Laravel extensions. Composer 2 is needed; Node/npm is unnecessary for these plain CSS views. The source targets Laravel 12 and Intervention Image 3 for compatibility with the existing XAMPP PHP 8.2 environment.

Open PowerShell in this extracted project, then run:

```powershell
php tools/check-requirements.php
composer install
php tools/setup.php
php artisan test
php artisan serve --host=127.0.0.1 --port=8001
```

Open http://127.0.0.1:8001. Register your own email/password login. There is no hardcoded default login or public password. The five seeded directory usernames are POS records, not login credentials.

Setup imports the official Breeze Blade authentication backend from the installed package, creates .env/key/SQLite, migrates and seeds. It keeps the supplied UI, so no breeze:install or npm build is needed afterward. Repeat setup preserves the key, edited auth files and an already-initialized POS database; it seeds only during first initialization. An explicit db:seed can restore/update sample rows, so avoid it on records you intend to preserve.

The authoring environment has no PHP runtime or unrestricted Composer access. Static structural checks were performed; the supplied feature tests have not been executed here. Run them on your PC and complete the access-control checks before submission. The first Composer installation generates composer.lock; include that lock and the installed Breeze source in GitHub using the packaging helper.

## Resource routing and access control

The core TFA8 code is in routes/web.php:

```php
Route::middleware('auth')->group(function () {
    Route::resource('customers', CustomerController::class);
    Route::resource('users', UserController::class);
});
```

There is exactly one resource registration per directory, with all seven conventional actions. The actual group also contains the authenticated dashboard redirect and avatar-serving route. Home and About remain public.

| Action | HTTP method | Customer URI | User URI | Access |
| --- | --- | --- | --- | --- |
| index | GET | /customers | /users | Login required |
| create | GET | /customers/create | /users/create | Login required |
| store | POST | /customers | /users | Login required |
| show | GET | /customers/{customer} | /users/{user} | Login required |
| edit | GET | /customers/{customer}/edit | /users/{user}/edit | Login required |
| update | PUT/PATCH | /customers/{customer} | /users/{user} | Login required |
| destroy | DELETE | /customers/{customer} | /users/{user} | Login required |

Inspect middleware with:

```powershell
php artisan route:list --path=customers -v
php artisan route:list --path=users -v
```

Guest reads redirect to login, and guest POST/PUT/PATCH/DELETE requests are also rejected by auth middleware. Forms contain CSRF tokens, and edit/delete forms use method spoofing. Breeze's official backend supplies password hashing, session regeneration, login throttling, registration, logout and password-reset handling without bypasses. Registration remains open for the assessor to create a login. All registered users can manage the shared directories; role/ownership rules were not requested.

## Models and the TFA7 continuation

| Table/model | Purpose |
| --- | --- |
| customers / Customer | TFA7 names, email addresses and optional phone numbers |
| user_accounts / UserAccount | TFA7 store usernames, full names and optional avatar paths |
| users / User | Standard Breeze login name, unique email, password hash and remember token |
| password_reset_tokens | Standard authentication reset tokens |

TFA7's directory User model did not contain the email/password fields required by Breeze. This continuation preserves those POS fields in user_accounts and uses the standard users table for login. UserController binds UserAccount for /users/{user}; it does not edit or delete the authenticated User model. Deleting a directory entry therefore cannot delete the current login account.

The default setup creates a new local database in this separate folder. It does not overwrite the prior TFA7/TSA4 files or database. To transfer actual earlier TFA7 SQLite records and prepared pictures, use the optional read-only importer in docs/IMPORT_TFA7.md before seeding a fresh target. Otherwise, the same five fictional customers/users are supplied as starter records.

## Validated forms and avatars

Customer full name and valid email are required; phone is optional. Directory username and full name are required; username uniqueness ignores only the route-bound record on update. Text input is retained after validation errors and escaped in Blade output.

On the user edit form, an optional JPEG/PNG/WebP up to 2 MB is decoded by Intervention Image 3 with GD, prepared as a 256 × 256 PNG, and written using Storage::disk('public'). Only avatars/<UUID>.png is saved in the database. A constrained authenticated route serves the image, so a storage symlink is unnecessary on Windows/InfinityFree. Missing pictures use the placeholder. Updating without a new picture preserves the old one; replacement/deletion cleans up its generated file.

Deleting a customer or POS directory user is a physical deletion in this POS project, with a confirmation prompt. TFA8 does not ask for the separate Tasks assessment's is_archived behavior.

## Official Breeze scaffold

laravel/breeze is installed as a development dependency. tools/setup.php copies the official backend from vendor/laravel/breeze/stubs/default into app/Http/Controllers/Auth, app/Http/Requests/Auth/LoginRequest.php, and routes/auth.php. The project supplies its own matching Blade auth views. Generated files, license and docs/breeze-scaffold.json belong in the finished repository. The manifest records package version and file hashes; it notes differences if existing customized auth files are preserved on repeat setup.

Run setup before publishing the GitHub copy. On a clone of the completed repository, the generated controllers/routes are already present. After installing production dependencies with --no-dev, Breeze's generator package is unnecessary at runtime because the copied application auth source remains.

Password reset uses the log mailer by default; reset links are in the private storage/logs/laravel.log. Do not expose the log or include reset links in screenshots. This assessment does not include TSA4 task-completion notifications.

## Tests and manual demonstration

Run php artisan test. Tests cover full resource registration, auth middleware, guest access/mutations, authenticated pages and CRUD, both update verbs, login/directory separation, logout restrictions, CSRF fields, input escaping, validation/old input, username uniqueness, avatar type/size/resizing/replacement/deletion and private export handling. Tests force in-memory SQLite and fake upload storage; they do not change your normal data or pictures.

Manually open /customers and /users while logged out and capture their login redirects. Register/log in and open the SAME URLs; capture the working lists. Test create, detail, edit, delete, validation and avatar upload. Log out and repeat the protected access check. Suggested evidence is in docs/SCREENSHOTS.html.

## GitHub source

After setup and passing tests:

```powershell
php tools/package.php github
```

A sibling tfa8-github-<timestamp> contains raw-source plus browser-batches/Batch-01, etc. Upload the contents of each batch to the repository root, not the Batch folder itself. The helper checks that composer.lock and the official auth source exist. It excludes .env, dependencies, private SQLite/SQL, logs, caches and runtime avatars. Migrations/seeders satisfy the database-source requirement. See docs/GITHUB.html for browser and CLI instructions.

## Hosted copy

See docs/HOSTING_INFINITYFREE.html. The production build is separate from source packaging:

```powershell
php artisan app:export-mysql
composer install --no-dev
composer dump-autoload --no-dev
php artisan optimize:clear
php tools/package.php hosting
```

The private database/exports/tfa8-private.sql includes current login hashes and POS data. Import it once into a new empty hosting MySQL database, never into public/ or GitHub. Password-reset tokens are omitted. The hosting package includes vendor and prepared avatars, excludes private local data/caches, and adds a host-only environment template plus root rewrite. Fill credentials/key/domain, preserve public/.htaccess, and upload the root rewrite first into the correct htdocs.

Check online guest redirects and authenticated CRUD on both resources, image display, and logout. Verify /.env and /storage/logs/laravel.log never reveal their contents. Keep APP_DEBUG=false online. Restore local test dependencies with composer install after preparing production.

Submit the raw-source GitHub URL and live hosted URL. Keep source and deployment matched. Back up local .env, SQLite and avatars privately; these runtime files are intentionally excluded from GitHub.

## References

- https://laravel.com/docs/12.x/controllers#resource-controllers
- https://laravel.com/docs/12.x/routing#route-group-middleware
- https://github.com/laravel/breeze
- https://image.intervention.io/v3/getting-started/installation
- https://laravel.com/docs/12.x/filesystem
- https://forum.infinityfree.com/t/how-to-install-a-laravel-site-on-infinityfree/118578
