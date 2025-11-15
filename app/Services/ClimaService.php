<?php

namespace App\Services;

use App\Models\Clima;
use App\Models\Projeto;
use App\Models\Notificacao;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class ClimaService
{
    private string $apiKey;
    private string $baseUrl;
    private string $fonteApi;

    public function __construct()
    {
        // Usar Open-Meteo por padrão (gratuito, sem API key)
        // Pode alternar para OpenWeatherMap se tiver API key
        $this->fonteApi = config('services.clima.fonte', env('CLIMA_API_FONTE', 'openmeteo'));
        $this->apiKey = config('services.openweathermap.key', env('OPENWEATHERMAP_API_KEY', ''));

        if ($this->fonteApi === 'openweathermap' && !empty($this->apiKey)) {
            $this->baseUrl = 'https://api.openweathermap.org/data/2.5';
        } else {
            // Open-Meteo (gratuito, sem API key)
            $this->baseUrl = 'https://api.open-meteo.com/v1';
            $this->fonteApi = 'openmeteo';
        }
    }

    /**
     * Buscar previsão do tempo para uma cidade
     */
    public function buscarPrevisao(string $cidade, string $estado, string $pais = 'BR', int $dias = 7, ?int $projetoId = null): Collection
    {
        try {
            // Buscar coordenadas da cidade primeiro
            $coordenadas = $this->buscarCoordenadas($cidade, $estado, $pais);

            if (!$coordenadas) {
                throw new \Exception("Não foi possível encontrar coordenadas para {$cidade}, {$estado}");
            }

            $lat = $coordenadas['lat'];
            $lon = $coordenadas['lon'];

            // Usar Open-Meteo (gratuito) ou OpenWeatherMap
            if ($this->fonteApi === 'openmeteo') {
                return $this->buscarPrevisaoOpenMeteo($lat, $lon, $cidade, $estado, $pais, $dias, $projetoId);
            } else {
                return $this->buscarPrevisaoOpenWeatherMap($lat, $lon, $cidade, $estado, $pais, $dias, $projetoId);
            }
        } catch (\Exception $e) {
            Log::error('Erro ao buscar previsão do tempo: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Buscar previsão do tempo por coordenadas GPS
     */
    public function buscarPrevisaoPorCoordenadas(float $lat, float $lon, int $dias = 7, ?int $projetoId = null): Collection
    {
        try {
            // Buscar nome da cidade pelas coordenadas (geocodificação reversa)
            $localizacao = $this->buscarCidadePorCoordenadas($lat, $lon);
            $cidade = $localizacao['cidade'] ?? 'Localização GPS';
            $estado = $localizacao['estado'] ?? '';
            $pais = $localizacao['pais'] ?? 'BR';

            // Usar Open-Meteo (gratuito) ou OpenWeatherMap
            if ($this->fonteApi === 'openmeteo') {
                return $this->buscarPrevisaoOpenMeteo($lat, $lon, $cidade, $estado, $pais, $dias, $projetoId);
            } else {
                return $this->buscarPrevisaoOpenWeatherMap($lat, $lon, $cidade, $estado, $pais, $dias, $projetoId);
            }
        } catch (\Exception $e) {
            Log::error('Erro ao buscar previsão por coordenadas: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Buscar nome da cidade por coordenadas GPS (geocodificação reversa)
     */
    public function buscarCidadePorCoordenadas(float $lat, float $lon): array
    {
        $cacheKey = "cidade_coordenadas_{$lat}_{$lon}";

        return Cache::remember($cacheKey, 3600 * 24, function () use ($lat, $lon) {
            // Usar Nominatim (OpenStreetMap) para geocodificação reversa
            $url = "https://nominatim.openstreetmap.org/reverse?lat={$lat}&lon={$lon}&format=json&addressdetails=1";

            $json = $this->fazerRequisicaoHttp($url, 10);

            if ($json) {
                $data = json_decode($json, true);
                if ($data && isset($data['address'])) {
                    $address = $data['address'];

                    // Tentar diferentes campos para cidade
                    $cidade = $address['city']
                        ?? $address['town']
                        ?? $address['village']
                        ?? $address['municipality']
                        ?? $address['county']
                        ?? 'Localização GPS';

                    // Tentar diferentes campos para estado
                    $estado = $address['state']
                        ?? $address['region']
                        ?? '';

                    // Extrair sigla do estado se estiver no formato "Estado (UF)"
                    if (preg_match('/\(([A-Z]{2})\)/', $estado, $matches)) {
                        $estado = $matches[1];
                    } elseif (strlen($estado) > 2) {
                        // Tentar mapear nome completo para sigla (principais estados brasileiros)
                        $estadosMap = [
                            'São Paulo' => 'SP',
                            'Rio de Janeiro' => 'RJ',
                            'Minas Gerais' => 'MG',
                            'Goiás' => 'GO',
                            'Paraná' => 'PR',
                            'Rio Grande do Sul' => 'RS',
                            'Bahia' => 'BA',
                            'Ceará' => 'CE',
                            'Pernambuco' => 'PE',
                            'Santa Catarina' => 'SC',
                            'Pará' => 'PA',
                            'Mato Grosso' => 'MT',
                            'Mato Grosso do Sul' => 'MS',
                            'Espírito Santo' => 'ES',
                            'Distrito Federal' => 'DF',
                        ];
                        $estado = $estadosMap[$estado] ?? substr($estado, 0, 2);
                    }

                    $pais = $address['country_code'] ?? 'BR';
                    if ($pais !== 'BR') {
                        $pais = strtoupper($pais);
                    }

                    return [
                        'cidade' => $cidade,
                        'estado' => strtoupper($estado),
                        'pais' => $pais,
                        'endereco_completo' => $data['display_name'] ?? null,
                    ];
                }
            }

            return [
                'cidade' => 'Localização GPS',
                'estado' => '',
                'pais' => 'BR',
            ];
        });
    }

    /**
     * Buscar previsão usando Open-Meteo (gratuito, sem API key)
     */
    private function buscarPrevisaoOpenMeteo(float $lat, float $lon, string $cidade, string $estado, string $pais, int $dias, ?int $projetoId): Collection
    {
        $previsoes = [];

        // Open-Meteo retorna até 16 dias de previsão
        $dias = min($dias, 16);

        $url = "{$this->baseUrl}/forecast?latitude={$lat}&longitude={$lon}&daily=temperature_2m_max,temperature_2m_min,precipitation_sum,weather_code,wind_speed_10m_max,wind_direction_10m_dominant&timezone=America/Sao_Paulo&forecast_days={$dias}";

        // Usar cURL (mais confiável que file_get_contents)
        $json = $this->fazerRequisicaoHttp($url);

        if ($json === null || empty($json)) {
            Log::error('Erro ao buscar previsão Open-Meteo', [
                'url' => $url,
                'lat' => $lat,
                'lon' => $lon,
            ]);
            throw new \Exception('Erro ao buscar previsão do Open-Meteo');
        }

        $data = json_decode($json, true);
        if (!$data) {
            $jsonError = json_last_error_msg();
            Log::error('Erro ao decodificar JSON do Open-Meteo', [
                'json_error' => $jsonError,
                'response_preview' => substr($json, 0, 200),
            ]);
            throw new \Exception("Erro ao decodificar resposta do Open-Meteo: {$jsonError}");
        }

        $daily = $data['daily'] ?? [];

        if (empty($daily)) {
            Log::warning('Dados diários vazios do Open-Meteo', [
                'data_keys' => array_keys($data),
                'response_preview' => substr($json, 0, 500),
            ]);
            throw new \Exception('Dados de previsão não encontrados na resposta do Open-Meteo');
        }

        $temperaturasMax = $daily['temperature_2m_max'] ?? [];
        $temperaturasMin = $daily['temperature_2m_min'] ?? [];
        $precipitacoes = $daily['precipitation_sum'] ?? [];
        $weatherCodes = $daily['weather_code'] ?? [];
        $windSpeeds = $daily['wind_speed_10m_max'] ?? [];
        $windDirections = $daily['wind_direction_10m_dominant'] ?? [];
        $datas = $daily['time'] ?? [];

        foreach ($datas as $index => $dataStr) {
            $data = Carbon::parse($dataStr);
            $weatherCode = $weatherCodes[$index] ?? 0;

            $previsoes[] = $this->salvarDadosClimaticosOpenMeteo([
                'data' => $data,
                'temperatura_max' => $temperaturasMax[$index] ?? null,
                'temperatura_min' => $temperaturasMin[$index] ?? null,
                'precipitacao' => $precipitacoes[$index] ?? 0,
                'weather_code' => $weatherCode,
                'velocidade_vento' => $windSpeeds[$index] ?? null,
                'direcao_vento' => $windDirections[$index] ?? null,
            ], $cidade, $estado, $pais, $projetoId);
        }

        return collect($previsoes);
    }

    /**
     * Buscar previsão usando OpenWeatherMap (requer API key)
     */
    private function buscarPrevisaoOpenWeatherMap(float $lat, float $lon, string $cidade, string $estado, string $pais, int $dias, ?int $projetoId): Collection
    {
        // Buscar previsão atual
        $previsaoAtual = $this->buscarPrevisaoAtual($lat, $lon);

        // Buscar previsão para os próximos dias
        $previsaoFutura = $this->buscarPrevisaoFutura($lat, $lon, $dias);

        $previsoes = [];

        // Adicionar previsão de hoje
        if ($previsaoAtual) {
            $previsoes[] = $this->salvarDadosClimaticos($previsaoAtual, $cidade, $estado, $pais, $projetoId, Carbon::today());
        }

        // Adicionar previsões futuras
        foreach ($previsaoFutura as $index => $previsao) {
            $data = Carbon::today()->addDays($index + 1);
            $previsoes[] = $this->salvarDadosClimaticos($previsao, $cidade, $estado, $pais, $projetoId, $data);
        }

        return collect($previsoes);
    }

    /**
     * Buscar coordenadas de uma cidade
     */
    private function buscarCoordenadas(string $cidade, string $estado, string $pais): ?array
    {
        $cacheKey = "coordenadas_{$cidade}_{$estado}_{$pais}";

        return Cache::remember($cacheKey, 3600 * 24, function () use ($cidade, $estado, $pais) {
            // Usar Nominatim (OpenStreetMap) - gratuito, sem API key
            // Tentar diferentes formatos de busca
            $queries = [
                "{$cidade}, {$estado}, {$pais}",
                "{$cidade}, {$estado}",
                "{$cidade} {$estado} Brasil",
            ];

            foreach ($queries as $query) {
                $url = "https://nominatim.openstreetmap.org/search?q=" . urlencode($query) . "&format=json&limit=1&addressdetails=1";

                $json = $this->fazerRequisicaoHttp($url, 15);
                if ($json) {
                    $data = json_decode($json, true);
                    if ($data && is_array($data) && isset($data[0]) && isset($data[0]['lat']) && isset($data[0]['lon'])) {
                        return [
                            'lat' => (float) $data[0]['lat'],
                            'lon' => (float) $data[0]['lon'],
                        ];
                    }
                }

                // Pequeno delay para não sobrecarregar a API
                usleep(500000); // 0.5 segundos
            }

            // Fallback: tentar OpenWeatherMap se tiver API key
            if (!empty($this->apiKey)) {
                $url = "http://api.openweathermap.org/geo/1.0/direct?q=" . urlencode("{$cidade},{$estado},{$pais}") . "&limit=1&appid={$this->apiKey}";

                $json = $this->fazerRequisicaoHttp($url, 10);
                if ($json) {
                    $data = json_decode($json, true);
                    if ($data && isset($data[0])) {
                        return [
                            'lat' => (float) $data[0]['lat'],
                            'lon' => (float) $data[0]['lon'],
                        ];
                    }
                }
            }

            // Fallback final: coordenadas conhecidas de cidades brasileiras principais
            $coordenadasConhecidas = $this->getCoordenadasConhecidas($cidade, $estado);
            if ($coordenadasConhecidas) {
                return $coordenadasConhecidas;
            }

            return null;
        });
    }

    /**
     * Obter coordenadas conhecidas de cidades brasileiras (fallback)
     */
    private function getCoordenadasConhecidas(string $cidade, string $estado): ?array
    {
        $cidadeLower = mb_strtolower($cidade);
        $estadoUpper = mb_strtoupper($estado);

        // Coordenadas de principais cidades brasileiras
        $coordenadas = [
            // São Paulo
            'são paulo' => ['SP' => ['lat' => -23.5505, 'lon' => -46.6333]],
            'sao paulo' => ['SP' => ['lat' => -23.5505, 'lon' => -46.6333]],
            // Rio de Janeiro
            'rio de janeiro' => ['RJ' => ['lat' => -22.9068, 'lon' => -43.1729]],
            // Belo Horizonte
            'belo horizonte' => ['MG' => ['lat' => -19.9167, 'lon' => -43.9345]],
            // Brasília
            'brasília' => ['DF' => ['lat' => -15.7942, 'lon' => -47.8822]],
            'brasilia' => ['DF' => ['lat' => -15.7942, 'lon' => -47.8822]],
            // Curitiba
            'curitiba' => ['PR' => ['lat' => -25.4284, 'lon' => -49.2733]],
            // Porto Alegre
            'porto alegre' => ['RS' => ['lat' => -30.0346, 'lon' => -51.2177]],
            // Recife
            'recife' => ['PE' => ['lat' => -8.0476, 'lon' => -34.8770]],
            // Salvador
            'salvador' => ['BA' => ['lat' => -12.9714, 'lon' => -38.5014]],
            // Fortaleza
            'fortaleza' => ['CE' => ['lat' => -3.7172, 'lon' => -38.5433]],
            // Manaus
            'manaus' => ['AM' => ['lat' => -3.1190, 'lon' => -60.0217]],
            // Belém
            'belém' => ['PA' => ['lat' => -1.4558, 'lon' => -48.5044]],
            'belem' => ['PA' => ['lat' => -1.4558, 'lon' => -48.5044]],
            // Goiânia
            'goiânia' => ['GO' => ['lat' => -16.6864, 'lon' => -49.2643]],
            'goiania' => ['GO' => ['lat' => -16.6864, 'lon' => -49.2643]],
            // Vitória
            'vitória' => ['ES' => ['lat' => -20.3155, 'lon' => -40.3128]],
            'vitoria' => ['ES' => ['lat' => -20.3155, 'lon' => -40.3128]],
            // Florianópolis
            'florianópolis' => ['SC' => ['lat' => -27.5954, 'lon' => -48.5480]],
            'florianopolis' => ['SC' => ['lat' => -27.5954, 'lon' => -48.5480]],
            // Natal
            'natal' => ['RN' => ['lat' => -5.7945, 'lon' => -35.2110]],
            // João Pessoa
            'joão pessoa' => ['PB' => ['lat' => -7.1150, 'lon' => -34.8611]],
            'joao pessoa' => ['PB' => ['lat' => -7.1150, 'lon' => -34.8611]],
            // Maceió
            'maceió' => ['AL' => ['lat' => -9.5713, 'lon' => -36.7820]],
            'maceio' => ['AL' => ['lat' => -9.5713, 'lon' => -36.7820]],
            // Aracaju
            'aracaju' => ['SE' => ['lat' => -10.9091, 'lon' => -37.0678]],
            // Campo Grande
            'campo grande' => ['MS' => ['lat' => -20.4428, 'lon' => -54.6464]],
            // Cuiabá
            'cuiabá' => ['MT' => ['lat' => -15.6014, 'lon' => -56.0979]],
            'cuiaba' => ['MT' => ['lat' => -15.6014, 'lon' => -56.0979]],
            // Teresina
            'teresina' => ['PI' => ['lat' => -5.0892, 'lon' => -42.8019]],
            // São Luís
            'são luís' => ['MA' => ['lat' => -2.5387, 'lon' => -44.2825]],
            'sao luis' => ['MA' => ['lat' => -2.5387, 'lon' => -44.2825]],
        ];

        if (isset($coordenadas[$cidadeLower][$estadoUpper])) {
            return $coordenadas[$cidadeLower][$estadoUpper];
        }

        return null;
    }

    /**
     * Buscar previsão atual do tempo (OpenWeatherMap)
     */
    private function buscarPrevisaoAtual(float $lat, float $lon): ?array
    {
        if (empty($this->apiKey)) {
            return null;
        }

        $url = "{$this->baseUrl}/weather?lat={$lat}&lon={$lon}&appid={$this->apiKey}&units=metric&lang=pt_br";

        $json = $this->fazerRequisicaoHttp($url, 10);
        if ($json) {
            return json_decode($json, true);
        }

        return null;
    }

    /**
     * Buscar previsão futura (5 dias, 3 horas) - OpenWeatherMap
     */
    private function buscarPrevisaoFutura(float $lat, float $lon, int $dias = 7): array
    {
        if (empty($this->apiKey)) {
            return [];
        }

        $cnt = min($dias * 8, 40); // Máximo 40 previsões (5 dias * 8 por dia)
        $url = "{$this->baseUrl}/forecast?lat={$lat}&lon={$lon}&appid={$this->apiKey}&units=metric&lang=pt_br&cnt={$cnt}";

        $json = $this->fazerRequisicaoHttp($url, 15);
        if ($json) {
            $data = json_decode($json, true);
            if ($data) {
                return $this->agruparPrevisoesPorDia($data['list'] ?? [], $dias);
            }
        }

        return [];
    }

    /**
     * Agrupar previsões por dia (média dos valores)
     */
    private function agruparPrevisoesPorDia(array $previsoes, int $dias): array
    {
        $agrupadas = [];
        $dataAtual = Carbon::today()->addDay();

        for ($i = 0; $i < $dias; $i++) {
            $dataBusca = $dataAtual->copy()->addDays($i);
            $previsoesDoDia = array_filter($previsoes, function ($previsao) use ($dataBusca) {
                $dataPrevisao = Carbon::parse($previsao['dt']);
                return $dataPrevisao->isSameDay($dataBusca);
            });

            if (!empty($previsoesDoDia)) {
                $agrupadas[] = $this->calcularMediaPrevisoes($previsoesDoDia);
            }
        }

        return $agrupadas;
    }

    /**
     * Calcular média das previsões do dia
     */
    private function calcularMediaPrevisoes(array $previsoes): array
    {
        $temperaturas = [];
        $umidades = [];
        $precipitacoes = [];
        $condicoes = [];
        $icones = [];

        foreach ($previsoes as $previsao) {
            $main = $previsao['main'] ?? [];
            $weather = $previsao['weather'][0] ?? [];
            $rain = $previsao['rain'] ?? [];
            $wind = $previsao['wind'] ?? [];

            $temperaturas[] = $main['temp'] ?? null;
            $umidades[] = $main['humidity'] ?? null;
            $precipitacoes[] = $rain['3h'] ?? 0;
            $condicoes[] = $weather['description'] ?? '';
            $icones[] = $weather['icon'] ?? '';

            // Guardar temp_max e temp_min
            if (!isset($tempMax)) {
                $tempMax = $main['temp_max'] ?? null;
                $tempMin = $main['temp_min'] ?? null;
            } else {
                $tempMax = max($tempMax, $main['temp_max'] ?? $tempMax);
                $tempMin = min($tempMin, $main['temp_min'] ?? $tempMin);
            }
        }

        return [
            'main' => [
                'temp' => array_sum(array_filter($temperaturas)) / count(array_filter($temperaturas)),
                'temp_max' => $tempMax ?? null,
                'temp_min' => $tempMin ?? null,
                'humidity' => array_sum(array_filter($umidades)) / count(array_filter($umidades)),
                'pressure' => $previsoes[0]['main']['pressure'] ?? null,
            ],
            'weather' => [
                [
                    'main' => $previsoes[0]['weather'][0]['main'] ?? '',
                    'description' => $condicoes[0] ?? '',
                    'icon' => $icones[0] ?? '',
                ]
            ],
            'rain' => [
                '3h' => array_sum($precipitacoes),
            ],
            'wind' => $previsoes[0]['wind'] ?? [],
        ];
    }

    /**
     * Salvar dados climáticos do Open-Meteo no banco
     */
    private function salvarDadosClimaticosOpenMeteo(array $dados, string $cidade, string $estado, string $pais, ?int $projetoId): Clima
    {
        $weatherCode = $dados['weather_code'] ?? 0;
        $condicaoInfo = $this->converterWeatherCodeOpenMeteo($weatherCode);

        $temperaturaMedia = null;
        if ($dados['temperatura_max'] !== null && $dados['temperatura_min'] !== null) {
            $temperaturaMedia = ($dados['temperatura_max'] + $dados['temperatura_min']) / 2;
        }

        return Clima::updateOrCreate(
            [
                'data' => $dados['data']->format('Y-m-d'),
                'cidade' => $cidade,
                'estado' => $estado,
            ],
            [
                'pais' => $pais,
                'temperatura_max' => $dados['temperatura_max'],
                'temperatura_min' => $dados['temperatura_min'],
                'temperatura_media' => $temperaturaMedia,
                'umidade' => null, // Open-Meteo não fornece umidade diária no forecast
                'precipitacao' => $dados['precipitacao'] ?? 0,
                'velocidade_vento' => $dados['velocidade_vento'],
                'direcao_vento' => $this->converterDirecaoVento($dados['direcao_vento'] ?? null),
                'pressao_atmosferica' => null, // Open-Meteo não fornece pressão no forecast diário
                'indice_uv' => null,
                'condicao' => $condicaoInfo['descricao'],
                'descricao' => $condicaoInfo['descricao_completa'],
                'icone' => $condicaoInfo['icone'],
                'fonte_api' => 'openmeteo',
                'dados_completos' => $dados,
                'projeto_id' => $projetoId,
            ]
        );
    }

    /**
     * Converter código de clima do Open-Meteo (WMO) para descrição
     */
    private function converterWeatherCodeOpenMeteo(int $code): array
    {
        // Códigos WMO (World Meteorological Organization)
        $codigos = [
            0 => ['descricao' => 'Céu limpo', 'descricao_completa' => 'Céu limpo', 'icone' => '☀️'],
            1 => ['descricao' => 'Principalmente limpo', 'descricao_completa' => 'Principalmente limpo', 'icone' => '🌤️'],
            2 => ['descricao' => 'Parcialmente nublado', 'descricao_completa' => 'Parcialmente nublado', 'icone' => '⛅'],
            3 => ['descricao' => 'Nublado', 'descricao_completa' => 'Nublado', 'icone' => '☁️'],
            45 => ['descricao' => 'Neblina', 'descricao_completa' => 'Neblina', 'icone' => '🌫️'],
            48 => ['descricao' => 'Neblina com geada', 'descricao_completa' => 'Neblina com geada depositada', 'icone' => '🌫️'],
            51 => ['descricao' => 'Chuva leve', 'descricao_completa' => 'Chuva leve', 'icone' => '🌦️'],
            53 => ['descricao' => 'Chuva moderada', 'descricao_completa' => 'Chuva moderada', 'icone' => '🌧️'],
            55 => ['descricao' => 'Chuva forte', 'descricao_completa' => 'Chuva forte', 'icone' => '🌧️'],
            56 => ['descricao' => 'Chuva congelante leve', 'descricao_completa' => 'Chuva congelante leve', 'icone' => '🌨️'],
            57 => ['descricao' => 'Chuva congelante forte', 'descricao_completa' => 'Chuva congelante forte', 'icone' => '🌨️'],
            61 => ['descricao' => 'Chuva leve', 'descricao_completa' => 'Chuva leve', 'icone' => '🌦️'],
            63 => ['descricao' => 'Chuva moderada', 'descricao_completa' => 'Chuva moderada', 'icone' => '🌧️'],
            65 => ['descricao' => 'Chuva forte', 'descricao_completa' => 'Chuva forte', 'icone' => '🌧️'],
            66 => ['descricao' => 'Chuva congelante leve', 'descricao_completa' => 'Chuva congelante leve', 'icone' => '🌨️'],
            67 => ['descricao' => 'Chuva congelante forte', 'descricao_completa' => 'Chuva congelante forte', 'icone' => '🌨️'],
            71 => ['descricao' => 'Neve leve', 'descricao_completa' => 'Queda de neve leve', 'icone' => '❄️'],
            73 => ['descricao' => 'Neve moderada', 'descricao_completa' => 'Queda de neve moderada', 'icone' => '❄️'],
            75 => ['descricao' => 'Neve forte', 'descricao_completa' => 'Queda de neve forte', 'icone' => '❄️'],
            77 => ['descricao' => 'Grãos de neve', 'descricao_completa' => 'Grãos de neve', 'icone' => '❄️'],
            80 => ['descricao' => 'Pancadas de chuva leve', 'descricao_completa' => 'Pancadas de chuva leve', 'icone' => '🌦️'],
            81 => ['descricao' => 'Pancadas de chuva moderada', 'descricao_completa' => 'Pancadas de chuva moderada', 'icone' => '🌧️'],
            82 => ['descricao' => 'Pancadas de chuva forte', 'descricao_completa' => 'Pancadas de chuva forte', 'icone' => '⛈️'],
            85 => ['descricao' => 'Pancadas de neve leve', 'descricao_completa' => 'Pancadas de neve leve', 'icone' => '❄️'],
            86 => ['descricao' => 'Pancadas de neve forte', 'descricao_completa' => 'Pancadas de neve forte', 'icone' => '❄️'],
            95 => ['descricao' => 'Trovoada', 'descricao_completa' => 'Trovoada', 'icone' => '⛈️'],
            96 => ['descricao' => 'Trovoada com granizo', 'descricao_completa' => 'Trovoada com granizo leve', 'icone' => '⛈️'],
            99 => ['descricao' => 'Trovoada com granizo', 'descricao_completa' => 'Trovoada com granizo forte', 'icone' => '⛈️'],
        ];

        return $codigos[$code] ?? ['descricao' => 'Desconhecido', 'descricao_completa' => 'Condição climática desconhecida', 'icone' => '🌤️'];
    }

    /**
     * Salvar dados climáticos no banco
     */
    private function salvarDadosClimaticos(array $dadosApi, string $cidade, string $estado, string $pais, ?int $projetoId, Carbon $data): Clima
    {
        $main = $dadosApi['main'] ?? [];
        $weather = $dadosApi['weather'][0] ?? [];
        $rain = $dadosApi['rain'] ?? [];
        $wind = $dadosApi['wind'] ?? [];

        $precipitacao = ($rain['3h'] ?? 0) + ($rain['1h'] ?? 0);

        return Clima::updateOrCreate(
            [
                'data' => $data->format('Y-m-d'),
                'cidade' => $cidade,
                'estado' => $estado,
                'projeto_id' => $projetoId,
            ],
            [
                'pais' => $pais,
                'temperatura_max' => $main['temp_max'] ?? $main['temp'] ?? null,
                'temperatura_min' => $main['temp_min'] ?? $main['temp'] ?? null,
                'temperatura_media' => $main['temp'] ?? null,
                'umidade' => $main['humidity'] ?? null,
                'precipitacao' => $precipitacao,
                'velocidade_vento' => $wind['speed'] ?? null,
                'direcao_vento' => $this->converterDirecaoVento($wind['deg'] ?? null),
                'pressao_atmosferica' => $main['pressure'] ?? null,
                'condicao' => $weather['description'] ?? $weather['main'] ?? null,
                'descricao' => $weather['description'] ?? null,
                'icone' => $weather['icon'] ?? null,
                'fonte_api' => 'openweathermap',
                'dados_completos' => $dadosApi,
            ]
        );
    }

    /**
     * Converter graus em direção do vento
     */
    private function converterDirecaoVento(?float $graus): ?string
    {
        if ($graus === null) {
            return null;
        }

        $direcoes = ['N', 'NNE', 'NE', 'ENE', 'E', 'ESE', 'SE', 'SSE', 'S', 'SSW', 'SW', 'WSW', 'W', 'WNW', 'NW', 'NNW'];
        $indice = round($graus / 22.5) % 16;

        return $direcoes[$indice];
    }

    /**
     * Verificar alertas de chuva para os próximos dias
     */
    public function verificarAlertasChuva(?int $projetoId = null): array
    {
        $alertas = [];
        $diasVerificar = 3; // Próximos 3 dias

        // Buscar projetos ativos
        $projetos = $projetoId
            ? Projeto::where('id', $projetoId)->get()
            : Projeto::ativos()->get();

        foreach ($projetos as $projeto) {
            // Buscar previsão para o projeto
            $previsoes = $this->buscarPrevisao(
                $projeto->cidade,
                $projeto->estado,
                'BR',
                $diasVerificar,
                $projeto->id
            );

            foreach ($previsoes as $previsao) {
                if ($previsao->tem_chuva) {
                    $horasRestantes = now()->diffInHours($previsao->data);

                    if ($horasRestantes <= 48) { // Alerta até 48h antes
                        $this->criarAlertaChuva($projeto, $previsao);
                        $alertas[] = [
                            'projeto' => $projeto->nome,
                            'data' => $previsao->data->format('d/m/Y'),
                            'precipitacao' => $previsao->precipitacao,
                            'horas_restantes' => $horasRestantes,
                        ];
                    }
                }
            }
        }

        return $alertas;
    }

    /**
     * Verificar todos os alertas climáticos (chuva, calor, frio, vento, umidade)
     */
    public function verificarAlertasClimaticos(?int $projetoId = null): array
    {
        $alertas = [];
        $diasVerificar = 3; // Próximos 3 dias

        // Buscar projetos ativos
        $projetos = $projetoId
            ? Projeto::where('id', $projetoId)->get()
            : Projeto::ativos()->get();

        foreach ($projetos as $projeto) {
            // Buscar previsão para o projeto
            $previsoes = $this->buscarPrevisao(
                $projeto->cidade,
                $projeto->estado,
                'BR',
                $diasVerificar,
                $projeto->id
            );

            foreach ($previsoes as $previsao) {
                $horasRestantes = now()->diffInHours($previsao->data->startOfDay());

                // Verificar chuva
                if ($previsao->precipitacao > 5 && $horasRestantes <= 48) {
                    $this->criarAlertaChuva($projeto, $previsao);
                    $alertas[] = [
                        'tipo' => 'chuva',
                        'projeto' => $projeto->nome,
                        'data' => $previsao->data->format('d/m/Y'),
                        'precipitacao' => $previsao->precipitacao,
                        'horas_restantes' => $horasRestantes,
                        'severidade' => $previsao->precipitacao > 20 ? 'alta' : 'moderada',
                    ];
                }

                // Verificar calor extremo
                if ($previsao->temperatura_max > 35 && $horasRestantes <= 48) {
                    $this->criarAlertaCalor($projeto, $previsao);
                    $alertas[] = [
                        'tipo' => 'calor',
                        'projeto' => $projeto->nome,
                        'data' => $previsao->data->format('d/m/Y'),
                        'temperatura' => $previsao->temperatura_max,
                        'horas_restantes' => $horasRestantes,
                        'severidade' => $previsao->temperatura_max > 40 ? 'extrema' : 'alta',
                    ];
                }

                // Verificar frio intenso
                if ($previsao->temperatura_min < 10 && $horasRestantes <= 48) {
                    $this->criarAlertaFrio($projeto, $previsao);
                    $alertas[] = [
                        'tipo' => 'frio',
                        'projeto' => $projeto->nome,
                        'data' => $previsao->data->format('d/m/Y'),
                        'temperatura' => $previsao->temperatura_min,
                        'horas_restantes' => $horasRestantes,
                        'severidade' => $previsao->temperatura_min < 5 ? 'extrema' : 'moderada',
                    ];
                }

                // Verificar vento forte
                if ($previsao->velocidade_vento > 50 && $horasRestantes <= 48) {
                    $this->criarAlertaVento($projeto, $previsao);
                    $alertas[] = [
                        'tipo' => 'vento',
                        'projeto' => $projeto->nome,
                        'data' => $previsao->data->format('d/m/Y'),
                        'velocidade' => $previsao->velocidade_vento,
                        'horas_restantes' => $horasRestantes,
                        'severidade' => $previsao->velocidade_vento > 70 ? 'extrema' : 'alta',
                    ];
                }

                // Verificar umidade
                if ($previsao->umidade !== null) {
                    if (($previsao->umidade < 30 || $previsao->umidade > 80) && $horasRestantes <= 48) {
                        $this->criarAlertaUmidade($projeto, $previsao);
                        $alertas[] = [
                            'tipo' => 'umidade',
                            'projeto' => $projeto->nome,
                            'data' => $previsao->data->format('d/m/Y'),
                            'umidade' => $previsao->umidade,
                            'horas_restantes' => $horasRestantes,
                            'severidade' => ($previsao->umidade < 20 || $previsao->umidade > 90) ? 'alta' : 'moderada',
                        ];
                    }
                }
            }
        }

        return $alertas;
    }

    /**
     * Criar notificação de alerta de chuva
     */
    private function criarAlertaChuva(Projeto $projeto, Clima $clima): void
    {
        Notificacao::updateOrCreate(
            [
                'tipo' => 'alerta_chuva',
                'modelo' => get_class($clima),
                'modelo_id' => $clima->id,
                'lida' => false,
            ],
            [
                'user_id' => $projeto->responsavel_id,
                'titulo' => '⚠️ Alerta de Chuva',
                'mensagem' => "Chuva prevista para {$clima->data->format('d/m/Y')} no projeto {$projeto->nome}. Precipitação: {$clima->precipitacao}mm. {$clima->recomendacao_atividade}",
                'cor' => $clima->precipitacao > 20 ? 'danger' : 'warning',
                'icone' => 'fas fa-cloud-rain',
            ]
        );
    }

    /**
     * Criar notificação de alerta de calor extremo
     */
    private function criarAlertaCalor(Projeto $projeto, Clima $clima): void
    {
        $severidade = $clima->temperatura_max > 40 ? 'extrema' : 'alta';
        $recomendacao = $severidade === 'extrema'
            ? 'Evitar atividades externas. Hidratação constante obrigatória. Pausas frequentes.'
            : 'Reduzir atividades externas. Aumentar hidratação e pausas. Proteção solar obrigatória.';

        Notificacao::updateOrCreate(
            [
                'tipo' => 'alerta_calor',
                'modelo' => get_class($clima),
                'modelo_id' => $clima->id,
                'lida' => false,
            ],
            [
                'user_id' => $projeto->responsavel_id,
                'titulo' => '🌡️ Alerta de Calor Extremo',
                'mensagem' => "Temperatura máxima prevista: {$clima->temperatura_max}°C para {$clima->data->format('d/m/Y')} no projeto {$projeto->nome}. {$recomendacao}",
                'cor' => $severidade === 'extrema' ? 'danger' : 'warning',
                'icone' => 'fas fa-thermometer-full',
            ]
        );
    }

    /**
     * Criar notificação de alerta de frio intenso
     */
    private function criarAlertaFrio(Projeto $projeto, Clima $clima): void
    {
        $severidade = $clima->temperatura_min < 5 ? 'extrema' : 'moderada';
        $recomendacao = $severidade === 'extrema'
            ? 'Evitar atividades externas. Risco de hipotermia. Proteção térmica obrigatória.'
            : 'Reduzir atividades externas. Usar roupas adequadas. Pausas em locais aquecidos.';

        Notificacao::updateOrCreate(
            [
                'tipo' => 'alerta_frio',
                'modelo' => get_class($clima),
                'modelo_id' => $clima->id,
                'lida' => false,
            ],
            [
                'user_id' => $projeto->responsavel_id,
                'titulo' => '🧊 Alerta de Frio Intenso',
                'mensagem' => "Temperatura mínima prevista: {$clima->temperatura_min}°C para {$clima->data->format('d/m/Y')} no projeto {$projeto->nome}. {$recomendacao}",
                'cor' => $severidade === 'extrema' ? 'danger' : 'info',
                'icone' => 'fas fa-thermometer-empty',
            ]
        );
    }

    /**
     * Criar notificação de alerta de vento forte
     */
    private function criarAlertaVento(Projeto $projeto, Clima $clima): void
    {
        $severidade = $clima->velocidade_vento > 70 ? 'extrema' : 'alta';
        $recomendacao = $severidade === 'extrema'
            ? 'SUSPENDER atividades externas. Risco de queda de objetos e estruturas. Proteger materiais e equipamentos.'
            : 'Reduzir atividades externas. Cuidado com materiais leves. Proteger estruturas temporárias.';

        Notificacao::updateOrCreate(
            [
                'tipo' => 'alerta_vento',
                'modelo' => get_class($clima),
                'modelo_id' => $clima->id,
                'lida' => false,
            ],
            [
                'user_id' => $projeto->responsavel_id,
                'titulo' => '💨 Alerta de Vento Forte',
                'mensagem' => "Vento forte previsto: {$clima->velocidade_vento} km/h ({$clima->direcao_vento}) para {$clima->data->format('d/m/Y')} no projeto {$projeto->nome}. {$recomendacao}",
                'cor' => $severidade === 'extrema' ? 'danger' : 'warning',
                'icone' => 'fas fa-wind',
            ]
        );
    }

    /**
     * Criar notificação de alerta de umidade
     */
    private function criarAlertaUmidade(Projeto $projeto, Clima $clima): void
    {
        $tipo = $clima->umidade < 30 ? 'baixa' : 'alta';
        $severidade = ($clima->umidade < 20 || $clima->umidade > 90) ? 'alta' : 'moderada';

        $recomendacao = $tipo === 'baixa'
            ? 'Umidade muito baixa pode causar desconforto e problemas respiratórios. Aumentar hidratação.'
            : 'Umidade muito alta pode afetar materiais e causar desconforto. Ventilação adequada.';

        Notificacao::updateOrCreate(
            [
                'tipo' => 'alerta_umidade',
                'modelo' => get_class($clima),
                'modelo_id' => $clima->id,
                'lida' => false,
            ],
            [
                'user_id' => $projeto->responsavel_id,
                'titulo' => $tipo === 'baixa' ? '💧 Alerta de Umidade Baixa' : '💧 Alerta de Umidade Alta',
                'mensagem' => "Umidade {$tipo} prevista: {$clima->umidade}% para {$clima->data->format('d/m/Y')} no projeto {$projeto->nome}. {$recomendacao}",
                'cor' => $severidade === 'alta' ? 'warning' : 'info',
                'icone' => 'fas fa-tint',
            ]
        );
    }

    /**
     * Analisar impacto do clima na produtividade
     */
    public function analisarImpactoProdutividade(int $projetoId, Carbon $dataInicio, Carbon $dataFim): array
    {
        $projeto = Projeto::findOrFail($projetoId);

        // Buscar dados climáticos do período
        $dadosClimaticos = Clima::porProjeto($projetoId)
            ->porPeriodo($dataInicio, $dataFim)
            ->get();

        // Buscar atividades do período
        $atividades = $projeto->atividades()
            ->whereBetween('data_atividade', [$dataInicio, $dataFim])
            ->get();

        $diasComChuva = $dadosClimaticos->filter(fn($c) => $c->tem_chuva)->count();
        $diasTotais = $dadosClimaticos->count();
        $atividadesExternas = $atividades->filter(fn($a) => stripos($a->tipo ?? '', 'extern') !== false)->count();
        $atividadesConcluidas = $atividades->where('status', 'concluido')->count();
        $totalAtividades = $atividades->count();

        $taxaConclusao = $totalAtividades > 0 ? ($atividadesConcluidas / $totalAtividades) * 100 : 0;

        // Calcular impacto estimado
        $impactoEstimado = 0;
        if ($diasComChuva > 0 && $atividadesExternas > 0) {
            // Estimativa: cada dia de chuva reduz 30% da produtividade em atividades externas
            $impactoEstimado = ($diasComChuva / $diasTotais) * 0.3 * $atividadesExternas;
        }

        return [
            'periodo' => [
                'inicio' => $dataInicio->format('d/m/Y'),
                'fim' => $dataFim->format('d/m/Y'),
            ],
            'dados_climaticos' => [
                'dias_totais' => $diasTotais,
                'dias_com_chuva' => $diasComChuva,
                'dias_sem_chuva' => $diasTotais - $diasComChuva,
                'precipitacao_total' => $dadosClimaticos->sum('precipitacao'),
                'temperatura_media' => $dadosClimaticos->avg('temperatura_media'),
            ],
            'atividades' => [
                'total' => $totalAtividades,
                'concluidas' => $atividadesConcluidas,
                'externas' => $atividadesExternas,
                'taxa_conclusao' => round($taxaConclusao, 2),
            ],
            'impacto' => [
                'impacto_estimado' => round($impactoEstimado, 2),
                'atividades_afetadas_estimadas' => round($impactoEstimado),
                'recomendacao' => $diasComChuva > ($diasTotais * 0.3)
                    ? 'Período com muitas chuvas. Considere ajustar cronograma para atividades internas.'
                    : 'Impacto climático dentro do esperado.',
            ],
        ];
    }

    /**
     * Sugerir atividades baseado no clima
     */
    public function sugerirAtividades(Projeto $projeto, Carbon $data): array
    {
        $clima = Clima::porProjeto($projeto->id)
            ->where('data', $data->format('Y-m-d'))
            ->first();

        if (!$clima) {
            // Buscar previsão se não existir
            $this->buscarPrevisao($projeto->cidade, $projeto->estado, 'BR', 1, $projeto->id);
            $clima = Clima::porProjeto($projeto->id)
                ->where('data', $data->format('Y-m-d'))
                ->first();
        }

        if (!$clima) {
            return [
                'sugestoes' => [],
                'mensagem' => 'Não foi possível obter dados climáticos para esta data.',
            ];
        }

        $sugestoes = [];

        if ($clima->tem_chuva) {
            $sugestoes[] = [
                'tipo' => 'interna',
                'titulo' => 'Atividades Internas',
                'descricao' => 'Focar em trabalhos internos, acabamentos, planejamento e documentação.',
                'prioridade' => 'alta',
            ];
            $sugestoes[] = [
                'tipo' => 'protecao',
                'titulo' => 'Proteção de Materiais',
                'descricao' => 'Cobrir e proteger materiais expostos da chuva.',
                'prioridade' => 'urgente',
            ];
        } else {
            $sugestoes[] = [
                'tipo' => 'externa',
                'titulo' => 'Atividades Externas',
                'descricao' => 'Condições favoráveis para trabalhos externos, concretagem, terraplanagem.',
                'prioridade' => 'alta',
            ];
        }

        if ($clima->temperatura_max > 35) {
            $sugestoes[] = [
                'tipo' => 'cuidado',
                'titulo' => 'Cuidados com Calor',
                'descricao' => 'Temperatura muito alta. Aumentar pausas, hidratação e proteção solar da equipe.',
                'prioridade' => 'media',
            ];
        }

        return [
            'clima' => [
                'condicao' => $clima->condicao,
                'temperatura_max' => $clima->temperatura_max,
                'temperatura_min' => $clima->temperatura_min,
                'precipitacao' => $clima->precipitacao,
                'icone' => $clima->condicao_icone,
            ],
            'sugestoes' => $sugestoes,
            'recomendacao' => $clima->recomendacao_atividade,
        ];
    }

    /**
     * Fazer requisição HTTP usando cURL (mais confiável que file_get_contents)
     */
    private function fazerRequisicaoHttp(string $url, int $timeout = 15): ?string
    {
        if (!extension_loaded('curl')) {
            Log::error('Extensão cURL não disponível');
            return null;
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_USERAGENT => 'DiarioObras/1.0',
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
            ],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false || !empty($error)) {
            Log::error('Erro cURL', [
                'url' => $url,
                'error' => $error,
                'http_code' => $httpCode,
            ]);
            return null;
        }

        if ($httpCode >= 400) {
            Log::error('Erro HTTP', [
                'url' => $url,
                'http_code' => $httpCode,
                'response_preview' => substr($response, 0, 200),
            ]);
            return null;
        }

        return $response;
    }
}

