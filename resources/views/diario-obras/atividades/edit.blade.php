@extends('layouts.admin')

@section('title', 'Editar Atividade - Diário de Obras')

@section('content')
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-edit text-warning"></i>
                        Editar Atividade
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('diario-obras.dashboard') }}">Diário de Obras</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('diario-obras.atividades.index') }}">Atividades</a></li>
                        <li class="breadcrumb-item active">Editar</li>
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
                                <i class="fas fa-tasks text-primary"></i>
                                Editar Atividade: {{ $atividade->titulo }}
                            </h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('diario-obras.atividades.update', $atividade) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="projeto_id">Projeto *</label>
                                            <select class="form-control @error('projeto_id') is-invalid @enderror" id="projeto_id" name="projeto_id" required>
                                                <option value="">Selecione um projeto</option>
                                                @foreach($projetos as $projeto)
                                                    <option value="{{ $projeto->id }}" {{ old('projeto_id', $atividade->projeto_id) == $projeto->id ? 'selected' : '' }}>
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
                                            <label for="data_atividade">Data da Atividade *</label>
                                            <input type="date" class="form-control @error('data_atividade') is-invalid @enderror"
                                                   id="data_atividade" name="data_atividade"
                                                   value="{{ old('data_atividade', $atividade->data_atividade->format('Y-m-d')) }}" required>
                                            @error('data_atividade')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="titulo">Título *</label>
                                            <input type="text" class="form-control @error('titulo') is-invalid @enderror"
                                                   id="titulo" name="titulo"
                                                   value="{{ old('titulo', $atividade->titulo) }}" required>
                                            @error('titulo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="tipo">Tipo *</label>
                                            <select class="form-control @error('tipo') is-invalid @enderror" id="tipo" name="tipo" required>
                                                <option value="">Selecione o tipo</option>
                                                <option value="construcao" {{ old('tipo', $atividade->tipo) == 'construcao' ? 'selected' : '' }}>Construção</option>
                                                <option value="demolicao" {{ old('tipo', $atividade->tipo) == 'demolicao' ? 'selected' : '' }}>Demolição</option>
                                                <option value="reforma" {{ old('tipo', $atividade->tipo) == 'reforma' ? 'selected' : '' }}>Reforma</option>
                                                <option value="manutencao" {{ old('tipo', $atividade->tipo) == 'manutencao' ? 'selected' : '' }}>Manutenção</option>
                                                <option value="limpeza" {{ old('tipo', $atividade->tipo) == 'limpeza' ? 'selected' : '' }}>Limpeza</option>
                                                <option value="seguranca" {{ old('tipo', $atividade->tipo) == 'seguranca' ? 'selected' : '' }}>Segurança</option>
                                                <option value="pintura" {{ old('tipo', $atividade->tipo) == 'pintura' ? 'selected' : '' }}>Pintura</option>
                                                <option value="hidraulica" {{ old('tipo', $atividade->tipo) == 'hidraulica' ? 'selected' : '' }}>Hidráulica</option>
                                                <option value="eletrica" {{ old('tipo', $atividade->tipo) == 'eletrica' ? 'selected' : '' }}>Elétrica</option>
                                                <option value="acabamento" {{ old('tipo', $atividade->tipo) == 'acabamento' ? 'selected' : '' }}>Acabamento</option>
                                                <option value="outros" {{ old('tipo', $atividade->tipo) == 'outros' ? 'selected' : '' }}>Outros</option>
                                            </select>
                                            @error('tipo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="descricao">Descrição *</label>
                                    <textarea class="form-control @error('descricao') is-invalid @enderror"
                                              id="descricao" name="descricao" rows="4" required>{{ old('descricao', $atividade->descricao) }}</textarea>
                                    @error('descricao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="status">Status *</label>
                                            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                                <option value="planejado" {{ old('status', $atividade->status) == 'planejado' ? 'selected' : '' }}>Planejado</option>
                                                <option value="em_andamento" {{ old('status', $atividade->status) == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                                                <option value="concluido" {{ old('status', $atividade->status) == 'concluido' ? 'selected' : '' }}>Concluído</option>
                                                <option value="cancelado" {{ old('status', $atividade->status) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="hora_inicio">Hora de Início</label>
                                            <input type="time" class="form-control @error('hora_inicio') is-invalid @enderror"
                                                   id="hora_inicio" name="hora_inicio"
                                                   value="{{ old('hora_inicio', $atividade->hora_inicio ? (is_object($atividade->hora_inicio) ? $atividade->hora_inicio->format('H:i') : $atividade->hora_inicio) : '') }}">
                                            @error('hora_inicio')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="hora_fim">Hora de Fim</label>
                                            <input type="time" class="form-control @error('hora_fim') is-invalid @enderror"
                                                   id="hora_fim" name="hora_fim"
                                                   value="{{ old('hora_fim', $atividade->hora_fim ? (is_object($atividade->hora_fim) ? $atividade->hora_fim->format('H:i') : $atividade->hora_fim) : '') }}">
                                            @error('hora_fim')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="responsavel_id">Responsável *</label>
                                    <select class="form-control @error('responsavel_id') is-invalid @enderror" id="responsavel_id" name="responsavel_id" required>
                                        <option value="">Selecione o responsável</option>
                                        @foreach($pessoas as $pessoa)
                                            <option value="{{ $pessoa->id }}" {{ old('responsavel_id', $atividade->responsavel_id) == $pessoa->id ? 'selected' : '' }}>
                                                {{ $pessoa->nome }}
                                                @if($pessoa->funcao)
                                                    - {{ $pessoa->funcao->nome }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('responsavel_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Seção de Materiais -->
                                <div class="card card-info mt-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-boxes"></i>
                                            Materiais que serão utilizados nesta atividade
                                        </h5>
                                        <small class="form-text text-muted">Será consumido automaticamente do estoque ao concluir a atividade</small>
                                    </div>
                                    <div class="card-body">
                                        <div id="materiais-container">
                                            @if($atividade->materiais->count() > 0)
                                                @foreach($atividade->materiais as $index => $material)
                                                    <div class="row mb-2 material-item">
                                                        <div class="col-md-6">
                                                            <input type="text" class="form-control" name="materiais[{{ $index }}][nome]" value="{{ $material->nome_material }}">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="number" class="form-control" name="materiais[{{ $index }}][quantidade]" value="{{ $material->quantidade }}" min="0" step="0.001">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input type="text" class="form-control" name="materiais[{{ $index }}][unidade]" value="{{ $material->unidade_medida }}">
                                                        </div>
                                                        <div class="col-md-1">
                                                            <button type="button" class="btn btn-danger btn-block remover-material">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="row mb-2 material-item">
                                                    <div class="col-md-6">
                                                        <input type="text" class="form-control" name="materiais[0][nome]" placeholder="Nome do material">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input type="number" class="form-control" name="materiais[0][quantidade]" placeholder="Quantidade" min="0" step="0.001">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text" class="form-control" name="materiais[0][unidade]" placeholder="Unidade">
                                                    </div>
                                                    <div class="col-md-1">
                                                        <button type="button" class="btn btn-danger btn-block remover-material" disabled>
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        <button type="button" class="btn btn-sm btn-success" id="adicionar-material">
                                            <i class="fas fa-plus"></i> Adicionar Material
                                        </button>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="observacoes">Observações</label>
                                    <textarea class="form-control @error('observacoes') is-invalid @enderror"
                                              id="observacoes" name="observacoes" rows="3">{{ old('observacoes', $atividade->observacoes) }}</textarea>
                                    @error('observacoes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-save"></i>
                                        Atualizar Atividade
                                    </button>
                                    <a href="{{ route('diario-obras.atividades.show', $atividade) }}" class="btn btn-secondary">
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

@push('scripts')
<script>
    let materialIndex = {{ $atividade->materiais->count() ?? 1 }};

    document.getElementById('adicionar-material').addEventListener('click', function() {
        const container = document.getElementById('materiais-container');
        const novaLinha = document.createElement('div');
        novaLinha.className = 'row mb-2 material-item';
        novaLinha.innerHTML = `
            <div class="col-md-6">
                <input type="text" class="form-control" name="materiais[${materialIndex}][nome]" placeholder="Nome do material">
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control" name="materiais[${materialIndex}][quantidade]" placeholder="Quantidade" min="0" step="0.001">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="materiais[${materialIndex}][unidade]" placeholder="Unidade">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-block remover-material">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(novaLinha);
        materialIndex++;

        atualizarBotoesRemover();
    });

    function atualizarBotoesRemover() {
        const botoes = document.querySelectorAll('.remover-material');
        const itens = document.querySelectorAll('.material-item');

        botoes.forEach((botao, index) => {
            if (itens.length > 1) {
                botao.disabled = false;
                botao.onclick = function() {
                    this.closest('.material-item').remove();
                    atualizarBotoesRemover();
                };
            } else {
                botao.disabled = true;
            }
        });
    }

    atualizarBotoesRemover();
</script>
@endpush
@endsection

