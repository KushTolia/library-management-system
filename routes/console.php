<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:process-overdue-books')->dailyAt('15:44');

Schedule::command('app:send-due-soon-reminders')->dailyAt('14:01'); 

