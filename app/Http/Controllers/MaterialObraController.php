<?php

namespace App\Http\Controllers;

use App\Models\MaterialObra;
use App\Models\Projeto;
use App\Models\AtividadeObra;
use App\Models\User;
use Illuminate\Http\Request;

class MaterialObraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $materiais = MaterialObra::with(['projeto', 'atividade', 'responsavel'])
            ->latest('data_movimento')
            ->paginate(15);

        return view('diario-obras.materiais.index', compact('materiais'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $projetos = Projeto::ativos()->get();
        $atividades = AtividadeObra::where('status', '!=', 'concluido')->get();
        $usuarios = User::where('profile', '!=', 'pending')->get();

        return view('diario-obras.materiais.create', compact('projetos', 'atividades', 'usuarios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'projeto_id' => 'required|exists:projetos,id',
            'atividade_id' => 'nullable|exists:atividade_obras,id',
            'nome_material' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'unidade_medida' => 'required|string|max:50',
            'quantidade' => 'required|numeric|min:0',
            'valor_unitario' => 'nullable|numeric|min:0',
            'tipo_movimento' => 'required|in:entrada,saida,transferencia',
            'data_movimento' => 'required|date',
            'fornecedor' => 'nullable|string|max:255',
            'nota_fiscal' => 'nullable|string|max:255',
            'responsavel_id' => 'required|exists:users,id',
            // Campos de estoque
            'estoque_atual' => 'nullable|numeric|min:0',
            'estoque_minimo' => 'nullable|numeric|min:0',
            'estoque_maximo' => 'nullable|numeric|min:0',
            'fornecedor_preferido' => 'nullable|string|max:255',
            'dias_para_reposicao' => 'nullable|integer|min:0',
            'prioridade' => 'nullable|in:baixa,media,alta',
            'alertar_baixo_estoque' => 'nullable|boolean',
        ]);

        $valorTotal = $request->quantidade * ($request->valor_unitario ?? 0);

        $material = MaterialObra::create([
            'projeto_id' => $request->projeto_id,
            'atividade_id' => $request->atividade_id,
            'nome_material' => $request->nome_material,
            'tipo' => $request->tipo,
            'descricao' => $request->descricao,
            'unidade_medida' => $request->unidade_medida,
            'quantidade' => $request->quantidade,
            'estoque_atual' => $request->estoque_atual ?? 0,
            'estoque_minimo' => $request->estoque_minimo ?? 0,
            'estoque_maximo' => $request->estoque_maximo ?? 0,
            'alertar_baixo_estoque' => $request->has('alertar_baixo_estoque'),
            'valor_unitario' => $request->valor_unitario,
            'valor_total' => $valorTotal,
            'tipo_movimento' => $request->tipo_movimento,
            'data_movimento' => $request->data_movimento,
            'fornecedor' => $request->fornecedor,
            'fornecedor_preferido' => $request->fornecedor_preferido,
            'nota_fiscal' => $request->nota_fiscal,
            'dias_para_reposicao' => $request->dias_para_reposicao,
            'prioridade' => $request->prioridade ?? 'media',
            'observacoes' => $request->observacoes,
            'responsavel_id' => $request->responsavel_id,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('diario-obras.materiais.index')
            ->with('success', 'Material registrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(MaterialObra $material)
    {
        $material->load(['projeto', 'atividade', 'responsavel']);

        return view('diario-obras.materiais.show', compact('material'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MaterialObra $material)
    {
        $projetos = Projeto::ativos()->get();
        $atividades = AtividadeObra::where('status', '!=', 'concluido')->get();
        $usuarios = User::where('profile', '!=', 'pending')->get();

        return view('diario-obras.materiais.edit', compact('material', 'projetos', 'atividades', 'usuarios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MaterialObra $material)
    {
        $request->validate([
            'projeto_id' => 'required|exists:projetos,id',
            'atividade_id' => 'nullable|exists:atividade_obras,id',
            'nome_material' => 'required|string|max:255',
            'tipo' => 'required|in:construcao,demolicao,reforma,manutencao,limpeza,seguranca,pintura,hidraulica,eletrica,acabamento,outros',
            'descricao' => 'nullable|string',
            'unidade_medida' => 'required|string|max:50',
            'quantidade' => 'required|numeric|min:0',
            'valor_unitario' => 'nullable|numeric|min:0',
            'tipo_movimento' => 'required|in:entrada,saida,transferencia',
            'data_movimento' => 'required|date',
            'fornecedor' => 'nullable|string|max:255',
            'nota_fiscal' => 'nullable|string|max:255',
            'responsavel_id' => 'required|exists:users,id',
            // Campos de estoque
            'estoque_atual' => 'nullable|numeric|min:0',
            'estoque_minimo' => 'nullable|numeric|min:0',
            'estoque_maximo' => 'nullable|numeric|min:0',
            'fornecedor_preferido' => 'nullable|string|max:255',
            'dias_para_reposicao' => 'nullable|integer|min:0',
            'prioridade' => 'nullable|in:baixa,media,alta',
            'alertar_baixo_estoque' => 'nullable|boolean',
        ]);

        $valorTotal = $request->quantidade * ($request->valor_unitario ?? 0);

        $material->update([
            'projeto_id' => $request->projeto_id,
            'atividade_id' => $request->atividade_id,
            'nome_material' => $request->nome_material,
            'tipo' => $request->tipo,
            'descricao' => $request->descricao,
            'unidade_medida' => $request->unidade_medida,
            'quantidade' => $request->quantidade,
            'estoque_atual' => $request->estoque_atual ?? $material->estoque_atual,
            'estoque_minimo' => $request->estoque_minimo ?? $material->estoque_minimo,
            'estoque_maximo' => $request->estoque_maximo ?? $material->estoque_maximo,
            'alertar_baixo_estoque' => $request->has('alertar_baixo_estoque'),
            'valor_unitario' => $request->valor_unitario,
            'valor_total' => $valorTotal,
            'tipo_movimento' => $request->tipo_movimento,
            'data_movimento' => $request->data_movimento,
            'fornecedor' => $request->fornecedor,
            'fornecedor_preferido' => $request->fornecedor_preferido,
            'nota_fiscal' => $request->nota_fiscal,
            'dias_para_reposicao' => $request->dias_para_reposicao,
            'prioridade' => $request->prioridade ?? $material->prioridade ?? 'media',
            'observacoes' => $request->observacoes,
            'responsavel_id' => $request->responsavel_id,
        ]);

        return redirect()->route('diario-obras.materiais.index')
            ->with('success', 'Material atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage (Soft Delete).
     */
    public function destroy(MaterialObra $material)
    {
        // Soft delete - não remove fisicamente, apenas marca como deletado
        $material->delete();

        return redirect()->route('diario-obras.materiais.index')
            ->with('success', 'Material excluído com sucesso! (Pode ser restaurado)');
    }

    /**
     * Materiais por projeto
     */
    public function porProjeto(Projeto $projeto)
    {
        $materiais = $projeto->materiais()
            ->with(['atividade', 'responsavel'])
            ->latest('data_movimento')
            ->paginate(15);

        return view('diario-obras.materiais.por-projeto', compact('materiais', 'projeto'));
    }

    /**
     * API: Buscar materiais por projeto para select
     */
    public function getByProjeto(Projeto $projeto)
    {
        $materiais = MaterialObra::where('projeto_id', $projeto->id)
            ->whereNull('atividade_id') // Apenas materiais em estoque (não vinculados a atividade)
            ->where('tipo_movimento', 'entrada')
            ->where('estoque_atual', '>', 0)
            ->get(['id', 'nome_material', 'tipo', 'unidade_medida', 'estoque_atual']);
        
        \Log::info('API Materiais - Projeto: ' . $projeto->id, ['total' => $materiais->count(), 'materiais' => $materiais->toArray()]);
        
        return response()->json($materiais);
    }
}