<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('site:backup')->dailyAt('02:00');
