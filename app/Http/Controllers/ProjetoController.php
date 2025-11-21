<?php

namespace App\Http\Controllers;

use App\Models\Projeto;
use App\Models\User;
use App\Models\Contrato;
use App\Models\ProjetoStatusHistorico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjetoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projetos = Projeto::with(['responsavel', 'atividades', 'fotos'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('diario-obras.projetos.index', compact('projetos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $usuarios = User::where('approval_status', 'approved')->get();
        $contratos = Contrato::ativo()->orderBy('numero')->get();

        // Preparar dados dos contratos com valor usado
        $contratosComValorUsado = $contratos->map(function($contrato) {
            $valorUsado = Projeto::where('contrato_id', $contrato->id)
                ->sum('valor_total_projeto');
            return [
                'id' => $contrato->id,
                'valor_total' => $contrato->valor_total,
                'valor_usado' => $valorUsado
            ];
        });

        return view('diario-obras.projetos.create', compact('usuarios', 'contratos', 'contratosComValorUsado'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'endereco' => 'required|string|max:255',
            'complemento' => 'nullable|string|max:255',
            'bairro' => 'nullable|string|max:255',
            'cidade' => 'required|string|max:255',
            'estado' => 'required|string|max:2',
            'cep' => 'nullable|string|max:10',
            'cliente' => 'required|string|max:255',
            'contrato' => 'nullable|string|max:255',
            'contrato_id' => 'nullable|exists:contratos,id',
            'valor_total' => 'nullable|numeric|min:0',
            'valor_total_projeto' => 'nullable|numeric|min:0',
            'data_inicio' => 'required|date',
            'data_fim_prevista' => 'nullable|date|after:data_inicio',
            'status' => 'required|in:planejamento,em_andamento,pausado,concluido,cancelado',
            'prioridade' => 'required|in:baixa,media,alta,urgente',
            'responsavel_id' => 'required|exists:users,id',
            'observacoes' => 'nullable|string'
        ]);

        $data = $request->all();

        // Se um contrato_id foi selecionado, buscar o valor do contrato
        if ($request->filled('contrato_id')) {
            $contrato = Contrato::find($request->contrato_id);
            if ($contrato) {
                // Preencher valor_total com o valor do contrato (readonly)
                $data['valor_total'] = $contrato->valor_total;
                // Atualizar campo contrato (número) para exibição
                $data['contrato'] = $contrato->numero;
            }
        }

        // Preencher automaticamente data_fim_real se o projeto já for criado como concluído
        $statusInicial = $request->input('status');
        if ($statusInicial === 'concluido' && empty($data['data_fim_real'])) {
            $data['data_fim_real'] = now()->format('Y-m-d');
        }

        $projeto = Projeto::create([
            ...$data,
            'created_by' => Auth::id()
        ]);

        // Registrar histórico inicial do status
        ProjetoStatusHistorico::create([
            'projeto_id' => $projeto->id,
            'status_anterior' => null,
            'status_novo' => $statusInicial,
            'data_fim_real_anterior' => null,
            'data_fim_real_nova' => $projeto->data_fim_real,
            'usuario_id' => Auth::id(),
            'observacoes' => 'Projeto criado',
        ]);

        return redirect()->route('diario-obras.projetos.show', $projeto)
            ->with('success', 'Projeto criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Projeto $projeto)
    {
        $projeto->load([
            'responsavel',
            'criadoPor',
            'contratoRelacionamento',
            'historicoStatus.usuario',
            'atividades' => function($query) {
                $query->orderBy('data_atividade', 'desc');
            },
            'equipe' => function($query) {
                $query->orderBy('data_trabalho', 'desc');
            },
            'materiais' => function($query) {
                $query->orderBy('data_movimento', 'desc');
            },
            'fotos' => function($query) {
                $query->orderBy('data_captura', 'desc');
            },
            'empresas'
        ]);

        return view('diario-obras.projetos.show', compact('projeto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Projeto $projeto)
    {
        $usuarios = User::where('approval_status', 'approved')->get();
        $contratos = Contrato::ativo()->orderBy('numero')->get();

        // Calcular valor usado por outros projetos do mesmo contrato
        $valorUsadoOutrosProjetos = 0;
        if ($projeto->contrato_id) {
            $valorUsadoOutrosProjetos = Projeto::where('contrato_id', $projeto->contrato_id)
                ->where('id', '!=', $projeto->id)
                ->sum('valor_total_projeto');
        }

        return view('diario-obras.projetos.edit', compact('projeto', 'usuarios', 'contratos', 'valorUsadoOutrosProjetos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Projeto $projeto)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'endereco' => 'required|string|max:255',
            'complemento' => 'nullable|string|max:255',
            'bairro' => 'nullable|string|max:255',
            'cidade' => 'required|string|max:255',
            'estado' => 'required|string|max:2',
            'cep' => 'nullable|string|max:10',
            'cliente' => 'required|string|max:255',
            'contrato' => 'nullable|string|max:255',
            'contrato_id' => 'nullable|exists:contratos,id',
            'valor_total' => 'nullable|numeric|min:0',
            'valor_total_projeto' => 'nullable|numeric|min:0',
            'data_inicio' => 'required|date',
            'data_fim_prevista' => 'nullable|date|after:data_inicio',
            'data_fim_real' => 'nullable|date|after:data_inicio',
            'status' => 'required|in:planejamento,em_andamento,pausado,concluido,cancelado',
            'prioridade' => 'required|in:baixa,media,alta,urgente',
            'responsavel_id' => 'required|exists:users,id',
            'observacoes' => 'nullable|string'
        ]);

        $data = $request->all();

        // Se um contrato_id foi selecionado, buscar o valor do contrato
        if ($request->filled('contrato_id')) {
            $contrato = Contrato::find($request->contrato_id);
            if ($contrato) {
                // Preencher valor_total com o valor do contrato (readonly)
                $data['valor_total'] = $contrato->valor_total;
                // Atualizar campo contrato (número) para exibição
                $data['contrato'] = $contrato->numero;
            }
        }

        // Preencher automaticamente data_fim_real quando status mudar para "concluido"
        $statusAnterior = $projeto->status;
        $novoStatus = $request->input('status');
        $dataFimRealAnterior = $projeto->data_fim_real;

        if ($novoStatus === 'concluido' && $statusAnterior !== 'concluido') {
            // Se está sendo marcado como concluído e ainda não tem data de conclusão, preencher com hoje
            if (empty($data['data_fim_real'])) {
                $data['data_fim_real'] = now()->format('Y-m-d');
            }
        } elseif ($novoStatus !== 'concluido' && $statusAnterior === 'concluido') {
            // Se está saindo do status "concluido", limpar a data de conclusão real
            $data['data_fim_real'] = null;
        }

        $projeto->update($data);

        // Registrar histórico se o status mudou
        if ($statusAnterior !== $novoStatus) {
            ProjetoStatusHistorico::create([
                'projeto_id' => $projeto->id,
                'status_anterior' => $statusAnterior,
                'status_novo' => $novoStatus,
                'data_fim_real_anterior' => $dataFimRealAnterior,
                'data_fim_real_nova' => $projeto->fresh()->data_fim_real,
                'usuario_id' => Auth::id(),
                'observacoes' => $request->input('observacoes_status') ?? null,
            ]);
        }

        return redirect()->route('diario-obras.projetos.show', $projeto)
            ->with('success', 'Projeto atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Projeto $projeto)
    {
        $projeto->delete();

        return redirect()->route('diario-obras.projetos.index')
            ->with('success', 'Projeto excluído com sucesso!');
    }
}
