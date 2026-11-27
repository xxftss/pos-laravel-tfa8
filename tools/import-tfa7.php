<?php
// Optional, read-only import from an old TFA7 SQLite database into EMPTY POS tables.
if (PHP_SAPI !== 'cli') { exit("Run this in PowerShell.\n"); }
$root = dirname(__DIR__); chdir($root);
function failImport(string $message): never { fwrite(STDERR, $message.PHP_EOL); exit(1); }
if (! extension_loaded('sqlite3')) { failImport('Enable sqlite3 for this optional importer.'); }
$sourcePath = realpath($argv[1] ?? '');
if (! $sourcePath || ! is_file($sourcePath)) { failImport('Usage: php tools/import-tfa7.php "FULL_PATH_TO_OLD_SQLITE_FILE" ["OLD_AVATAR_DIRECTORY"]'); }
if (! is_file($root.'/vendor/autoload.php') || ! is_file($root.'/.env')) { failImport('First initialize this fresh project with composer install and php tools/setup.php --no-seed.'); }
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (! Illuminate\Support\Facades\Schema::hasTable('user_accounts')) { failImport('Run php tools/setup.php --no-seed first.'); }
if (App\Models\Customer::count() || App\Models\UserAccount::count()) { failImport('Import requires EMPTY POS tables. Nothing was changed. Use a separate fresh TFA8 folder and setup.php --no-seed to preserve current work.'); }
$source = new SQLite3($sourcePath, SQLITE3_OPEN_READONLY);
function columnsOf(SQLite3 $db, string $table): array {
 $result = $db->query('PRAGMA table_info('.$table.')'); $columns = [];
 while ($row = $result->fetchArray(SQLITE3_ASSOC)) { $columns[] = $row['name']; }
 return $columns;
}
$userTable = null;
foreach (['user_accounts', 'users'] as $table) {
 if (count(array_intersect(['id','username','full_name'], columnsOf($source, $table))) === 3) { $userTable = $table; break; }
}
if (! $userTable || count(array_intersect(['id','full_name','email'], columnsOf($source, 'customers'))) !== 3) {
 $source->close(); failImport('This is not the expected TFA7 POS schema. Nothing was changed.');
}
$customers = []; $users = [];
$result = $source->query('SELECT * FROM customers ORDER BY id');
while ($row = $result->fetchArray(SQLITE3_ASSOC)) { $customers[] = $row; }
$result = $source->query('SELECT * FROM '.$userTable.' ORDER BY id');
while ($row = $result->fetchArray(SQLITE3_ASSOC)) { $users[] = $row; }
$source->close();
$avatarDirectory = $argv[2] ?? dirname($sourcePath).'/../storage/app/public/avatars';
$created = []; $missing = 0;
try {
 Illuminate\Support\Facades\DB::transaction(function () use ($customers, $users, $avatarDirectory, &$created, &$missing) {
  foreach ($customers as $row) {
   App\Models\Customer::unguarded(fn () => App\Models\Customer::create(['id' => $row['id'], 'full_name' => $row['full_name'], 'email' => $row['email'], 'phone' => $row['phone'] ?? null]));
  }
  foreach ($users as $row) {
   $avatar = null; $old = $row['avatar'] ?? null;
   if ($old) {
    $file = rtrim($avatarDirectory, '\\/').'/'.basename($old);
    if (preg_match('/\Aavatars\/[a-f0-9-]{36}\.png\z/', $old) && is_file($file)) {
     $disk = Illuminate\Support\Facades\Storage::disk('public'); $bytes = file_get_contents($file);
     if ($bytes === false) { throw new RuntimeException('Cannot read an old avatar.'); }
     if ($disk->exists($old)) {
      if (hash('sha256', $disk->get($old)) !== hash('sha256', $bytes)) { throw new RuntimeException('An avatar name already exists with different content.'); }
     } else {
      $created[] = $old;
      if (! $disk->put($old, $bytes)) { throw new RuntimeException('Cannot copy an old avatar.'); }
     }
     $avatar = $old;
    } else { $missing++; }
   }
   App\Models\UserAccount::unguarded(fn () => App\Models\UserAccount::create(['id' => $row['id'], 'username' => $row['username'], 'full_name' => $row['full_name'], 'avatar' => $avatar]));
  }
 });
} catch (Throwable $exception) {
 foreach ($created as $path) { Illuminate\Support\Facades\Storage::disk('public')->delete($path); }
 throw $exception;
}
echo 'Imported '.count($customers).' customers and '.count($users).' directory users. The old SQLite file was opened read-only.'.PHP_EOL;
if ($missing) { echo $missing." old avatar files were unavailable; those records use placeholders.\n"; }
echo "Existing registered login accounts were preserved. Register a Breeze login separately from POS directory usernames.\n";
