IT0049 TFA8 POS Resource Controllers and Authentication

Open START_HERE.html for the full guide.

This is a new POS project continuing the TFA7 directory/avatar features.
Extract into Projects/pos-laravel-tfa8; preserve the separately submitted TSA4 project.

Inside this project run:
  php tools/check-requirements.php
  composer install
  php tools/setup.php
  php artisan test
  php artisan serve --host=127.0.0.1 --port=8001

Setup installs the official Breeze auth backend and prepares a fresh SQLite database.
Register your own email/password login; seeded directory usernames are not login credentials.

GitHub source packaging: php tools/package.php github
Hosting guide: docs/HOSTING_INFINITYFREE.html
Optional old TFA7 SQLite importer: docs/IMPORT_TFA7.html

31 feature tests are supplied; they were NOT executed in the preparation environment.
Never publish .env, private SQLite/SQL, logs, credentials or runtime avatar files to GitHub.
