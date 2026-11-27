# TFA8 POS setup and submission

This ZIP continues the TFA7 POS app with complete resource controllers and Breeze login protection. It is a separate project from the Tasks TSA4 you already submitted. Use your existing PHP/Composer installations on your own PC.

## 1. Extract into its own project folder

Save IT0049_TFA8_POS_Auth.zip in Downloads. Open PowerShell and run each line separately:

```powershell
New-Item -ItemType Directory -Path "$env:USERPROFILE\Projects" -Force
Expand-Archive -LiteralPath "$env:USERPROFILE\Downloads\IT0049_TFA8_POS_Auth.zip" -DestinationPath "$env:USERPROFILE\Projects\pos-laravel-tfa8"
Set-Location "$env:USERPROFILE\Projects\pos-laravel-tfa8"
Test-Path .\artisan
```

The last command must return True. If the target already contains another project, use a new empty destination rather than overwriting it. This avoids extracting application files loose into Downloads.

Open START_HERE.html in the extracted folder to read this guide in your browser.

## 2. Check PHP and Composer

```powershell
php -v
composer --version
php tools/check-requirements.php
```

The source targets PHP 8.2–8.5. GD is required for the preserved avatar workflow. If php is not recognized but XAMPP is installed at the usual location:

```powershell
$env:Path = "C:\xampp\php;" + $env:Path
php -v
```

If required extensions such as GD are missing, use the included personal configuration helper:

```powershell
New-Item -ItemType Directory -Path "$env:USERPROFILE\LaravelTools" -Force
php tools/configure-windows-php.php "$env:USERPROFILE\LaravelTools"
$env:PHPRC = "$env:USERPROFILE\LaravelTools"
php --ini
php tools/check-requirements.php
```

Repeat PHPRC in any new PowerShell window if you use that personal configuration. Missing DLLs must match your actual PHP build. The helper changes your personal copy of php.ini, not XAMPP's original.

If Composer is missing, download its official portable file:

```powershell
New-Item -ItemType Directory -Path "$env:USERPROFILE\LaravelTools" -Force
Invoke-WebRequest -Uri "https://getcomposer.org/download/latest-stable/composer.phar" -OutFile "$env:USERPROFILE\LaravelTools\composer.phar"
php "$env:USERPROFILE\LaravelTools\composer.phar" --version
```

For every later composer command, substitute the portable prefix when needed. Example: `php "$env:USERPROFILE\LaravelTools\composer.phar" install`.

## 3. Install and initialize

For the normal starter-data setup:

```powershell
composer install
php tools/setup.php
php artisan test
```

Wait for each command to finish. Setup installs the official Breeze auth backend from its Composer package, creates .env/key/SQLite, migrates and supplies five customers plus five directory users. Registering a login is a separate action; the sample directory usernames have no published login password.

This ZIP already has the application skeleton. It does not need composer create-project or copying over your TSA4 app. No npm build is needed for the supplied views.

If you need your ACTUAL old TFA7 SQLite records, choose the fresh --no-seed/import workflow in docs/IMPORT_TFA7.html instead of the normal seeded setup. The importer refuses to overwrite existing POS records. The default setup already preserves the earlier TFA7 features and fictional starter data.

PHP is unavailable in the authoring environment, so the supplied feature tests were not executed there. A test pass must come from your PC. Stop at any failed command and keep its complete error output. Do not upload a known-failing build.

## 4. Check the resource routes

```powershell
php artisan route:list --path=customers -v
php artisan route:list --path=users -v
```

Each resource should have index, create, store, show, edit, update and destroy with auth middleware. Update supports PUT/PATCH. Open routes/web.php in Notepad/VS Code to see exactly one Route::resource() line per directory inside the auth group.

Screenshots: passing tests; route listings; the resource/auth code if requested.

## 5. Run TFA8 on port 8001

```powershell
php artisan serve --host=127.0.0.1 --port=8001
```

Keep this terminal running and open http://127.0.0.1:8001. Port 8001 allows your earlier TSA4 server on port 8000 to remain separate. This app also uses its own session-cookie name.

Home and About are public. Click Customers while logged out: you should reach the login page. Repeat for Users.

Screenshots: guest redirected from /customers; guest redirected from /users. Keep the browser address visible.

## 6. Register and test the same protected pages

Click Register. Enter your name, email and a password of at least eight characters with matching confirmation. Use your own password; none is provided publicly. Registration logs you in.

Open http://127.0.0.1:8001/customers and http://127.0.0.1:8001/users again. This time each directory should open normally and show its starter records. Any authenticated user can manage the shared POS directories; this handout does not request roles.

