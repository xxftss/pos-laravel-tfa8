<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
class MySqlExport
{
 public function export(?string $destination = null): string {
  $sql = "-- PRIVATE TFA8 initial hosting export. Includes login password hashes.\n-- Import into a NEW EMPTY MySQL database. Do not publish.\nSET NAMES utf8mb4;\n\n";
  $sql .= "CREATE TABLE `users` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `name` VARCHAR(255) NOT NULL, `email` VARCHAR(255) NOT NULL UNIQUE, `email_verified_at` TIMESTAMP NULL, `password` VARCHAR(255) NOT NULL, `remember_token` VARCHAR(100) NULL, `created_at` TIMESTAMP NULL, `updated_at` TIMESTAMP NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n";
  $sql .= "CREATE TABLE `password_reset_tokens` (`email` VARCHAR(255) NOT NULL PRIMARY KEY, `token` VARCHAR(255) NOT NULL, `created_at` TIMESTAMP NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n";
  $sql .= "CREATE TABLE `customers` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `full_name` VARCHAR(255) NOT NULL, `email` VARCHAR(255) NOT NULL, `phone` VARCHAR(30) NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n";
  $sql .= "CREATE TABLE `user_accounts` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `username` VARCHAR(100) NOT NULL UNIQUE, `full_name` VARCHAR(255) NOT NULL, `avatar` VARCHAR(255) NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n\n";
  DB::transaction(function () use (&$sql) {
   foreach (['users', 'customers', 'user_accounts'] as $table) {
    $rows = DB::table($table)->orderBy('id')->get();
    if ($rows->isEmpty()) { continue; }
    $columns = array_keys((array) $rows->first()); $values = [];
    foreach ($rows as $row) {
     $fields = [];
     foreach ($columns as $column) {
      $value = $row->$column;
      if ($value === null) { $fields[] = 'NULL'; }
      elseif ($column === 'id') { $fields[] = (string) (int) $value; }
      elseif ((string) $value === '') { $fields[] = "''"; }
      else { $fields[] = 'CONVERT(0x'.bin2hex((string) $value).' USING utf8mb4)'; }
     }
     $values[] = '('.implode(', ', $fields).')';
    }
    $sql .= 'INSERT INTO `'.$table.'` (`'.implode('`, `', $columns).'`) VALUES'."\n".implode(",\n", $values).";\n\n";
   }
  });
  $path = $destination ?? database_path('exports/tfa8-private.sql');
  if (! is_dir(dirname($path)) && ! mkdir(dirname($path), 0700, true) && ! is_dir(dirname($path))) { throw new \RuntimeException('Cannot create export directory.'); }
  if (file_put_contents($path, $sql) === false) { throw new \RuntimeException('Cannot write MySQL export.'); }
  return $path;
 }
}
