@extends('layouts.admin')

@section('title', 'Previsão do Tempo - Diário de Obras')

@section('content')
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-cloud-sun text-info"></i>
                        Previsão do Tempo
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('diario-obras.dashboard') }}">Diário de Obras</a></li>
                        <li class="breadcrumb-item active">Clima</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <i class="icon fas fa-check"></i> {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <i class="icon fas fa-ban"></i> {{ session('error') }}
            </div>
            @endif

            @if(isset($error))
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <i class="icon fas fa-ban"></i> {{ $error }}
            </div>
            @endif

            <!-- Filtros -->
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter"></i>
                        Selecionar Projeto
                    </h3>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('diario-obras.clima.index') }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Projeto</label>
                                    <select name="projeto_id" class="form-control select2" style="width: 100%;">
                                        <option value="">Selecione um projeto</option>
                                        @foreach($projetos as $projeto)
                                        <option value="{{ $projeto->id }}" {{ (request('projeto_id') == $projeto->id) ? 'selected' : '' }}>
                                            {{ $projeto->nome }} - {{ $projeto->cidade }}/{{ $projeto->estado }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Dias de Previsão</label>
                                    <select name="dias" class="form-control">
                                        <option value="3" {{ request('dias', 7) == 3 ? 'selected' : '' }}>3 dias</option>
                                        <option value="7" {{ request('dias', 7) == 7 ? 'selected' : '' }}>7 dias</option>
                                        <option value="10" {{ request('dias', 7) == 10 ? 'selected' : '' }}>10 dias</option>
                                        <option value="15" {{ request('dias', 7) == 15 ? 'selected' : '' }}>15 dias</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> Buscar Previsão
                                        </button>
                                        @if($projetoSelecionado)
                                        <a href="{{ route('diario-obras.clima.atualizar', ['projeto_id' => $projetoSelecionado->id, 'dias' => request('dias', 7)]) }}" class="btn btn-success">
                                            <i class="fas fa-sync-alt"></i> Atualizar
                                        </a>
                                        <button type="button" class="btn btn-info" id="btn-testar-alertas" onclick="testarAlertas()">
                                            <i class="fas fa-vial"></i> Testar Alertas
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Localização Atual -->
            <div id="localizacao-info" class="alert alert-info" style="display: none;">
                <i class="icon fas fa-map-marker-alt"></i>
                <strong>Localização:</strong> <span id="localizacao-texto"></span>
            </div>

            @if($projetoSelecionado)
            <!-- Alertas Climáticos -->
            <div id="alertas-container">
            @if(isset($alertas) && count($alertas) > 0)
            @php
                $alertasPorTipo = collect($alertas)->groupBy('tipo');
            @endphp

            @foreach($alertasPorTipo as $tipo => $alertasTipo)
                @php
                    $cor = match($tipo) {
                        'chuva' => 'warning',
                        'calor' => 'danger',
                        'frio' => 'info',
                        'vento' => 'warning',
                        'umidade' => 'secondary',
                        default => 'warning'
                    };
                    $icone = match($tipo) {
                        'chuva' => 'fa-cloud-rain',
                        'calor' => 'fa-thermometer-full',
                        'frio' => 'fa-thermometer-empty',
                        'vento' => 'fa-wind',
                        'umidade' => 'fa-tint',
                        default => 'fa-exclamation-triangle'
                    };
                    $titulo = match($tipo) {
                        'chuva' => 'Alertas de Chuva',
                        'calor' => 'Alertas de Calor Extremo',
                        'frio' => 'Alertas de Frio Intenso',
                        'vento' => 'Alertas de Vento Forte',
                        'umidade' => 'Alertas de Umidade',
                        default => 'Alertas Climáticos'
                    };
                @endphp
                <div class="alert alert-{{ $cor }} alert-dismissible mb-2">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h5><i class="icon fas {{ $icone }}"></i> {{ $titulo }}!</h5>
                    <ul class="mb-0">
                        @foreach($alertasTipo as $alerta)
                        <li>
                            <strong>{{ $alerta['data'] }}:</strong>
                            @if($tipo === 'chuva')
                                Chuva prevista com {{ number_format($alerta['precipitacao'], 1) }}mm
                            @elseif($tipo === 'calor')
                                Temperatura máxima: {{ number_format($alerta['temperatura'], 1) }}°C
                                <span class="badge badge-{{ $alerta['severidade'] === 'extrema' ? 'danger' : 'warning' }}">{{ ucfirst($alerta['severidade']) }}</span>
                            @elseif($tipo === 'frio')
                                Temperatura mínima: {{ number_format($alerta['temperatura'], 1) }}°C
                                <span class="badge badge-{{ $alerta['severidade'] === 'extrema' ? 'danger' : 'info' }}">{{ ucfirst($alerta['severidade']) }}</span>
                            @elseif($tipo === 'vento')
                                Vento forte: {{ number_format($alerta['velocidade'], 1) }} km/h
                                <span class="badge badge-{{ $alerta['severidade'] === 'extrema' ? 'danger' : 'warning' }}">{{ ucfirst($alerta['severidade']) }}</span>
                            @elseif($tipo === 'umidade')
                                Umidade: {{ number_format($alerta['umidade'], 1) }}%
                                <span class="badge badge-{{ $alerta['severidade'] === 'alta' ? 'warning' : 'info' }}">{{ ucfirst($alerta['severidade']) }}</span>
                            @endif
                            <small class="text-muted">({{ $alerta['horas_restantes'] }}h restantes)</small>
                        </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
            @endif
            </div>
            @endif

            <!-- Previsão do Tempo -->
            <div id="previsoes-container">
            @if(isset($previsoes) && count($previsoes) > 0)
            <div class="row">
                @foreach($previsoes as $previsao)
                <div class="col-md-3 col-sm-6">
                    <div class="card card-{{ $previsao->tem_chuva ? 'danger' : ($previsao->temperatura_max > 35 ? 'warning' : 'info') }} card-outline">
                        <div class="card-header">
                            <h3 class="card-title">
                                <span style="font-size: 24px;">{{ $previsao->condicao_icone }}</span>
                                <strong>{{ $previsao->data->format('d/m') }}</strong>
                                <small class="text-muted">{{ $previsao->data->format('D') }}</small>
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 text-center mb-3">
                                    <h2 class="mb-0">
                                        @if($previsao->temperatura_max)
                                        {{ number_format($previsao->temperatura_max, 0) }}°C
                                        @else
                                        --
                                        @endif
                                    </h2>
                                    <small class="text-muted">
                                        @if($previsao->temperatura_min)
                                        Mín: {{ number_format($previsao->temperatura_min, 0) }}°C
                                        @endif
                                    </small>
                                </div>
                                <div class="col-12">
                                    <p class="mb-1">
                                        <strong>Condição:</strong> {{ $previsao->condicao ?? 'N/A' }}
                                    </p>
                                    @if($previsao->precipitacao > 0)
                                    <p class="mb-1">
                                        <i class="fas fa-tint text-primary"></i>
                                        <strong>Chuva:</strong> {{ number_format($previsao->precipitacao, 1) }}mm
                                    </p>
                                    @endif
                                    @if($previsao->umidade)
                                    <p class="mb-1">
                                        <strong>Umidade:</strong> {{ number_format($previsao->umidade, 0) }}%
                                    </p>
                                    @endif
                                    @if($previsao->velocidade_vento)
                                    <p class="mb-1">
                                        <i class="fas fa-wind"></i>
                                        <strong>Vento:</strong> {{ number_format($previsao->velocidade_vento, 1) }} km/h
                                        @if($previsao->direcao_vento)
                                        {{ $previsao->direcao_vento }}
                                        @endif
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <small class="text-muted">
                                <strong>Para atividades:</strong>
                                <span class="badge badge-{{ $previsao->condicao_para_atividade == 'boa' ? 'success' : ($previsao->condicao_para_atividade == 'moderada' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($previsao->condicao_para_atividade) }}
                                </span>
                            </small>
                            @if($previsao->recomendacao_atividade)
                            <p class="mt-2 mb-0 small">
                                <i class="fas fa-info-circle"></i> {{ $previsao->recomendacao_atividade }}
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="alert alert-info" id="mensagem-inicial">
                <i class="icon fas fa-info"></i>
                <span id="mensagem-texto">Clique no botão abaixo para permitir o acesso à sua localização e ver a previsão do tempo.</span>
                <div id="cronometro-container" class="mt-2 mb-2" style="display: none;">
                    <div style="background-color: rgba(255,255,255,0.2); padding: 8px; border-radius: 4px; display: inline-block;">
                        <i class="fas fa-clock" style="color: #fff;"></i>
                        <span style="color: #fff; font-weight: 500;">
                            Tentativa automática em: <strong id="cronometro-tempo" style="color: #fff; font-size: 1.2em; font-weight: bold;">8</strong> segundos
                        </span>
                    </div>
                </div>
                <div class="mt-2" id="botoes-localizacao">
                    <button type="button" class="btn btn-primary" onclick="solicitarLocalizacao()" id="btn-solicitar-localizacao">
                        <i class="fas fa-map-marker-alt"></i> Permitir Localização e Buscar Previsão
                    </button>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="mostrarInstrucoes()">
                        <i class="fas fa-question-circle"></i> Como usar?
                    </button>
                </div>
            </div>
            @endif
            </div>

            <!-- Gráficos de Tendências -->
            @if(isset($previsoes) && count($previsoes) > 0)
            <div class="row mb-3" id="graficos-tendencias-container">
                <!-- Gráfico de Temperatura -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-thermometer-half text-danger"></i>
                                Temperatura - Tendência
                            </h3>
                        </div>
                        <div class="card-body">
                            <canvas id="graficoTemperatura" height="100"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Gráfico de Precipitação -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-tint text-primary"></i>
                                Precipitação - Tendência
                            </h3>
                        </div>
                        <div class="card-body">
                            <canvas id="graficoPrecipitacao" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Informações do Projeto -->
            @if($projetoSelecionado)
            <div class="card card-secondary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle"></i>
                        Informações do Projeto
                    </h3>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Projeto:</dt>
                        <dd class="col-sm-9">{{ $projetoSelecionado->nome }}</dd>

                        <dt class="col-sm-3">Localização:</dt>
                        <dd class="col-sm-9">{{ $projetoSelecionado->cidade }}/{{ $projetoSelecionado->estado }}</dd>

                        <dt class="col-sm-3">Endereço:</dt>
                        <dd class="col-sm-9">{{ $projetoSelecionado->endereco }}</dd>
                    </dl>
                </div>
            </div>
            @endif
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Variáveis globais para controlar estado
    window.localizacaoObtida = false;
    window.localizacaoClicada = false;
    window.timeoutAutoClick = null;
    window.cronometroInterval = null;
    window.tempoRestante = 8;

    $(document).ready(function() {
        // Select2 pode não estar disponível, usar apenas se existir
        if (typeof $.fn.select2 !== 'undefined') {
            $('.select2').select2({
                theme: 'bootstrap4'
            });
        }

        // Tentar buscar automaticamente por 8 segundos
        // Se não conseguir, mostrar botão para o usuário clicar
        if ({{ $projetoSelecionado ? 'true' : 'false' }}) {
            if ($('#localizacao-texto').length) {
                $('#localizacao-info').show();
                $('#localizacao-texto').text('{{ $localizacaoAtual ?? "" }}');
            }
        } else {
            // Resetar variáveis
            window.localizacaoObtida = false;
            window.localizacaoClicada = false;
            window.tempoRestante = 8;

            // Mostrar cronômetro
            $('#cronometro-container').show();
            atualizarCronometro();

            // Iniciar cronômetro (atualiza a cada segundo)
            window.cronometroInterval = setInterval(function() {
                window.tempoRestante--;
                atualizarCronometro();

                if (window.tempoRestante <= 0) {
                    clearInterval(window.cronometroInterval);
                    $('#cronometro-container').hide();
                }
            }, 1000);

            console.log('Iniciando timeout de 8 segundos para clique automático...');

            // Se após 8 segundos o usuário não clicou, clicar automaticamente
            window.timeoutAutoClick = setTimeout(function() {
                console.log('Timeout de 8s executado!');
                console.log('localizacaoObtida:', window.localizacaoObtida);
                console.log('localizacaoClicada:', window.localizacaoClicada);
                console.log('mensagem visível:', $('#mensagem-inicial').is(':visible'));

                if (!window.localizacaoObtida && !window.localizacaoClicada && $('#mensagem-inicial').is(':visible')) {
                    console.log('✅ Clicando automaticamente...');
                    $('#mensagem-texto').text('Tentando obter sua localização automaticamente...');
                    $('#cronometro-container').hide();
                    solicitarLocalizacao();
                } else {
                    console.log('❌ Não clicou automaticamente porque:', {
                        localizacaoObtida: window.localizacaoObtida,
                        localizacaoClicada: window.localizacaoClicada,
                        mensagemVisivel: $('#mensagem-inicial').is(':visible')
                    });
                }
            }, 8000);
        }

        function atualizarCronometro() {
            if (window.tempoRestante > 0) {
                $('#cronometro-tempo').text(window.tempoRestante);
            } else {
                $('#cronometro-tempo').text('0');
            }
        }

        // Quando selecionar um projeto, buscar previsão do projeto
        $('select[name="projeto_id"]').on('change', function() {
            if ($(this).val()) {
                buscarPrevisaoProjeto($(this).val());
            } else {
                buscarPrevisaoPorGPS();
            }
        });
    });

    function solicitarLocalizacao() {
        // Cancelar timeout automático se ainda estiver pendente
        if (window.timeoutAutoClick) {
            clearTimeout(window.timeoutAutoClick);
            window.timeoutAutoClick = null;
        }

        // Parar cronômetro
        if (window.cronometroInterval) {
            clearInterval(window.cronometroInterval);
            window.cronometroInterval = null;
        }
        $('#cronometro-container').hide();

        // Marcar como clicada para evitar clique automático duplicado
        window.localizacaoClicada = true;

        // Desabilitar botão para evitar cliques múltiplos
        $('#btn-solicitar-localizacao').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Solicitando permissão...');
        $('#mensagem-texto').text('Aguardando sua permissão de localização...');

        buscarPrevisaoPorGPS();
    }

    function buscarPrevisaoPorGPS() {
        if (!navigator.geolocation) {
            $('#mensagem-texto').text('Geolocalização não suportada pelo navegador. Selecione um projeto para visualizar a previsão.');
            $('#btn-solicitar-localizacao').prop('disabled', true);
            return;
        }

        $('#mensagem-texto').text('Obtendo sua localização...');

        const options = {
            enableHighAccuracy: false, // Não precisa alta precisão (mais rápido)
            timeout: 8000, // 8 segundos de timeout
            maximumAge: 600000 // Aceitar posição com até 10 minutos de idade (cache)
        };

        let positionObtained = false;

        navigator.geolocation.getCurrentPosition(
            function(position) {
                if (positionObtained) return; // Evitar chamadas duplicadas
                positionObtained = true;
                window.localizacaoObtida = true; // Marcar como obtida

                const lat = position.coords.latitude;
                const lon = position.coords.longitude;
                const dias = $('select[name="dias"]').val() || 7;

                $('#mensagem-texto').text('Buscando previsão do tempo...');

                $.ajax({
                    url: '{{ route("diario-obras.clima.buscar-previsao") }}',
                    method: 'GET',
                    data: {
                        lat: lat,
                        lon: lon,
                        dias: dias
                    },
                    timeout: 15000, // 15 segundos de timeout para a requisição
                    success: function(response) {
                        if (response.success) {
                            window.localizacaoObtida = true; // Marcar como obtida
                            console.log('Previsões recebidas:', response.previsoes);
                            exibirPrevisoes(response.previsoes);
                            $('#localizacao-info').show();
                            $('#localizacao-texto').text(response.localizacao || 'Sua localização (GPS)');
                            $('#mensagem-inicial').hide();
                        } else {
                            mostrarErro(response.message || 'Erro ao buscar previsão');
                            $('#btn-solicitar-localizacao').prop('disabled', false).html('<i class="fas fa-map-marker-alt"></i> Tentar novamente');
                        }
                    },
                    error: function(xhr) {
                        const error = xhr.responseJSON?.message || 'Erro ao buscar previsão';
                        mostrarErro(error);
                        $('#btn-solicitar-localizacao').prop('disabled', false).html('<i class="fas fa-map-marker-alt"></i> Tentar novamente');
                    }
                });
            },
            function(error) {
                if (positionObtained) return; // Evitar chamadas duplicadas

                // Não marcar como obtida se deu erro
                // O timeout de 8 segundos vai mostrar o botão

                let mensagem = '';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        mensagem = 'Permissão de localização negada. Clique no botão abaixo para tentar novamente ou selecione um projeto.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        mensagem = 'Localização indisponível. Clique no botão abaixo para tentar novamente ou selecione um projeto.';
                        break;
                    case error.TIMEOUT:
                        mensagem = 'Tempo esgotado ao obter localização. Clique no botão abaixo para tentar novamente ou selecione um projeto.';
                        break;
                    default:
                        mensagem = 'Erro ao obter localização. Clique no botão abaixo para tentar novamente ou selecione um projeto.';
                }
                $('#mensagem-texto').text(mensagem);
                $('#btn-solicitar-localizacao').prop('disabled', false).html('<i class="fas fa-sync-alt"></i> Tentar novamente');
            },
            options
        );
    }

    function buscarPrevisaoProjeto(projetoId) {
        const dias = $('select[name="dias"]').val() || 7;

        $('#mensagem-texto').text('Buscando previsão do tempo...');
        $('#mensagem-inicial').show();

        $.ajax({
            url: '{{ route("diario-obras.clima.buscar-previsao") }}',
            method: 'GET',
            data: {
                projeto_id: projetoId,
                dias: dias
            },
            success: function(response) {
                if (response.success) {
                    exibirPrevisoes(response.previsoes);
                    $('#localizacao-info').show();
                    $('#localizacao-texto').text(response.localizacao || 'Projeto selecionado');
                    $('#mensagem-inicial').hide();
                } else {
                    mostrarErro(response.message || 'Erro ao buscar previsão');
                }
            },
            error: function(xhr) {
                const error = xhr.responseJSON?.message || 'Erro ao buscar previsão';
                mostrarErro(error);
            }
        });
    }

    function exibirPrevisoes(previsoes) {
        let html = '<div class="row">';

        previsoes.forEach(function(previsao) {
            const dataObj = new Date(previsao.data.split('/').reverse().join('-'));
            const diaSemana = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'][dataObj.getDay()];
            const corCard = previsao.tem_chuva ? 'danger' : (previsao.temperatura_max > 35 ? 'warning' : 'info');
            const corBadge = previsao.condicao_para_atividade === 'boa' ? 'success' :
                            (previsao.condicao_para_atividade === 'moderada' ? 'warning' : 'danger');

            html += `
                <div class="col-md-3 col-sm-6">
                    <div class="card card-${corCard} card-outline">
                        <div class="card-header">
                            <h3 class="card-title">
                                <span style="font-size: 24px;">${previsao.icone || '🌤️'}</span>
                                <strong>${previsao.data}</strong>
                                <small class="text-muted">${diaSemana}</small>
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 text-center mb-3">
                                    <h2 class="mb-0">${previsao.temperatura_max ? Math.round(previsao.temperatura_max) + '°C' : '--'}</h2>
                                    <small class="text-muted">
                                        ${previsao.temperatura_min ? 'Mín: ' + Math.round(previsao.temperatura_min) + '°C' : ''}
                                    </small>
                                </div>
                                <div class="col-12">
                                    <p class="mb-1"><strong>Condição:</strong> ${previsao.condicao || 'N/A'}</p>
                                    ${previsao.precipitacao > 0 ? `<p class="mb-1"><i class="fas fa-tint text-primary"></i> <strong>Chuva:</strong> ${parseFloat(previsao.precipitacao).toFixed(1)}mm</p>` : ''}
                                    ${previsao.umidade ? `<p class="mb-1"><strong>Umidade:</strong> ${Math.round(previsao.umidade)}%</p>` : ''}
                                    ${previsao.velocidade_vento ? `<p class="mb-1"><i class="fas fa-wind"></i> <strong>Vento:</strong> ${parseFloat(previsao.velocidade_vento).toFixed(1)} km/h</p>` : ''}
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <small class="text-muted">
                                <strong>Para atividades:</strong>
                                <span class="badge badge-${corBadge}">
                                    ${previsao.condicao_para_atividade ? previsao.condicao_para_atividade.charAt(0).toUpperCase() + previsao.condicao_para_atividade.slice(1) : 'N/A'}
                                </span>
                            </small>
                            ${previsao.recomendacao ? `<p class="mt-2 mb-0 small"><i class="fas fa-info-circle"></i> ${previsao.recomendacao}</p>` : ''}
                        </div>
                    </div>
                </div>
            `;
        });

        html += '</div>';
        $('#previsoes-container').html(html);

        // Adicionar seção de gráficos se não existir
        if ($('#graficos-tendencias-container').length === 0) {
            const graficosHtml = `
                <div class="row mb-3" id="graficos-tendencias-container">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-thermometer-half text-danger"></i>
                                    Temperatura - Tendência
                                </h3>
                            </div>
                            <div class="card-body">
                                <canvas id="graficoTemperatura" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-tint text-primary"></i>
                                    Precipitação - Tendência
                                </h3>
                            </div>
                            <div class="card-body">
                                <canvas id="graficoPrecipitacao" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            $('#previsoes-container').after(graficosHtml);
        }

        // Aguardar um pouco para garantir que o DOM foi atualizado e Chart.js está disponível
        setTimeout(function() {
            renderizarGraficosClima(previsoes);
        }, 100);
    }

    function mostrarErro(mensagem) {
        $('#previsoes-container').html(`
            <div class="alert alert-danger">
                <i class="icon fas fa-ban"></i> ${mensagem}
            </div>
        `);
        $('#mensagem-inicial').hide();
    }

    function mostrarInstrucoes() {
        alert('Para usar a previsão do tempo:\n\n' +
              '1. Permita o acesso à sua localização quando solicitado\n' +
              '2. OU selecione um projeto no campo acima\n' +
              '3. Clique em "Buscar Previsão" para atualizar\n\n' +
              'Se a localização não funcionar, selecione um projeto manualmente.');
    }

    function testarAlertas() {
        const projetoId = $('select[name="projeto_id"]').val();

        if (!projetoId) {
            alert('Selecione um projeto primeiro!');
            return;
        }

        $('#btn-testar-alertas').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Testando...');

        $.ajax({
            url: '{{ route("diario-obras.clima.testar-alertas") }}',
            method: 'GET',
            data: {
                projeto_id: projetoId
            },
            success: function(response) {
                if (response.success && response.alertas && response.alertas.length > 0) {
                    exibirAlertas(response.alertas);
                } else {
                    alert('Nenhum alerta encontrado com os critérios de teste. Tente com outro projeto ou aguarde condições climáticas mais extremas.');
                }
                $('#btn-testar-alertas').prop('disabled', false).html('<i class="fas fa-vial"></i> Testar Alertas');
            },
            error: function(xhr) {
                let error = 'Erro ao testar alertas';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    error = xhr.responseJSON.message;
                } else if (xhr.status === 0) {
                    error = 'Erro de conexão. Verifique sua internet ou tente novamente.';
                } else if (xhr.status === 500) {
                    error = 'Erro no servidor. Tente novamente em alguns instantes.';
                }
                alert('Erro: ' + error);
                $('#btn-testar-alertas').prop('disabled', false).html('<i class="fas fa-vial"></i> Testar Alertas');
            }
        });
    }

    function exibirAlertas(alertas) {
        // Agrupar alertas por tipo
        const alertasPorTipo = {};
        alertas.forEach(function(alerta) {
            if (!alertasPorTipo[alerta.tipo]) {
                alertasPorTipo[alerta.tipo] = [];
            }
            alertasPorTipo[alerta.tipo].push(alerta);
        });

        let html = '';

        Object.keys(alertasPorTipo).forEach(function(tipo) {
            const alertasTipo = alertasPorTipo[tipo];

            const cores = {
                'chuva': 'warning',
                'calor': 'danger',
                'frio': 'info',
                'vento': 'warning',
                'umidade': 'secondary'
            };

            const icones = {
                'chuva': 'fa-cloud-rain',
                'calor': 'fa-thermometer-full',
                'frio': 'fa-thermometer-empty',
                'vento': 'fa-wind',
                'umidade': 'fa-tint'
            };

            const titulos = {
                'chuva': 'Alertas de Chuva',
                'calor': 'Alertas de Calor Extremo',
                'frio': 'Alertas de Frio Intenso',
                'vento': 'Alertas de Vento Forte',
                'umidade': 'Alertas de Umidade'
            };

            const cor = cores[tipo] || 'warning';
            const icone = icones[tipo] || 'fa-exclamation-triangle';
            const titulo = titulos[tipo] || 'Alertas Climáticos';

            html += `
                <div class="alert alert-${cor} alert-dismissible mb-2">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h5><i class="icon fas ${icone}"></i> ${titulo}!</h5>
                    <ul class="mb-0">
            `;

            alertasTipo.forEach(function(alerta) {
                html += '<li><strong>' + alerta.data + ':</strong> ';

                if (tipo === 'chuva') {
                    html += 'Chuva prevista com ' + parseFloat(alerta.precipitacao).toFixed(1) + 'mm';
                } else if (tipo === 'calor') {
                    html += 'Temperatura máxima: ' + parseFloat(alerta.temperatura).toFixed(1) + '°C';
                    html += ' <span class="badge badge-' + (alerta.severidade === 'extrema' || alerta.severidade === 'alta' ? 'danger' : 'warning') + '">' + alerta.severidade.charAt(0).toUpperCase() + alerta.severidade.slice(1) + '</span>';
                } else if (tipo === 'frio') {
                    html += 'Temperatura mínima: ' + parseFloat(alerta.temperatura).toFixed(1) + '°C';
                    html += ' <span class="badge badge-' + (alerta.severidade === 'extrema' ? 'danger' : 'info') + '">' + alerta.severidade.charAt(0).toUpperCase() + alerta.severidade.slice(1) + '</span>';
                } else if (tipo === 'vento') {
                    html += 'Vento forte: ' + parseFloat(alerta.velocidade).toFixed(1) + ' km/h';
                    html += ' <span class="badge badge-' + (alerta.severidade === 'extrema' || alerta.severidade === 'alta' ? 'danger' : 'warning') + '">' + alerta.severidade.charAt(0).toUpperCase() + alerta.severidade.slice(1) + '</span>';
                } else if (tipo === 'umidade') {
                    html += 'Umidade: ' + parseFloat(alerta.umidade).toFixed(1) + '%';
                    html += ' <span class="badge badge-' + (alerta.severidade === 'alta' ? 'warning' : 'info') + '">' + alerta.severidade.charAt(0).toUpperCase() + alerta.severidade.slice(1) + '</span>';
                }

                html += ' <small class="text-muted">(' + alerta.horas_restantes + 'h restantes)</small></li>';
            });

            html += `
                    </ul>
                </div>
            `;
        });

        $('#alertas-container').html(html);
    }

    // Gráficos de Tendências
    function renderizarGraficosClima(previsoes) {
        if (!previsoes || previsoes.length === 0) {
            console.log('Nenhuma previsão para renderizar gráficos');
            return;
        }

        console.log('Renderizando gráficos com', previsoes.length, 'previsões');
        console.log('Dados:', previsoes);

        // Verificar se Chart.js está disponível
        if (typeof Chart === 'undefined') {
            console.error('Chart.js não está disponível!');
            return;
        }

        // Preparar dados
        const labels = previsoes.map(p => {
            try {
                const data = new Date(p.data.split('/').reverse().join('-'));
                return data.toLocaleDateString('pt-BR', { weekday: 'short', day: '2-digit', month: '2-digit' });
            } catch (e) {
                return p.data; // Se não conseguir parsear, usar a data original
            }
        });

        const tempMax = previsoes.map(p => parseFloat(p.temperatura_max) || null);
        const tempMin = previsoes.map(p => parseFloat(p.temperatura_min) || null);
        const precipitacao = previsoes.map(p => parseFloat(p.precipitacao) || 0);

        // Gráfico de Temperatura
        const ctxTemp = document.getElementById('graficoTemperatura');
        if (ctxTemp && typeof Chart !== 'undefined') {
            // Destruir gráfico existente se houver
            if (window.graficoTemperatura && typeof window.graficoTemperatura.destroy === 'function') {
                try {
                    window.graficoTemperatura.destroy();
                } catch (e) {
                    console.warn('Erro ao destruir gráfico de temperatura:', e);
                }
            }

            window.graficoTemperatura = new Chart(ctxTemp, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Temperatura Máxima',
                            data: tempMax,
                            borderColor: '#dc3545',
                            backgroundColor: 'rgba(220, 53, 69, 0.1)',
                            tension: 0.4,
                            fill: false,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        },
                        {
                            label: 'Temperatura Mínima',
                            data: tempMin,
                            borderColor: '#17a2b8',
                            backgroundColor: 'rgba(23, 162, 184, 0.1)',
                            tension: 0.4,
                            fill: false,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            title: {
                                display: true,
                                text: 'Temperatura (°C)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return value + '°C';
                                }
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });
        }

        // Gráfico de Precipitação
        const ctxPrecip = document.getElementById('graficoPrecipitacao');
        if (ctxPrecip && typeof Chart !== 'undefined') {
            // Destruir gráfico existente se houver
            if (window.graficoPrecipitacao && typeof window.graficoPrecipitacao.destroy === 'function') {
                try {
                    window.graficoPrecipitacao.destroy();
                } catch (e) {
                    console.warn('Erro ao destruir gráfico de precipitação:', e);
                }
            }

            window.graficoPrecipitacao = new Chart(ctxPrecip, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Precipitação (mm)',
                        data: precipitacao,
                        backgroundColor: precipitacao.map(p => p > 0 ? 'rgba(23, 162, 184, 0.8)' : 'rgba(200, 200, 200, 0.3)'),
                        borderColor: '#17a2b8',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Precipitação: ' + parseFloat(context.parsed.y).toFixed(1) + 'mm';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Precipitação (mm)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return value + 'mm';
                                }
                            }
                        }
                    }
                }
            });
        }
    }

    // Renderizar gráficos quando houver previsões
    @if(isset($previsoes) && count($previsoes) > 0)
    $(document).ready(function() {
        const previsoesData = [
            @foreach($previsoes as $p)
            {
                'data': '{{ $p->data->format('d/m/Y') }}',
                'temperatura_max': {{ $p->temperatura_max ?? 'null' }},
                'temperatura_min': {{ $p->temperatura_min ?? 'null' }},
                'precipitacao': {{ $p->precipitacao ?? 0 }}
            }@if(!$loop->last),@endif
            @endforeach
        ];
        renderizarGraficosClima(previsoesData);
    });
    @endif
</script>
@endsection

