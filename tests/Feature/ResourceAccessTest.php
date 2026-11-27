<?php
namespace Tests\Feature;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use App\Models\Customer;
use App\Models\User;
use App\Models\UserAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
class ResourceAccessTest extends TestCase
{
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(); Storage::fake('public'); }
 public function test_home_and_about_are_public_without_exposing_directory_records(): void {
  $this->get('/')->assertOk()->assertViewHas('customerCount', null)->assertDontSee('Ana Reyes');
  $this->get('/about')->assertOk();
 }
 public function test_each_resource_has_all_seven_conventional_actions_with_auth_middleware(): void {
  foreach (['customers' => CustomerController::class, 'users' => UserController::class] as $resource => $controller) {
   foreach (['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'] as $method) {
    $route = Route::getRoutes()->getByName($resource.'.'.$method);
    $this->assertNotNull($route, $resource.'.'.$method);
    $this->assertSame($controller.'@'.$method, $route->getActionName());
    $this->assertContains('auth', $route->gatherMiddleware());
    $this->assertTrue(method_exists($controller, $method));
   }
   $this->assertContains('PUT', Route::getRoutes()->getByName($resource.'.update')->methods());
   $this->assertContains('PATCH', Route::getRoutes()->getByName($resource.'.update')->methods());
  }
 }
 public function test_guest_is_redirected_from_every_customer_and_user_read_page(): void {
  foreach (['customers', 'users'] as $resource) {
   foreach (['', '/create', '/1', '/1/edit'] as $suffix) { $this->get('/'.$resource.$suffix)->assertRedirect(route('login')); }
  }
 }
 public function test_guest_cannot_store_update_patch_or_delete_either_resource(): void {
  foreach (['customers', 'users'] as $resource) {
   $data = ['full_name' => 'Guest change', 'email' => 'guest@example.test', 'username' => 'guest.user'];
   $this->post('/'.$resource, $data)->assertRedirect(route('login'));
   $this->put('/'.$resource.'/1', $data)->assertRedirect(route('login'));
   $this->patch('/'.$resource.'/1', $data)->assertRedirect(route('login'));
   $this->delete('/'.$resource.'/1')->assertRedirect(route('login'));
  }
  $this->assertDatabaseCount('customers', 5); $this->assertDatabaseCount('user_accounts', 5);
  $this->assertDatabaseHas('customers', ['id' => 1, 'full_name' => 'Ana Reyes']);
  $this->assertDatabaseHas('user_accounts', ['id' => 1, 'username' => 'alex.admin']);
 }
 public function test_authenticated_user_can_open_all_resource_read_pages(): void {
  $this->actingAs(User::factory()->create());
  foreach (['customers', 'users'] as $resource) {
   foreach (['', '/create', '/1', '/1/edit'] as $suffix) { $this->get('/'.$resource.$suffix)->assertOk(); }
  }
  $this->get('/')->assertViewHas('customerCount', 5)->assertViewHas('userCount', 5);
 }
 public function test_registration_creates_a_login_without_creating_a_pos_directory_row(): void {
  $this->post('/register', ['name' => 'POS Administrator', 'email' => 'admin@example.test', 'password' => 'Classroom123!', 'password_confirmation' => 'Classroom123!'])->assertSessionHasNoErrors();
  $this->assertAuthenticated(); $this->assertDatabaseCount('users', 1); $this->assertDatabaseCount('user_accounts', 5);
  $this->get('/customers')->assertOk(); $this->get('/users')->assertOk();
 }
 public function test_delete_customer_uses_destroy_and_missing_record_returns_404(): void {
  $this->actingAs(User::factory()->create());
  $this->delete('/customers/1')->assertRedirect(route('customers.index'))->assertSessionHas('success');
  $this->assertDatabaseMissing('customers', ['id' => 1]);
  $this->get('/customers/1')->assertNotFound(); $this->get('/customers/1/edit')->assertNotFound();
 }
 public function test_delete_directory_user_keeps_the_login_account_and_removes_avatar(): void {
  $login = User::factory()->create(); $this->actingAs($login); $user = UserAccount::findOrFail(1);
  $this->put('/users/1', ['username' => $user->username, 'full_name' => $user->full_name, 'avatar' => UploadedFile::fake()->image('photo.png')])->assertSessionHasNoErrors();
  $path = $user->fresh()->avatar; Storage::disk('public')->assertExists($path);
  $this->delete('/users/1')->assertRedirect(route('users.index'));
  $this->assertDatabaseMissing('user_accounts', ['id' => 1]); Storage::disk('public')->assertMissing($path);
  $this->assertDatabaseHas('users', ['id' => $login->id]); $this->assertAuthenticatedAs($login);
 }
 public function test_avatar_endpoint_requires_login_and_becomes_inaccessible_after_logout(): void {
  $login = User::factory()->create(); $this->actingAs($login); $user = UserAccount::findOrFail(1);
  $this->put('/users/1', ['username' => $user->username, 'full_name' => $user->full_name, 'avatar' => UploadedFile::fake()->image('photo.png')])->assertSessionHasNoErrors();
  $url = route('avatars.show', ['filename' => basename($user->fresh()->avatar)]);
  $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png');
  $this->post('/logout');
  $this->get($url)->assertRedirect(route('login')); $this->get('/customers')->assertRedirect(route('login'));
 }
 public function test_protected_forms_include_csrf_and_edit_method_fields(): void {
  $this->actingAs(User::factory()->create());
  foreach (['customers', 'users'] as $resource) {
   $this->get('/'.$resource.'/create')->assertSee('name="_token"', false);
   $this->get('/'.$resource.'/1/edit')->assertSee('name="_method" value="PUT"', false)->assertSee('name="_token"', false);
   $this->get('/'.$resource)->assertSee('name="_method" value="DELETE"', false);
  }
 }
 public function test_patch_update_works_for_both_resource_controllers(): void {
  $this->actingAs(User::factory()->create());
  $this->patch('/customers/1', ['full_name' => 'Patched Customer', 'email' => 'patch@example.test'])->assertRedirect(route('customers.index'));
  $this->patch('/users/1', ['username' => 'patched.user', 'full_name' => 'Patched User'])->assertRedirect(route('users.index'));
  $this->assertDatabaseHas('customers', ['id' => 1, 'full_name' => 'Patched Customer']);
  $this->assertDatabaseHas('user_accounts', ['id' => 1, 'username' => 'patched.user']);
 }
 public function test_validation_errors_escape_submitted_html_in_forms(): void {
  $this->actingAs(User::factory()->create());
  $this->from('/customers/create')->post('/customers', ['full_name' => '<script>alert(1)</script>', 'email' => 'invalid'])->assertSessionHasErrors('email');
  $this->get('/customers/create')->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
 }
}
