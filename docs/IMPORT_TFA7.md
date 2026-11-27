# Optional transfer of actual TFA7 SQLite records

The normal setup supplies the earlier fictional starter records and all TFA7 features. Use this optional workflow only if you have the actual old SQLite file and want its edited records/pictures. Keep your original TFA7 folder unchanged.

## Start with an empty target

Use a separate fresh TFA8 extraction and run:

```powershell
composer install
php tools/setup.php --no-seed
```

Do not run the normal seeded setup first. The importer refuses to overwrite any existing customer or POS user rows. If you already have edited TFA8 records, preserve that project and use another fresh folder instead of deleting your work.

## Import the old database read-only

Enable the sqlite3 extension if necessary. Find the actual old TFA7 database (usually database/tfa7.sqlite in the prior lab kit), then replace the example paths below with the real ones:

```powershell
php tools/import-tfa7.php "C:\PATH\TO\OLD-PROJECT\database\tfa7.sqlite" "C:\PATH\TO\OLD-PROJECT\storage\app\public\avatars"
```

The old database is opened read-only. The importer verifies customer and POS username/full_name columns, preserves IDs, copies available UUID PNGs and stores the resulting paths in the new user_accounts table. If an old picture is unavailable, that imported record uses the placeholder and a warning count is printed. It does not import old POS usernames as login credentials or change existing Breeze login records. Register a new email/password login separately.

After import:

```powershell
php artisan test
php artisan serve --host=127.0.0.1 --port=8001
```

The tests use their own in-memory database, so they do not modify the imported records. Default setup does not reseed an already-initialized POS schema. Keep private backups of both old and new SQLite files and prepared pictures. MySQL-hosted old data is not handled by this SQLite-specific importer.
