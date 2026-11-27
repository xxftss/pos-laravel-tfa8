<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('app:export-mysql', function () {
 $path = app(App\Services\MySqlExport::class)->export();
 $this->info('Private MySQL export: '.$path);
 $this->warn('Contains login-account password hashes. Import privately into a NEW EMPTY database; keep it out of GitHub/public.');
})->purpose('Export current POS and authentication records for initial hosting setup');
