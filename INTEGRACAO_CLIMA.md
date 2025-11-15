# 🌤️ Integração com Clima - Sistema de Diário de Obras

## ✅ Funcionalidade Implementada

Sistema completo de integração com API meteorológica para auxiliar no planejamento e execução de obras.

## 📋 O que foi implementado:

### 1. **Banco de Dados**
- ✅ Migration: `create_dados_climaticos_table`
- ✅ Tabela: `dados_climaticos` com todos os campos necessários
- ✅ Relacionamento com projetos

### 2. **Model Clima**
- ✅ Model completo com scopes e accessors
- ✅ Métodos para verificar condições climáticas
- ✅ Recomendações automáticas de atividades

### 3. **Service ClimaService**
- ✅ Integração com OpenWeatherMap API
- ✅ Busca de previsão do tempo (atual e futura)
- ✅ Sistema de alertas de chuva
- ✅ Análise de impacto na produtividade
- ✅ Sugestões de atividades baseadas no clima

### 4. **Controller ClimaController**
- ✅ Rotas para visualizar previsão
- ✅ Atualização manual de previsão
- ✅ Análise de impacto
- ✅ Sugestões de atividades
- ✅ Verificação de alertas

### 5. **Rotas**
- ✅ `/diario-obras/clima` - Página principal
- ✅ `/diario-obras/clima/atualizar` - Atualizar previsão
- ✅ `/diario-obras/clima/buscar-previsao` - Buscar via AJAX
- ✅ `/diario-obras/clima/analise-impacto` - Análise de impacto
- ✅ `/diario-obras/clima/sugestoes-atividades` - Sugestões
- ✅ `/diario-obras/clima/verificar-alertas` - Alertas

## 🔧 Configuração

### 1. API de Clima Gratuita (SEM API KEY NECESSÁRIA!)

O sistema usa **Open-Meteo** por padrão, que é:
- ✅ **100% Gratuito**
- ✅ **Sem necessidade de API Key**
- ✅ **Sem limites de requisições**
- ✅ **Dados precisos e atualizados**

**Nenhuma configuração necessária!** O sistema já está pronto para usar.

### Opcional: Usar OpenWeatherMap

Se preferir usar OpenWeatherMap (requer API key gratuita):

1. Acesse: https://openweathermap.org/api
2. Crie uma conta gratuita
3. Obtenha sua API Key
4. Adicione no arquivo `.env`:

```env
OPENWEATHERMAP_API_KEY=sua_api_key_aqui
CLIMA_API_FONTE=openweathermap
```

### 2. Executar Migration

```bash
php artisan migrate
```

## 📖 Como Usar

### 1. Visualizar Previsão do Tempo

Acesse: `/diario-obras/clima`

- Selecione um projeto
- O sistema buscará automaticamente a previsão para a cidade do projeto
- Visualize previsão para os próximos 7 dias (padrão)

### 2. Atualizar Previsão Manualmente

Na página de clima, clique em "Atualizar Previsão" para buscar dados mais recentes.

### 3. Alertas de Chuva

O sistema verifica automaticamente alertas de chuva quando:
- Acessa a página de clima
- Atualiza a previsão manualmente

Alertas são criados quando há previsão de chuva nas próximas 48 horas.

### 4. Análise de Impacto

Para analisar o impacto do clima na produtividade:

```
GET /diario-obras/clima/analise-impacto
Parâmetros:
- projeto_id (obrigatório)
- data_inicio (obrigatório)
- data_fim (obrigatório)
```

### 5. Sugestões de Atividades

Para obter sugestões baseadas no clima de uma data específica:

```
GET /diario-obras/clima/sugestoes-atividades
Parâmetros:
- projeto_id (obrigatório)
- data (obrigatório)
```

## 🎯 Funcionalidades Principais

### 1. **API do Tempo para Planejamento** ✅
- Busca previsão atual e futura (até 15 dias)
- Dados completos: temperatura, chuva, vento, umidade, etc.

### 2. **Cronograma Inteligente** ✅
- Sugestões automáticas de atividades baseadas no clima
- Recomendações de proteção de materiais
- Ajuste de atividades externas/internas

### 3. **Alertas de Chuva** ✅
- Notificações automáticas quando há previsão de chuva
- Alertas até 48h antes
- Sugestões de proteção de materiais

### 4. **Análise de Impacto** ✅
- Correlação entre clima e produtividade
- Análise de dias com chuva vs atividades concluídas
- Impacto estimado na produtividade

## 📊 Dados Armazenados

O sistema armazena:
- Temperatura (máx, mín, média)
- Precipitação (mm)
- Umidade (%)
- Velocidade e direção do vento
- Pressão atmosférica
- Índice UV
- Condição climática (sol, nublado, chuva, etc.)
- Dados completos da API (JSON)

## 🔔 Sistema de Alertas

Alertas são criados automaticamente quando:
- Há previsão de chuva nas próximas 48h
- Precipitação > 0mm
- Condição climática indica chuva

Os alertas aparecem:
- Na página de clima
- No sistema de notificações
- Por email (se configurado)

## 💡 Recomendações Automáticas

O sistema fornece recomendações baseadas no clima:

- **Chuva prevista**: "Evitar atividades externas. Focar em trabalhos internos ou proteção de materiais."
- **Temperatura alta (>35°C)**: "Aumentar pausas, hidratação e proteção solar."
- **Temperatura baixa (<5°C)**: "Proteger materiais sensíveis ao frio."
- **Vento forte (>50km/h)**: "Cuidado com materiais leves e estruturas temporárias."

## 🚀 Próximos Passos (Opcional)

1. **Comando Artisan para atualização automática**
   ```bash
   php artisan clima:atualizar
   ```

2. **Agendamento automático** (via cron)
   ```bash
   * * * * * php artisan clima:atualizar
   ```

3. **Integração com dashboard**
   - Widget de clima no dashboard principal
   - Alertas em tempo real

4. **Histórico climático**
   - Análise de tendências
   - Comparação entre períodos

## ⚠️ Importante

- **Open-Meteo**: Sem limites de requisições, totalmente gratuito
- **OpenWeatherMap**: Limite de 60 requisições/min (plano gratuito)
- Dados são armazenados no banco para evitar requisições desnecessárias
- Cache de coordenadas por 24h
- Previsões são atualizadas quando necessário

## 📝 Notas Técnicas

- **API padrão**: Open-Meteo (gratuita, sem API key)
- **API alternativa**: OpenWeatherMap (requer API key gratuita)
- **Geocodificação**: Nominatim (OpenStreetMap) - gratuita, sem API key
- **Formato de dados**: JSON
- **Cache**: Coordenadas (24h), previsões (até 3h)
- **Limite de dias**: 16 dias de previsão (Open-Meteo) ou 5 dias (OpenWeatherMap)

## ✅ Status

Todas as funcionalidades principais foram implementadas e estão prontas para testes!

