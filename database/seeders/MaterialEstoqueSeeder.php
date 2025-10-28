<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MaterialObra;
use App\Models\Projeto;
use App\Models\User;
use Carbon\Carbon;

class MaterialEstoqueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buscar primeiro projeto
        $projeto = Projeto::first();
        
        // Buscar primeiro usuário
        $usuario = User::first();
        
        if (!$projeto || !$usuario) {
            $this->command->error('É necessário ter pelo menos um projeto e um usuário cadastrado!');
            return;
        }

        $materiais = [
            [
                // Material 1: Cimento - Entrada com estoque completo
                'projeto_id' => $projeto->id,
                'atividade_id' => null,
                'nome_material' => 'Cimento Portland CP II-E-32',
                'descricao' => 'Cimento Portland para concreto estrutural. Resistência 32MPa.',
                'unidade_medida' => 'sacas',
                'quantidade' => 100,
                'estoque_atual' => 100,
                'estoque_minimo' => 20,
                'estoque_maximo' => 150,
                'alertar_baixo_estoque' => true,
                'valor_unitario' => 32.50,
                'valor_total' => 3250.00,
                'tipo_movimento' => 'entrada',
                'data_movimento' => now()->subDays(5),
                'fornecedor' => 'Votorantim Cimentos',
                'fornecedor_preferido' => 'Votorantim Cimentos',
                'nota_fiscal' => 'NF-2025-001234',
                'numero_lote' => 'LOTE-2025-10-CPII',
                'data_validade' => now()->addMonths(12)->format('Y-m-d'),
                'custo_medio' => 32.50,
                'dias_para_reposicao' => 7,
                'prioridade' => 'alta',
                'observacoes' => 'Estoque inicial do projeto. Armazenar em local seco.',
                'responsavel_id' => $usuario->id,
                'created_by' => $usuario->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                // Material 2: Ferro - Entrada com estoque médio
                'projeto_id' => $projeto->id,
                'atividade_id' => null,
                'nome_material' => 'Ferro CA-50 - 6.3mm',
                'descricao' => 'Barras de aço CA-50 de 6.3mm para estrutura. Comprimento de 12 metros.',
                'unidade_medida' => 'barras',
                'quantidade' => 500,
                'estoque_atual' => 500,
                'estoque_minimo' => 100,
                'estoque_maximo' => 800,
                'alertar_baixo_estoque' => true,
                'valor_unitario' => 18.90,
                'valor_total' => 9450.00,
                'tipo_movimento' => 'entrada',
                'data_movimento' => now()->subDays(7),
                'fornecedor' => 'Gerdau',
                'fornecedor_preferido' => 'Gerdau',
                'nota_fiscal' => 'NF-2025-005678',
                'numero_lote' => 'LOTE-2025-10-FERRO',
                'data_validade' => null,
                'custo_medio' => 18.90,
                'dias_para_reposicao' => 10,
                'prioridade' => 'alta',
                'observacoes' => 'Armazenar em local coberto para evitar oxidação. Verificar bitolas semanalmente.',
                'responsavel_id' => $usuario->id,
                'created_by' => $usuario->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                // Material 3: Areia - Entrada com estoque baixo (para teste de alertas)
                'projeto_id' => $projeto->id,
                'atividade_id' => null,
                'nome_material' => 'Areia Média Fina',
                'descricao' => 'Areia média para concreto e argamassa. Granulometria adequada para mistura.',
                'unidade_medida' => 'm³',
                'quantidade' => 50,
                'estoque_atual' => 8,  // ABAIXO DO MÍNIMO! Vai gerar alerta
                'estoque_minimo' => 15,
                'estoque_maximo' => 60,
                'alertar_baixo_estoque' => true,
                'valor_unitario' => 125.00,
                'valor_total' => 6250.00,
                'tipo_movimento' => 'entrada',
                'data_movimento' => now()->subDays(15),
                'fornecedor' => 'Cascalho e Pedras Ltda',
                'fornecedor_preferido' => 'Cascalho e Pedras Ltda',
                'nota_fiscal' => 'NF-2025-009876',
                'numero_lote' => 'LOTE-2025-10-AREIA',
                'data_validade' => null,
                'custo_medio' => 125.00,
                'dias_para_reposicao' => 5,
                'prioridade' => 'media',
                'observacoes' => 'Estoque crítico! Necessário reposição urgente. Armazenar em local seco e coberto.',
                'responsavel_id' => $usuario->id,
                'created_by' => $usuario->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($materiais as $material) {
            MaterialObra::create($material);
        }

        $this->command->info('✅ 3 materiais de exemplo criados com sucesso!');
        $this->command->info('📦 Material 1: Cimento (Estoque OK)');
        $this->command->info('📦 Material 2: Ferro (Estoque OK)');
        $this->command->info('🔴 Material 3: Areia (Estoque BAIXO - vai gerar alerta)');
    }
}

