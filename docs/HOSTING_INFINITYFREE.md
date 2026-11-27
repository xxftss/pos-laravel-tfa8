# Host TFA8 on InfinityFree

Finish local setup, passing tests, manual access-control checks and GitHub source upload first. Use a new empty site/subdomain for TFA8 so earlier submissions stay intact.

## 1. Hosted database

InfinityFree → your hosting account → Control Panel → MySQL Databases. Create a new empty database with suffix tfa8. Privately copy its full database name, MySQL username, MySQL hostname and hosting-account password. The hostname is not localhost; the hosting-account password may differ from your dashboard login password.

If you want the same login account on hosting, register locally before exporting. Otherwise register on the hosted app after upload. Do not publish a reusable personal password as a demo credential.

## 2. Export and import current records

In the project terminal:

```powershell
php artisan app:export-mysql
```

The private file is database/exports/tfa8-private.sql. It includes authentication password hashes, customers and POS user_accounts/avatar paths. Password-reset tokens are omitted. Keep it out of GitHub and public/.

Open hosting phpMyAdmin, select the NEW EMPTY database → Import → choose tfa8-private.sql → Import/Go. Confirm users, password_reset_tokens, customers and user_accounts exist. Import only once; it deliberately does not drop tables and is not an update strategy for an existing hosted database.

## 3. Prepare production files locally

```powershell
composer install --no-dev
composer dump-autoload --no-dev
php artisan optimize:clear
php tools/package.php hosting
php artisan key:generate --show
```

Use the portable Composer prefix from START_HERE if needed. Keep optimize-autoloader=false and do not add -o. Fix any oversized-file warning before uploading.

Open the new sibling tfa8-hosting-... folder printed by the helper. Its .env is a HOST-ONLY placeholder template; your local .env is excluded. The last key command prints a new base64 key without replacing your local key.

## 4. Fill the host-only .env

| Setting | What to enter |
| --- | --- |
| APP_KEY | The complete generated base64 key |
| APP_URL and ASSET_URL | Exact active domain with its working scheme |
| DB_HOST | The hosting MySQL hostname |
| DB_DATABASE | Full prefixed database name |
| DB_USERNAME | MySQL username |
| DB_PASSWORD | Hosting-account password, within the supplied quotes |
| STUDENT_NAME and STUDENT_SECTION | Your student details |

Keep APP_ENV=production, APP_DEBUG=false, SESSION_DRIVER=file, CACHE_STORE=file and QUEUE_CONNECTION=sync. MAIL_MAILER=log supports safe password-reset demonstrations without a real inbox. Keep logs private.

The template uses SESSION_SECURE_COOKIE=true for HTTPS. Finish the free SSL setup first. For temporary HTTP testing only, use HTTP URLs and secure cookies false; restore HTTPS and secure cookies before sharing the final site. Save and close Notepad. Never upload this .env to GitHub or screenshot its credentials/key.

## 5. Upload using FTP

Use an approved FTP client such as FileZilla Client with the account's FTP Details (hostname, username, hosting-account password, port 21). Open the htdocs assigned to this specific domain. Added domains can have their own domain/htdocs directory.

1. Upload the hosting folder's ROOT .htaccess FIRST into htdocs.
2. Upload all CONTENTS of the tfa8-hosting-... folder, including vendor and .env. Do not upload the enclosing hosting folder.
3. Preserve public/index.php and public/.htaccess. Keep bootstrap/cache and storage/framework directories so Laravel can write runtime files.
4. Include storage/app/public/avatars if you added or imported pictures. The database paths must match the copied PNG filenames.
5. Check FTP failed transfers and retry them. Remove only an unused default placeholder index page on this new site if it intercepts your home page.

The root rewrite directs requests through public. The existing public/.htaccess routes them into Laravel. This app serves protected public-disk avatar files through a constrained controller, so no storage symlink is required. No npm server, queue worker or server-side Artisan command is needed.

## 6. Verify hosted access control

1. While logged out, open /customers and /users; both should redirect to /login.
2. Register/log in and visit the SAME URLs; both should open normally.
3. Create, view, edit and delete DEMO records in each resource. Confirm validation errors and avatar upload/display still work.
4. Log out and revisit the management URLs; login must be required again.
5. Check /.env and /storage/logs/laravel.log return an error such as 404/403, never file contents. If secrets are readable, remove the site from public access and fix routing before sharing.
6. Save screenshots with the hosted URL and save the live application link alongside the GitHub source link.

Restore local development/test dependencies afterward with composer install. Local SQLite and hosted MySQL are independent databases and do not automatically synchronize.

## Troubleshooting

- 500: inspect the private server log; check .env values, PHP/GD requirements, vendor uploads and writable storage/bootstrap/cache. Keep APP_DEBUG=false online.
- Login loops: check sessions directory writes, HTTPS/secure cookies and application key. Avoid uploading local config caches.
- Database errors: use the exact MySQL hostname, database/user prefixes and hosting-account password.
- Avatars fail: confirm GD is available, public-disk storage is writable, and the prepared files were uploaded to the exact database paths.
- Missing classes: inspect failed transfers and oversized PHP files, especially an accidentally optimized classmap.
- Protected directory returns 404: confirm you uploaded routes and standard public/.htaccess, and imported the matching database.

Official host reference: https://forum.infinityfree.com/t/how-to-install-a-laravel-site-on-infinityfree/118578
