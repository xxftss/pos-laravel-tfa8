<?php
namespace Tests\Feature;
use App\Models\Customer;
use App\Models\User;
use App\Models\UserAccount;
use App\Services\MySqlExport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
class ExportTest extends TestCase
{
 use RefreshDatabase;
 public function test_private_export_preserves_pos_and_auth_records_but_omits_reset_tokens(): void {
  $login = User::factory()->create();
  Customer::create(['full_name' => "O'Neil \\ Customer", 'email' => 'oneil@example.test']);
  UserAccount::create(['username' => 'alex.admin', 'full_name' => 'POS Directory User']);
  DB::table('password_reset_tokens')->insert(['email' => $login->email, 'token' => 'NEVER_EXPORT_THIS_TOKEN', 'created_at' => now()]);
  $path = app(MySqlExport::class)->export(storage_path('framework/testing/export-test.sql'));
  try {
   $sql = file_get_contents($path);
   foreach (['users', 'customers', 'user_accounts', 'password_reset_tokens'] as $table) { $this->assertStringContainsString('CREATE TABLE `'.$table.'`', $sql); }
   $this->assertStringContainsString('CONVERT(0x'.bin2hex("O'Neil \\ Customer").' USING utf8mb4)', $sql);
   $this->assertStringContainsString('CONVERT(0x'.bin2hex($login->password).' USING utf8mb4)', $sql);
   $this->assertStringNotContainsString('NEVER_EXPORT_THIS_TOKEN', $sql);
   $this->assertStringNotContainsString('DROP TABLE', $sql);
  } finally { if (is_file($path)) { unlink($path); } }
 }
}
