<?php

use Illuminate\Support\Facades\Schedule;

// Jalankan pengecekan tenggat setiap hari jam 8 pagi
Schedule::command('compliance:check-deadlines')->dailyAt('08:00');