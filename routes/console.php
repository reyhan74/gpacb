<?php

use App\Http\Controllers\BackupController;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('gpa:backup', function () {
    $path = app(BackupController::class)->createBackup();
    $this->info('Backup dibuat: ' . basename($path));
})->purpose('Membuat backup database dan file GPA');
