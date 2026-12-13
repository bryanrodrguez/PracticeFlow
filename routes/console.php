<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('practice:notify-unanswered-logbooks')->dailyAt('09:00');
