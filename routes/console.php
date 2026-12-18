<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Ad;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('lucky-draw:monthly')->dailyAt('23:55')->timezone(config('app.timezone'))->withoutOverlapping();
Schedule::call(fn () => Ad::expirePastDue())
    ->everyMinute()
    ->name('expire-tasks')
    ->withoutOverlapping();
