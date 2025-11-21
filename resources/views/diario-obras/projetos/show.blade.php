@extends('layouts.admin')

@section('title', 'Detalhes do Projeto/Obra - Diário de Obras')

@section('content')
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-eye text-primary"></i>
                        Detalhes do Projeto/Obra
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('diario-obras.dashboard') }}">Diário de Obras</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('diario-obras.projetos.index') }}">Projetos/Obras</a></li>
                        <li class="breadcrumb-item active">Detalhes</li>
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
                                <i class="fas fa-building text-primary"></i>
                                {{ $projeto->nome }}
                            </h3>
                            <div class="card-tools">
                                <a href="{{ route('diario-obras.fotos.por-projeto', $projeto) }}" class="btn btn-info btn-sm mr-2">
                                    <i class="fas fa-images"></i>
                                    Fotos
                                </a>
                                <a href="{{ route('diario-obras.projetos.edit', $projeto) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                    Editar
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-striped">
                                        <tr>
                                            <td><strong>Nome:</strong></td>
                                            <td>{{ $projeto->nome }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Cliente:</strong></td>
                                            <td>{{ $projeto->cliente }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                <span class="badge badge-{{
                                                    $projeto->status == 'concluido' ? 'success' :
                                                    ($projeto->status == 'em_andamento' ? 'warning' :
                                                    ($projeto->status == 'planejamento' ? 'secondary' :
                                                    ($projeto->status == 'pausado' ? 'info' : 'danger')))
                                                }}">
                                                    {{ ucfirst(str_replace('_', ' ', $projeto->status)) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Prioridade:</strong></td>
                                            <td>
                                                <span class="badge badge-{{
                                                    $projeto->prioridade == 'urgente' ? 'danger' :
                                                    ($projeto->prioridade == 'alta' ? 'warning' :
                                                    ($projeto->prioridade == 'media' ? 'info' : 'secondary'))
                                                }}">
                                                    {{ ucfirst($projeto->prioridade) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Responsável:</strong></td>
                                            <td>{{ $projeto->responsavel->name ?? 'N/A' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-striped">
                                        <tr>
                                            <td><strong>Data de Início:</strong></td>
                                            <td>{{ $projeto->data_inicio->format('d/m/Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Data Prevista:</strong></td>
                                            <td>{{ $projeto->data_fim_prevista ? $projeto->data_fim_prevista->format('d/m/Y') : 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Data de Conclusão Real:</strong></td>
                                            <td>
                                                @if($projeto->data_fim_real)
                                                    {{ $projeto->data_fim_real->format('d/m/Y') }}
                                                @else
                                                    <span class="text-muted">Projeto ainda não concluído</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Valor Total do Projeto:</strong></td>
                                            <td>
                                                @if($projeto->valor_total_projeto)
                                                    R$ {{ number_format($projeto->valor_total_projeto, 2, ',', '.') }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Contrato:</strong></td>
                                            <td>{{ $projeto->contrato ?? 'N/A' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <h5><i class="fas fa-map-marker-alt"></i> Endereço</h5>
                                    <p class="text-muted">
                                        {{ $projeto->endereco }}<br>
                                        @if($projeto->complemento)
                                            {{ $projeto->complemento }}<br>
                                        @endif
                                        @if($projeto->bairro)
                                            {{ $projeto->bairro }}<br>
                                        @endif
                                        {{ $projeto->cidade }}/{{ $projeto->estado }}<br>
                                        @if($projeto->cep)
                                            CEP: {{ $projeto->cep }}
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h5><i class="fas fa-chart-line"></i> Progresso</h5>
                                    <div class="progress mb-2">
                                        <div class="progress-bar" role="progressbar" style="width: {{ $projeto->progresso }}%"
                                             aria-valuenow="{{ $projeto->progresso }}" aria-valuemin="0" aria-valuemax="100">
                                            {{ $projeto->progresso }}%
                                        </div>
                                    </div>
                                    @if($projeto->diasRestantes > 0)
                                        <small class="text-muted">{{ $projeto->diasRestantes }} dias restantes</small>
                                    @elseif($projeto->diasRestantes < 0)
                                        <small class="text-danger">{{ abs($projeto->diasRestantes) }} dias de atraso</small>
                                    @endif
                                </div>
                            </div>

                            @if($projeto->descricao)
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h5><i class="fas fa-align-left"></i> Descrição</h5>
                                    <p class="text-muted">{{ $projeto->descricao }}</p>
                                </div>
                            </div>
                            @endif

                            @if($projeto->observacoes)
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h5><i class="fas fa-sticky-note"></i> Observações</h5>
                                    <p class="text-muted">{{ $projeto->observacoes }}</p>
                                </div>
                            </div>
                            @endif

                            <!-- Empresas Relacionadas -->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h5><i class="fas fa-building"></i> Empresas Relacionadas ({{ $projeto->empresas->count() }})</h5>
                                    @if($projeto->empresas->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Empresa</th>
                                                        <th>Tipo de Participação</th>
                                                        <th>CNPJ</th>
                                                        <th>Contato</th>
                                                        <th>Ações</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($projeto->empresas as $empresa)
                                                    <tr>
                                                        <td>
                                                            <strong>{{ $empresa->nome }}</strong>
                                                            @if($empresa->razao_social)
                                                                <br><small class="text-muted">{{ $empresa->razao_social }}</small>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-info">
                                                                {{ ucfirst(str_replace('_', ' ', $empresa->pivot->tipo_participacao)) }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $empresa->cnpj_formatado }}</td>
                                                        <td>
                                                            @if($empresa->email)
                                                                <a href="mailto:{{ $empresa->email }}" class="text-primary">
                                                                    <i class="fas fa-envelope"></i> {{ $empresa->email }}
                                                                </a><br>
                                                            @endif
                                                            @if($empresa->whatsapp)
                                                                <a href="https://wa.me/55{{ preg_replace('/\D/', '', $empresa->whatsapp) }}"
                                                                   target="_blank" class="text-success">
                                                                    <i class="fab fa-whatsapp"></i> {{ $empresa->whatsapp_formatado }}
                                                                </a>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <a href="{{ route('empresas.show', $empresa) }}"
                                                                   class="btn btn-sm btn-primary" title="Ver empresa">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                                <a href="{{ route('empresas.edit', $empresa) }}"
                                                                   class="btn btn-sm btn-warning" title="Editar empresa">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i>
                                            Nenhuma empresa associada a este projeto.
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Contrato Relacionado -->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h5><i class="fas fa-file-contract"></i> Contrato Relacionado</h5>
                                    @if($projeto->contratoRelacionamento)
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <table class="table table-sm table-borderless mb-0">
                                                            <tr>
                                                                <td><strong>Número do Contrato:</strong></td>
                                                                <td>
                                                                    <a href="{{ route('contrato.show', $projeto->contratoRelacionamento) }}" class="text-primary">
                                                                        {{ $projeto->contratoRelacionamento->numero }}
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Descrição:</strong></td>
                                                                <td>{{ $projeto->contratoRelacionamento->descricao }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Valor do Contrato:</strong></td>
                                                                <td>
                                                                    @if($projeto->contratoRelacionamento->valor_total)
                                                                        <strong class="text-success">R$ {{ number_format($projeto->contratoRelacionamento->valor_total, 2, ',', '.') }}</strong>
                                                                    @else
                                                                        <span class="text-muted">N/A</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <table class="table table-sm table-borderless mb-0">
                                                            <tr>
                                                                <td><strong>Data de Início:</strong></td>
                                                                <td>
                                                                    @if($projeto->contratoRelacionamento->data_inicio)
                                                                        @php
                                                                            $dataInicio = $projeto->contratoRelacionamento->data_inicio;
                                                                            if (is_string($dataInicio)) {
                                                                                $dataInicio = \Carbon\Carbon::parse($dataInicio);
                                                                            }
                                                                        @endphp
                                                                        {{ $dataInicio->format('d/m/Y') }}
                                                                    @else
                                                                        N/A
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Data de Fim:</strong></td>
                                                                <td>
                                                                    @if($projeto->contratoRelacionamento->data_fim)
                                                                        @php
                                                                            $dataFim = $projeto->contratoRelacionamento->data_fim;
                                                                            if (is_string($dataFim)) {
                                                                                $dataFim = \Carbon\Carbon::parse($dataFim);
                                                                            }
                                                                        @endphp
                                                                        {{ $dataFim->format('d/m/Y') }}
                                                                    @else
                                                                        N/A
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><strong>Status:</strong></td>
                                                                <td>
                                                                    <span class="badge badge-{{
                                                                        $projeto->contratoRelacionamento->status == 'ativo' ? 'success' :
                                                                        ($projeto->contratoRelacionamento->status == 'inativo' ? 'secondary' :
                                                                        ($projeto->contratoRelacionamento->status == 'vencido' ? 'danger' : 'warning'))
                                                                    }}">
                                                                        {{ $projeto->contratoRelacionamento->status_formatado }}
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                            @if($projeto->contratoRelacionamento->valor_total && $projeto->valor_total_projeto)
                                                                @php
                                                                    $valorUsadoOutrosProjetos = \App\Models\Projeto::where('contrato_id', $projeto->contrato_id)
                                                                        ->where('id', '!=', $projeto->id)
                                                                        ->sum('valor_total_projeto');
                                                                    $valorRestante = $projeto->contratoRelacionamento->valor_total - $valorUsadoOutrosProjetos - $projeto->valor_total_projeto;
                                                                @endphp
                                                                <tr>
                                                                    <td><strong>Valor Restante:</strong></td>
                                                                    <td>
                                                                        <strong class="{{ $valorRestante >= 0 ? 'text-success' : 'text-danger' }}">
                                                                            R$ {{ number_format($valorRestante, 2, ',', '.') }}
                                                                        </strong>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="mt-3">
                                                    <a href="{{ route('contrato.show', $projeto->contratoRelacionamento) }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye"></i> Ver Detalhes do Contrato
                                                    </a>
                                                    <a href="{{ route('contrato.edit', $projeto->contratoRelacionamento) }}" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i> Editar Contrato
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i>
                                            Nenhum contrato associado a este projeto.
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Histórico de Status -->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h5><i class="fas fa-history"></i> Histórico de Status ({{ $projeto->historicoStatus->count() }})</h5>
                                    @if($projeto->historicoStatus->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-striped table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Data/Hora</th>
                                                        <th>Status Anterior</th>
                                                        <th>Status Novo</th>
                                                        <th>Data Conclusão Anterior</th>
                                                        <th>Data Conclusão Nova</th>
                                                        <th>Usuário</th>
                                                        <th>Observações</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($projeto->historicoStatus as $historico)
                                                    <tr>
                                                        <td>
                                                            <small>{{ $historico->created_at->format('d/m/Y H:i') }}</small>
                                                        </td>
                                                        <td>
                                                            @if($historico->status_anterior)
                                                                <span class="badge badge-secondary">
                                                                    {{ $historico->status_anterior_formatado }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-{{
                                                                $historico->status_novo == 'concluido' ? 'success' :
                                                                ($historico->status_novo == 'em_andamento' ? 'warning' :
                                                                ($historico->status_novo == 'planejamento' ? 'secondary' :
                                                                ($historico->status_novo == 'pausado' ? 'info' : 'danger')))
                                                            }}">
                                                                {{ $historico->status_novo_formatado }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            @if($historico->data_fim_real_anterior)
                                                                <small>{{ $historico->data_fim_real_anterior->format('d/m/Y') }}</small>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($historico->data_fim_real_nova)
                                                                <small class="text-success">{{ $historico->data_fim_real_nova->format('d/m/Y') }}</small>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <small>{{ $historico->usuario->name ?? 'N/A' }}</small>
                                                        </td>
                                                        <td>
                                                            <small class="text-muted">{{ $historico->observacoes ?? '-' }}</small>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i>
                                            Nenhum histórico de mudança de status registrado.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
