<?php

namespace App\Console\Commands;

use App\Models\Projeto;
use App\Services\ClimaService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AtualizarPrevisoesClima extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clima:atualizar-previsoes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Atualiza previsões do tempo para todos os projetos ativos';

    protected ClimaService $climaService;

    public function __construct(ClimaService $climaService)
    {
        parent::__construct();
        $this->climaService = $climaService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🌤️  Iniciando atualização de previsões do tempo...');

        try {
            // Verificar se deve executar baseado na configuração
            $config = DB::table('configuracoes_clima')
                ->where('ativo', true)
                ->first();

            if (!$config) {
                $this->warn('Atualização automática desativada ou não configurada.');
                return 0;
            }

            // Verificar se deve executar baseado no tipo de atualização
            if ($config->tipo_atualizacao === 'manha_tarde' || $config->tipo_atualizacao === 'uma_vez_dia') {
                // Para horários específicos, verificar se está no horário correto
                $horaAtual = now()->format('H:i');
                $horaConfig = $config->hora_manha ? \Carbon\Carbon::parse($config->hora_manha)->format('H:i') : null;

                if ($config->tipo_atualizacao === 'manha_tarde') {
                    $horaTarde = $config->hora_tarde ? \Carbon\Carbon::parse($config->hora_tarde)->format('H:i') : null;
                    if ($horaAtual !== $horaConfig && $horaAtual !== $horaTarde) {
                        $this->info("Aguardando horário configurado. Próxima execução: {$horaConfig} ou {$horaTarde}");
                        return 0;
                    }
                } else {
                    if ($horaAtual !== $horaConfig) {
                        $this->info("Aguardando horário configurado. Próxima execução: {$horaConfig}");
                        return 0;
                    }
                }
            }

            // Buscar projetos ativos
            $projetos = Projeto::ativos()->get();

            if ($projetos->isEmpty()) {
                $this->warn('Nenhum projeto ativo encontrado.');
                return 0;
            }

            $this->info("Encontrados {$projetos->count()} projeto(s) ativo(s).");

            $sucesso = 0;
            $erros = 0;

            foreach ($projetos as $projeto) {
                try {
                    $this->line("Atualizando previsão para: {$projeto->nome} ({$projeto->cidade}/{$projeto->estado})");

                    // Buscar previsão para 7 dias
                    $previsoes = $this->climaService->buscarPrevisao(
                        $projeto->cidade,
                        $projeto->estado,
                        'BR',
                        7,
                        $projeto->id
                    );

                    // Verificar e criar alertas
                    $this->climaService->verificarAlertasClimaticos($projeto->id);

                    $sucesso++;
                    $this->info("✅ {$projeto->nome}: {$previsoes->count()} previsões atualizadas");
                } catch (\Exception $e) {
                    $erros++;
                    $this->error("❌ {$projeto->nome}: " . $e->getMessage());
                    Log::error("Erro ao atualizar previsão para projeto {$projeto->id}: " . $e->getMessage());
                }
            }

            // Atualizar timestamp da última execução
            DB::table('configuracoes_clima')
                ->where('id', 1)
                ->update(['ultima_execucao' => now()]);

            $this->info("\n✅ Atualização concluída!");
            $this->info("Sucesso: {$sucesso} | Erros: {$erros}");

            return 0;
        } catch (\Exception $e) {
            $this->error("Erro geral: " . $e->getMessage());
            Log::error("Erro ao executar atualização automática de previsões: " . $e->getMessage());
            return 1;
        }
    }
}
