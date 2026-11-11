<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Schedule::command('backup:run --only-db')->dailyAt('20:00');
Schedule::command('backup:clear')->dailyAt('20:05');

Schedule::command('support:close-expired')->everyTenMinutes()->withoutOverlapping()->onOneServer();
Schedule::command('support:send-close-reminders')->hourly()->withoutOverlapping()->onOneServer();
Schedule::command('support:escalate-unassigned')->everyThirtyMinutes()->withoutOverlapping()->onOneServer();
Schedule::command('support:unassigned-digest')->hourly()->withoutOverlapping()->onOneServer();
Schedule::command('support:release-orphans')->daily()->withoutOverlapping()->onOneServer();
