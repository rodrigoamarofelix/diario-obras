@extends('layouts.admin')

@section('title', 'Registrar Material - Diário de Obras')

@section('content')
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-plus text-info"></i>
                        Registrar Material
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('diario-obras.dashboard') }}">Diário de Obras</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('diario-obras.materiais.index') }}">Materiais</a></li>
                        <li class="breadcrumb-item active">Registrar</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-boxes text-primary"></i>
                                Dados do Material
                            </h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('diario-obras.materiais.store') }}" method="POST">
                                @csrf

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="projeto_id">Projeto *</label>
                                            <select class="form-control @error('projeto_id') is-invalid @enderror" id="projeto_id" name="projeto_id" required>
                                                <option value="">Selecione um projeto</option>
                                                @foreach($projetos as $projeto)
                                                    <option value="{{ $projeto->id }}" {{ old('projeto_id') == $projeto->id ? 'selected' : '' }}>
                                                        {{ $projeto->nome }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('projeto_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tipo_movimento">Tipo de Movimento *</label>
                                            <select class="form-control @error('tipo_movimento') is-invalid @enderror" id="tipo_movimento" name="tipo_movimento" required>
                                                <option value="">Selecione o tipo</option>
                                                <option value="entrada" {{ old('tipo_movimento') == 'entrada' ? 'selected' : '' }}>Entrada</option>
                                                <option value="saida" {{ old('tipo_movimento') == 'saida' ? 'selected' : '' }}>Saída</option>
                                                <option value="transferencia" {{ old('tipo_movimento') == 'transferencia' ? 'selected' : '' }}>Transferência</option>
                                            </select>
                                            @error('tipo_movimento')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nome_material">Nome do Material *</label>
                                            <input type="text" class="form-control @error('nome_material') is-invalid @enderror"
                                                   id="nome_material" name="nome_material"
                                                   value="{{ old('nome_material') }}"
                                                   placeholder="Ex: Cimento, Tijolos, Ferro..." required>
                                            @error('nome_material')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tipo">Tipo/Categoria *</label>
                                            <select class="form-control @error('tipo') is-invalid @enderror" id="tipo" name="tipo" required>
                                                <option value="">Selecione o tipo</option>
                                                <option value="construcao" {{ old('tipo') == 'construcao' ? 'selected' : '' }}>Construção</option>
                                                <option value="demolicao" {{ old('tipo') == 'demolicao' ? 'selected' : '' }}>Demolição</option>
                                                <option value="reforma" {{ old('tipo') == 'reforma' ? 'selected' : '' }}>Reforma</option>
                                                <option value="manutencao" {{ old('tipo') == 'manutencao' ? 'selected' : '' }}>Manutenção</option>
                                                <option value="limpeza" {{ old('tipo') == 'limpeza' ? 'selected' : '' }}>Limpeza</option>
                                                <option value="seguranca" {{ old('tipo') == 'seguranca' ? 'selected' : '' }}>Segurança</option>
                                                <option value="pintura" {{ old('tipo') == 'pintura' ? 'selected' : '' }}>Pintura</option>
                                                <option value="hidraulica" {{ old('tipo') == 'hidraulica' ? 'selected' : '' }}>Hidráulica</option>
                                                <option value="eletrica" {{ old('tipo') == 'eletrica' ? 'selected' : '' }}>Elétrica</option>
                                                <option value="acabamento" {{ old('tipo') == 'acabamento' ? 'selected' : '' }}>Acabamento</option>
                                                <option value="outros" {{ old('tipo') == 'outros' ? 'selected' : '' }}>Outros</option>
                                            </select>
                                            @error('tipo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="unidade_medida">Unidade de Medida *</label>
                                            <input type="text" class="form-control @error('unidade_medida') is-invalid @enderror"
                                                   id="unidade_medida" name="unidade_medida"
                                                   value="{{ old('unidade_medida') }}"
                                                   placeholder="Ex: kg, m², unidades..." required>
                                            @error('unidade_medida')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="descricao">Descrição</label>
                                    <textarea class="form-control @error('descricao') is-invalid @enderror"
                                              id="descricao" name="descricao" rows="3"
                                              placeholder="Descrição detalhada do material...">{{ old('descricao') }}</textarea>
                                    @error('descricao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="quantidade">Quantidade *</label>
                                            <input type="number" class="form-control @error('quantidade') is-invalid @enderror"
                                                   id="quantidade" name="quantidade"
                                                   value="{{ old('quantidade') }}"
                                                   min="0" step="0.001" required>
                                            @error('quantidade')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="valor_unitario">Valor Unitário (R$)</label>
                                            <input type="number" class="form-control @error('valor_unitario') is-invalid @enderror"
                                                   id="valor_unitario" name="valor_unitario"
                                                   value="{{ old('valor_unitario') }}"
                                                   min="0" step="0.01">
                                            @error('valor_unitario')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="data_movimento">Data do Movimento *</label>
                                            <input type="date" class="form-control @error('data_movimento') is-invalid @enderror"
                                                   id="data_movimento" name="data_movimento"
                                                   value="{{ old('data_movimento', now()->format('Y-m-d')) }}" required>
                                            @error('data_movimento')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="fornecedor">Fornecedor</label>
                                            <input type="text" class="form-control @error('fornecedor') is-invalid @enderror"
                                                   id="fornecedor" name="fornecedor"
                                                   value="{{ old('fornecedor') }}"
                                                   placeholder="Nome do fornecedor">
                                            @error('fornecedor')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nota_fiscal">Nota Fiscal</label>
                                            <input type="text" class="form-control @error('nota_fiscal') is-invalid @enderror"
                                                   id="nota_fiscal" name="nota_fiscal"
                                                   value="{{ old('nota_fiscal') }}"
                                                   placeholder="Número da nota fiscal">
                                            @error('nota_fiscal')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="responsavel_id">Responsável *</label>
                                    <select class="form-control @error('responsavel_id') is-invalid @enderror" id="responsavel_id" name="responsavel_id" required>
                                        <option value="">Selecione o responsável</option>
                                        @foreach($usuarios as $usuario)
                                            <option value="{{ $usuario->id }}" {{ old('responsavel_id') == $usuario->id ? 'selected' : '' }}>
                                                {{ $usuario->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('responsavel_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Controle de Estoque -->
                                <div class="card card-primary mt-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-cubes"></i>
                                            Controle de Estoque
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="estoque_atual">Estoque Atual</label>
                                                    <input type="number" class="form-control @error('estoque_atual') is-invalid @enderror"
                                                           id="estoque_atual" name="estoque_atual"
                                                           value="{{ old('estoque_atual') }}"
                                                           min="0" step="0.001">
                                                    <small class="form-text text-muted">Quantidade atual em estoque</small>
                                                    @error('estoque_atual')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="estoque_minimo">Estoque Mínimo</label>
                                                    <input type="number" class="form-control @error('estoque_minimo') is-invalid @enderror"
                                                           id="estoque_minimo" name="estoque_minimo"
                                                           value="{{ old('estoque_minimo') }}"
                                                           min="0" step="0.001">
                                                    <small class="form-text text-muted">Alerta quando atingir</small>
                                                    @error('estoque_minimo')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="estoque_maximo">Estoque Máximo</label>
                                                    <input type="number" class="form-control @error('estoque_maximo') is-invalid @enderror"
                                                           id="estoque_maximo" name="estoque_maximo"
                                                           value="{{ old('estoque_maximo') }}"
                                                           min="0" step="0.001">
                                                    <small class="form-text text-muted">Capacidade máxima</small>
                                                    @error('estoque_maximo')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="fornecedor_preferido">Fornecedor Preferido</label>
                                                    <input type="text" class="form-control @error('fornecedor_preferido') is-invalid @enderror"
                                                           id="fornecedor_preferido" name="fornecedor_preferido"
                                                           value="{{ old('fornecedor_preferido') }}"
                                                           placeholder="Fornecedor preferido">
                                                    @error('fornecedor_preferido')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="dias_para_reposicao">Dias para Reposição</label>
                                                    <input type="number" class="form-control @error('dias_para_reposicao') is-invalid @enderror"
                                                           id="dias_para_reposicao" name="dias_para_reposicao"
                                                           value="{{ old('dias_para_reposicao') }}"
                                                           min="0" step="1">
                                                    <small class="form-text text-muted">Prazo de entrega</small>
                                                    @error('dias_para_reposicao')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="prioridade">Prioridade</label>
                                                    <select class="form-control @error('prioridade') is-invalid @enderror" id="prioridade" name="prioridade">
                                                        <option value="baixa" {{ old('prioridade') == 'baixa' ? 'selected' : '' }}>Baixa</option>
                                                        <option value="media" {{ old('prioridade', 'media') == 'media' ? 'selected' : '' }}>Média</option>
                                                        <option value="alta" {{ old('prioridade') == 'alta' ? 'selected' : '' }}>Alta</option>
                                                    </select>
                                                    @error('prioridade')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input @error('alertar_baixo_estoque') is-invalid @enderror"
                                                       id="alertar_baixo_estoque" name="alertar_baixo_estoque" value="1"
                                                       {{ old('alertar_baixo_estoque', true) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="alertar_baixo_estoque">
                                                    Alertar quando estoque estiver baixo
                                                </label>
                                                <small class="form-text text-muted">Receberá notificações quando estoque atingir o nível mínimo</small>
                                                @error('alertar_baixo_estoque')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="observacoes">Observações</label>
                                    <textarea class="form-control @error('observacoes') is-invalid @enderror"
                                              id="observacoes" name="observacoes" rows="3"
                                              placeholder="Observações adicionais...">{{ old('observacoes') }}</textarea>
                                    @error('observacoes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-info">
                                        <i class="fas fa-save"></i>
                                        Salvar Material
                                    </button>
                                    <a href="{{ route('diario-obras.materiais.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i>
                                        Voltar
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

