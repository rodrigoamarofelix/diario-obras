<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Agendar comando de atualização de clima
        // A verificação de configuração será feita dentro do comando para evitar
        // acessar o banco durante o bootstrap do schedule
        $schedule->command('clima:atualizar-previsoes')
            ->hourly() // Executar a cada hora, o comando verifica se deve processar
            ->withoutOverlapping();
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
