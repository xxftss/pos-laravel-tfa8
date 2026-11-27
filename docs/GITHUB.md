# TFA8 GitHub upload

Finish Composer install, tools/setup.php and passing tests first. The finished source must include composer.lock and the official Breeze auth controllers/routes installed by setup.

## Browser method

Run `php tools/package.php github` in pos-laravel-tfa8. Open the printed sibling tfa8-github-... folder → browser-batches → Batch-01. Create a NEW repository named pos-laravel-tfa8 so your earlier submissions remain available.

Select uploading an existing file. Enable Hidden items in File Explorer, select the CONTENTS inside Batch-01, drag them into the repository root and commit. Repeat for every other batch, always at the root. Do not upload the enclosing Batch folder or only the ZIP.

Check the root includes app, bootstrap, config, database, public, resources, routes, storage, tests, tools, artisan, composer.json, composer.lock and README.md. Confirm routes/auth.php, app/Http/Controllers/Auth, .gitignore and .env.example exist. The real .env, vendor, private SQLite/SQL, caches, logs and runtime avatars must be absent. The helper filters those out.

## Git command line alternative

Create an EMPTY repository on GitHub and replace the name, email and username below:

```powershell
git init
git config --local user.name "YOUR NAME"
git config --local user.email "YOUR EMAIL"
git add .
git --no-pager diff --cached --name-only
git commit -m "Complete TFA8 POS resource controllers and authentication"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/pos-laravel-tfa8.git
git push -u origin main
```

Review the staged list before committing. Complete browser authentication if prompted. If you see (END), press q. Do not force-push over an earlier assessment. A private repository must be shared with the assessor.

Save the GitHub source URL and a separate live hosted application URL for submission.
