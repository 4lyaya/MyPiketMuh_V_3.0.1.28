<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        \App\Console\Commands\BackupAllData::class,
        \App\Console\Commands\CreateUserCommand::class,
        \App\Console\Commands\InspectUserCommand::class,
        \App\Console\Commands\DeleteUserCommand::class,
        \App\Console\Commands\ProjectSetupCommand::class,
        \App\Console\Commands\ProjectServeCommand::class,
        \App\Console\Commands\ProjectDoctorCommand::class,
        \App\Console\Commands\MakeModuleCommand::class,
        \App\Console\Commands\DeleteModuleCommand::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
