<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Schedule::command('backup:run --only-db')->dailyAt('20:00');
Schedule::command('backup:clear')->dailyAt('20:05');