Screenshots: both working directories while logged in, with your signed-in name visible. These logged-out/logged-in pairs are the central TFA8 access-control evidence.

## 7. Verify full customer CRUD

1. Create Customer: leave Full name empty and enter not-an-email; submit. Capture the field errors.
2. Enter Jordan Cruz, jordan.cruz@example.com and optional phone 0900 000 2001; create it. Capture the new row.
3. Click View on that record. Capture its details.
4. Click Edit. Verify the form is prefilled, change the name to Jordan Cruz Updated and save. Capture the result.
5. Delete that DEMO record and confirm the prompt. It should disappear; do not delete records you want to keep.

The delete buttons use DELETE with CSRF protection. These POS deletions are permanent; the Tasks assessment's archival behavior is not used here.

## 8. Verify user-directory CRUD and retained avatar behavior

1. Create User with username alex.admin and no full name: capture duplicate/required-field errors.
2. Create jordan.cashier with full name Jordan Cruz. This is a POS directory entry, not a new login credential.
3. View the new row and open Edit; fields should be prefilled.
4. Choose test-files/not-an-image.txt (use All Files in the picker) and save; capture rejection.
5. Choose test-files/avatar-too-large.png and save; capture the 2 MB limit error.
6. Choose test-files/avatar-valid.png and save. The prepared picture should appear, with placeholders on unchanged records.
7. Edit the same record without choosing another file; the picture should remain. Replacement should work too.
8. Delete the demo directory user when finished; its generated picture is cleaned up, while your login account remains signed in.

## 9. Log out and recheck access

Click Log out, then open /customers, /customers/1/edit, /users and /users/1/edit. They should require login again. The automated tests also verify guest POST/PUT/PATCH/DELETE requests cannot mutate records, not only that buttons are hidden.

Screenshot: a protected page requiring login after logout. The public Home/About pages should still work.

## 10. Save screenshots

Use Windows+Shift+S → select area → Paint → Ctrl+V → Save PNG. Keep browser addresses visible. Save evidence privately outside the project source. docs/SCREENSHOTS.html has the suggested checklist. The handout explicitly requests GitHub and hosted links; screenshot count is not specified there.

## 11. Upload raw source to GitHub

Open a SECOND PowerShell and enter this project (repeat PATH/PHPRC only if you used them):

```powershell
Set-Location "$env:USERPROFILE\Projects\pos-laravel-tfa8"
php tools/package.php github
explorer "$env:USERPROFILE\Projects"
```

Open the new tfa8-github-... folder → browser-batches → Batch-01. Create a new GitHub repository named pos-laravel-tfa8. Use uploading an existing file, drag the CONTENTS of Batch-01 into the repository root and commit. Repeat for all remaining batches, always at the root. Do not upload the enclosing Batch folder or only this ZIP.

Check app, bootstrap, config, database, public, resources, routes, storage, tests, tools, artisan, composer.json, composer.lock and README.md. Confirm routes/auth.php and app/Http/Controllers/Auth exist. Include .gitignore and .env.example; exclude the real .env and runtime data. Enable Hidden items in File Explorer if needed. See docs/GITHUB.html for the CLI alternative.

## 12. Upload the working site

Follow docs/HOSTING_INFINITYFREE.html. It covers a new MySQL database, a private export, production dependencies, host-only .env, FTP upload and online auth checks. The command sequence begins:

```powershell
php artisan app:export-mysql
composer install --no-dev
composer dump-autoload --no-dev
php artisan optimize:clear
php tools/package.php hosting
```

Import database/exports/tfa8-private.sql once into a new empty hosting database through phpMyAdmin. Never publish that SQL because it contains login password hashes. The hosting package includes vendor and prepared pictures. Set a new application key, exact database values and domain in its host-only .env; keep APP_DEBUG=false. Upload the root rewrite first, then all contents into the correct htdocs, preserving public/.htaccess.

Test logged-out redirects and logged-in CRUD for BOTH directories on the real hosted domain. Check that /.env and /storage/logs/laravel.log never display content. Save hosted screenshots. Restore local test tools with composer install after production preparation.

## 13. Submit and keep a private backup

Submit the GitHub repository URL and the working hosted URL. If the repository is private, share assessor access. The professor can register a login and test the resource pages.

Keep your full project, original ZIP, screenshots and both links. Back up .env, database/database.sqlite and storage/app/public/avatars privately; GitHub intentionally excludes those runtime files. Your submitted TSA4 folder/repository and prior TFA7 work remain separate.
