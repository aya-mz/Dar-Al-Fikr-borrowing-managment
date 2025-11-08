<?php

namespace App\Console;

use App\Jobs\not4day;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            Log::info("🧪 Schedule test executed at " . now());
        })->everyMinute();
        // $schedule->command('inspire')->hourly();
        $schedule->call(function () {
            Http::get('http://127.0.0.1:8000/api/editStatus');
        })->dailyAt('11:00');
        $schedule->call(function () {
            Http::get('http://127.0.0.1:8000/api/checkBookNot');
        })->dailyAt('12:52');
        $schedule->call(function () {
            Http::get('http://127.0.0.1:8000/api/checkCardNot');
        })->dailyAt('11:20');
        }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
