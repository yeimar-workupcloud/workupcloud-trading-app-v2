# AlphaVantage SDK - Guía de Uso

Este documento proporciona una guía completa para usar el SDK de AlphaVantage en la aplicación Laravel.

## Tabla de Contenidos

- [Descripción General](#descripción-general)
- [Configuración](#configuración)
- [Métodos de Uso](#métodos-de-uso)
- [API Reference](#api-reference)
- [Ejemplos de Uso](#ejemplos-de-uso)
- [Manejo de Errores](#manejo-de-errores)
- [Testing](#testing)
- [Endpoints Disponibles](#endpoints-disponibles)

## Descripción General

El SDK de AlphaVantage proporciona una interfaz fluida y fácil de usar para interactuar con la API de AlphaVantage. Está diseñado con un patrón builder que permite consultar datos de acciones de manera intuitiva.

### Componentes Principales

- **AlphaVantageClient**: Cliente principal que actúa como punto de entrada
- **StockBuilder**: Constructor fluido para consultas relacionadas con acciones
- **AVSdk Facade**: Facade de Laravel para acceso estático
- **AlphaVantageApiException**: Excepción personalizada para errores de API

## Configuración

### 1. Variables de Entorno

Agrega tu clave API de AlphaVantage al archivo `.env`:

```env
ALPHA_VANTAGE_API_KEY=tu_clave_api_aqui
```

Opcionalmente, puedes configurar la URL base y el timeout:

```env
ALPHA_VANTAGE_BASE_URL=https://www.alphavantage.co/query
ALPHA_VANTAGE_TIMEOUT=30
```

### 2. Archivo de Configuración

El SDK utiliza el archivo `config/alphavantage.php` para su configuración:

```php
return [
    'key' => env('ALPHA_VANTAGE_API_KEY', ''),
    'base_url' => env('ALPHA_VANTAGE_BASE_URL', 'https://www.alphavantage.co/query'),
    'timeout' => (int) env('ALPHA_VANTAGE_TIMEOUT', 30),
];
```

### 3. Service Provider

El `AlphaVantageServiceProvider` está registrado automáticamente y configura el cliente como singleton en el contenedor de servicios de Laravel.

## Métodos de Uso

El SDK ofrece tres formas principales de uso:

### 1. Usando la Facade (Recomendado)

```php
use App\Services\Integrations\AlphaVantage\Facades\AVSdk;

// Obtener cotización de una acción
$quote = AVSdk::stock('AAPL')->quote();

// Obtener datos intraday
$intraday = AVSdk::stock('AAPL')->intraday('5min');
```

### 2. Inyección de Dependencias

```php
use App\Services\Integrations\AlphaVantage\AlphaVantageClient;

class MyService
{
    public function __construct(
        private readonly AlphaVantageClient $alphaVantage
    ) {}

    public function getStockQuote(string $symbol): array
    {
        return $this->alphaVantage->stock($symbol)->quote();
    }
}
```

### 3. Resolución desde el Contenedor

```php
$alphaVantage = app(AlphaVantageClient::class);
$quote = $alphaVantage->stock('AAPL')->quote();
```

## API Reference

### AlphaVantageClient

#### `stock(string $symbol): StockBuilder`

Inicia un constructor fluido para consultas relacionadas con acciones.

**Parámetros:**
- `$symbol` (string): Símbolo de la acción (ej: 'AAPL', 'GOOGL')

**Retorna:** `StockBuilder` - Instancia del constructor para encadenar métodos

**Lanza:** `AlphaVantageApiException` si el símbolo está vacío

**Ejemplo:**
```php
$quote = AVSdk::stock('AAPL')->quote();
```

#### `fake(array $responses = []): HttpFactory`

Método para simular respuestas HTTP en tests. Pasa a través del método `fake()` de Laravel HTTP Client.

**Parámetros:**
- `$responses` (array): Array de respuestas simuladas (opcional)

**Retorna:** `HttpFactory` - Instancia del factory HTTP

**Ejemplo:**
```php
AVSdk::fake([
    '*' => Http::response(['Global Quote' => ['05. price' => '150.25']]),
]);
```

### StockBuilder

El `StockBuilder` proporciona métodos para consultar datos de acciones, cotizaciones y datos históricos.

#### `quote(): array`

Obtiene la cotización global más reciente (Global Quote) de una acción.

**Retorna:** `array` - Datos de la cotización con campos:
- `01. symbol`: Símbolo de la acción
- `02. open`: Precio de apertura
- `03. high`: Precio máximo del día
- `04. low`: Precio mínimo del día
- `05. price`: Precio actual/último precio
- `06. volume`: Volumen de transacciones
- `07. latest trading day`: Fecha del último día de trading
- `08. previous close`: Precio de cierre anterior
- `09. change`: Cambio en precio
- `10. change percent`: Cambio porcentual

**Ejemplo:**
```php
$quote = AVSdk::stock('AAPL')->quote();

echo "Precio actual: $" . $quote['05. price'] . "\n";
echo "Cambio: " . $quote['10. change percent'] . "%\n";
echo "Volumen: " . $quote['06. volume'] . "\n";
```

#### `intraday(string $interval = '5min'): array`

Obtiene datos históricos intradía (intraday) de una acción.

**Parámetros:**
- `$interval` (string): Intervalo de tiempo. Valores válidos:
  - `'1min'` - 1 minuto
  - `'5min'` - 5 minutos (por defecto)
  - `'15min'` - 15 minutos
  - `'30min'` - 30 minutos
  - `'60min'` - 60 minutos

**Retorna:** `array` - Datos históricos intradía con estructura:
```php
[
    'Meta Data' => [
        '1. Information' => '...',
        '2. Symbol' => 'AAPL',
        '3. Last Refreshed' => '...',
        '4. Interval' => '5min',
        '5. Output Size' => 'Compact',
        '6. Time Zone' => 'US/Eastern',
    ],
    'Time Series (5min)' => [
        '2024-01-01 16:00:00' => [
            '1. open' => '150.00',
            '2. high' => '151.00',
            '3. low' => '149.50',
            '4. close' => '150.75',
            '5. volume' => '1000000',
        ],
        // ... más datos
    ],
]
```

**Ejemplo:**
```php
// Obtener datos de 5 minutos
$intraday = AVSdk::stock('AAPL')->intraday('5min');

// Obtener datos de 1 minuto
$intraday1min = AVSdk::stock('AAPL')->intraday('1min');

// Procesar datos
$timeSeries = $intraday['Time Series (5min)'] ?? [];
foreach ($timeSeries as $timestamp => $data) {
    echo "Fecha: {$timestamp}\n";
    echo "Apertura: {$data['1. open']}\n";
    echo "Cierre: {$data['4. close']}\n\n";
}
```

#### `daily(string $outputSize = 'compact'): array`

Obtiene datos históricos diarios de una acción.

**Parámetros:**
- `$outputSize` (string): Tamaño de la salida:
  - `'compact'` - Últimos 100 puntos de datos (por defecto)
  - `'full'` - Datos históricos completos (hasta 20 años)

**Retorna:** `array` - Datos históricos diarios con estructura:
```php
[
    'Meta Data' => [
        '1. Information' => 'Daily Prices (open, high, low, close) and Volumes',
        '2. Symbol' => 'AAPL',
        '3. Last Refreshed' => '2024-01-01',
        '4. Output Size' => 'Compact',
        '5. Time Zone' => 'US/Eastern',
    ],
    'Time Series (Daily)' => [
        '2024-01-01' => [
            '1. open' => '150.00',
            '2. high' => '152.00',
            '3. low' => '149.50',
            '4. close' => '151.25',
            '5. volume' => '50000000',
        ],
        // ... más datos
    ],
]
```

**Ejemplo:**
```php
// Obtener datos diarios compactos (últimos 100 días)
$daily = AVSdk::stock('AAPL')->daily('compact');

// Obtener datos históricos completos
$fullHistory = AVSdk::stock('AAPL')->daily('full');

// Procesar datos
$timeSeries = $daily['Time Series (Daily)'] ?? [];
foreach ($timeSeries as $date => $data) {
    echo "Fecha: {$date}\n";
    echo "Apertura: {$data['1. open']}\n";
    echo "Cierre: {$data['4. close']}\n";
    echo "Volumen: {$data['5. volume']}\n\n";
}
```

## Ejemplos de Uso

### Ejemplo 1: Obtener Cotización Simple

```php
use App\Services\Integrations\AlphaVantage\Facades\AVSdk;

$quote = AVSdk::stock('AAPL')->quote();

echo "Símbolo: {$quote['01. symbol']}\n";
echo "Precio actual: $" . $quote['05. price'] . "\n";
echo "Cambio: {$quote['09. change']} ({$quote['10. change percent']})\n";
echo "Volumen: {$quote['06. volume']}\n";
```

### Ejemplo 2: Obtener Datos Intradía

```php
// Obtener datos de 5 minutos
$intraday = AVSdk::stock('TSLA')->intraday('5min');

$timeSeries = $intraday['Time Series (5min)'] ?? [];

// Obtener el último precio
$lastTimestamp = array_key_first($timeSeries);
$lastData = $timeSeries[$lastTimestamp];

echo "Último precio: $" . $lastData['4. close'] . "\n";
echo "Timestamp: {$lastTimestamp}\n";
```

### Ejemplo 3: Obtener Datos Históricos Diarios

```php
// Obtener últimos 100 días
$daily = AVSdk::stock('MSFT')->daily('compact');

// Obtener historial completo
$fullHistory = AVSdk::stock('MSFT')->daily('full');

$timeSeries = $daily['Time Series (Daily)'] ?? [];

// Calcular promedio de cierre de los últimos 30 días
$closes = [];
$count = 0;
foreach ($timeSeries as $data) {
    if ($count >= 30) {
        break;
    }
    $closes[] = (float) $data['4. close'];
    $count++;
}

$averageClose = array_sum($closes) / count($closes);
echo "Promedio de cierre (30 días): $" . number_format($averageClose, 2) . "\n";
```

### Ejemplo 4: Monitoreo de Múltiples Acciones

```php
use App\Services\Integrations\AlphaVantage\Facades\AVSdk;

$symbols = ['AAPL', 'GOOGL', 'MSFT', 'TSLA', 'AMZN'];

$quotes = [];
foreach ($symbols as $symbol) {
    try {
        $quote = AVSdk::stock($symbol)->quote();
        $quotes[$symbol] = [
            'price' => $quote['05. price'] ?? 'N/A',
            'change' => $quote['10. change percent'] ?? 'N/A',
            'volume' => $quote['06. volume'] ?? 'N/A',
        ];
    } catch (\Exception $e) {
        // Manejar error
        $quotes[$symbol] = ['error' => $e->getMessage()];
    }
}

// Procesar resultados
foreach ($quotes as $symbol => $data) {
    if (isset($data['error'])) {
        echo "{$symbol}: Error - {$data['error']}\n";
    } else {
        echo "{$symbol}: \${$data['price']} ({$data['change']})\n";
    }
}
```

### Ejemplo 5: Uso en un Service

```php
namespace App\Services;

use App\Services\Integrations\AlphaVantage\Facades\AVSdk;

final readonly class StockAnalysisService
{
    public function getStockData(string $symbol): array
    {
        // Obtener cotización actual
        $quote = AVSdk::stock($symbol)->quote();
        
        // Obtener datos intradía (últimas horas)
        $intraday = AVSdk::stock($symbol)->intraday('15min');
        
        // Obtener datos diarios (últimos 100 días)
        $daily = AVSdk::stock($symbol)->daily('compact');
        
        return [
            'quote' => $quote,
            'intraday' => $intraday,
            'daily' => $daily,
        ];
    }
    
    public function calculatePriceChange(string $symbol): ?float
    {
        $quote = AVSdk::stock($symbol)->quote();
        
        if (!isset($quote['05. price']) || !isset($quote['08. previous close'])) {
            return null;
        }
        
        $currentPrice = (float) $quote['05. price'];
        $previousClose = (float) $quote['08. previous close'];
        
        return (($currentPrice - $previousClose) / $previousClose) * 100;
    }
    
    public function getLatestIntradayPrice(string $symbol, string $interval = '5min'): ?float
    {
        $intraday = AVSdk::stock($symbol)->intraday($interval);
        $timeSeriesKey = "Time Series ({$interval})";
        $timeSeries = $intraday[$timeSeriesKey] ?? [];
        
        if (empty($timeSeries)) {
            return null;
        }
        
        // El primer elemento es el más reciente
        $lastTimestamp = array_key_first($timeSeries);
        $lastData = $timeSeries[$lastTimestamp];
        
        return (float) $lastData['4. close'];
    }
}
```

### Ejemplo 6: Análisis de Tendencia

```php
use App\Services\Integrations\AlphaVantage\Facades\AVSdk;

function analyzeTrend(string $symbol): string
{
    $daily = AVSdk::stock($symbol)->daily('compact');
    $timeSeries = $daily['Time Series (Daily)'] ?? [];
    
    if (count($timeSeries) < 5) {
        return 'insufficient_data';
    }
    
    // Obtener los últimos 5 días
    $recentDays = array_slice($timeSeries, 0, 5, true);
    $closes = [];
    
    foreach ($recentDays as $data) {
        $closes[] = (float) $data['4. close'];
    }
    
    // Calcular tendencia
    $firstClose = $closes[0];
    $lastClose = $closes[count($closes) - 1];
    $change = (($lastClose - $firstClose) / $firstClose) * 100;
    
    if ($change > 2) {
        return 'bullish';
    } elseif ($change < -2) {
        return 'bearish';
    }
    
    return 'neutral';
}

$trend = analyzeTrend('AAPL');
echo "Tendencia de AAPL: {$trend}\n";
```

## Manejo de Errores

El SDK lanza `AlphaVantageApiException` cuando ocurre un error en la API.

### Captura de Errores

```php
use App\Services\Integrations\AlphaVantage\Exceptions\AlphaVantageApiException;
use App\Services\Integrations\AlphaVantage\Facades\AVSdk;

try {
    $quote = AVSdk::stock('AAPL')->quote();
} catch (AlphaVantageApiException $e) {
    // Manejar error de API
    logger()->error('AlphaVantage API Error', [
        'message' => $e->getMessage(),
        'code' => $e->getCode(),
    ]);
    
    // $e->getCode() contiene el código de estado HTTP (si aplica)
    // $e->getMessage() contiene el mensaje de error
}
```

### Códigos de Error Comunes

- **400**: Solicitud inválida (parámetros incorrectos)
- **401**: No autorizado (API key inválida o faltante)
- **429**: Límite de tasa excedido (rate limit)
- **500**: Error interno del servidor de AlphaVantage

### Errores Específicos de la API

AlphaVantage puede retornar errores en el formato `{'Error Message': 'mensaje'}` o `{'Note': 'mensaje'}`. El SDK detecta estos errores automáticamente y lanza una `AlphaVantageApiException`.

**Ejemplo:**
```php
try {
    $quote = AVSdk::stock('INVALID_SYMBOL')->quote();
} catch (AlphaVantageApiException $e) {
    // El error será capturado y lanzado como excepción
    echo "Error: " . $e->getMessage();
}
```

### Rate Limiting

AlphaVantage tiene límites estrictos de tasa:
- **Free Plan**: 5 llamadas por minuto, 500 por día
- **Premium Plans**: Límites más altos según el plan

Si excedes el límite, la API retornará un mensaje de error que el SDK detectará automáticamente:

```php
try {
    $quote = AVSdk::stock('AAPL')->quote();
} catch (AlphaVantageApiException $e) {
    if (str_contains($e->getMessage(), 'rate limit')) {
        // Esperar antes de reintentar
        sleep(60);
    }
}
```

## Testing

El SDK incluye soporte para testing mediante el método `fake()`.

### Ejemplo de Test

```php
use App\Services\Integrations\AlphaVantage\Facades\AVSdk;
use Illuminate\Support\Facades\Http;

test('gets stock quote correctly', function () {
    // Simular respuesta de la API
    AVSdk::fake([
        '*' => Http::response([
            'Global Quote' => [
                '01. symbol' => 'AAPL',
                '05. price' => '150.25',
                '10. change percent' => '1.25%',
                '06. volume' => '50000000',
            ],
        ]),
    ]);

    $quote = AVSdk::stock('AAPL')->quote();

    expect($quote['01. symbol'])->toBe('AAPL');
    expect($quote['05. price'])->toBe('150.25');
});
```

### Test con Datos Intradía

```php
test('gets intraday data correctly', function () {
    AVSdk::fake([
        '*' => Http::response([
            'Meta Data' => [
                '2. Symbol' => 'AAPL',
                '4. Interval' => '5min',
            ],
            'Time Series (5min)' => [
                '2024-01-01 16:00:00' => [
                    '1. open' => '150.00',
                    '4. close' => '150.25',
                    '5. volume' => '1000000',
                ],
            ],
        ]),
    ]);

    $intraday = AVSdk::stock('AAPL')->intraday('5min');

    expect($intraday['Meta Data']['2. Symbol'])->toBe('AAPL');
    expect($intraday['Time Series (5min)'])->toBeArray();
});
```

### Test con Rate Limit

```php
test('handles rate limit error', function () {
    AVSdk::fake([
        '*' => Http::response([
            'Note' => 'Thank you for using Alpha Vantage! Our standard API call frequency is 5 calls per minute and 500 calls per day. Please visit https://www.alphavantage.co/premium/ if you would like to target a higher API call frequency.',
        ]),
    ]);

    AVSdk::stock('AAPL')->quote();
})->throws(\App\Services\Integrations\AlphaVantage\Exceptions\AlphaVantageApiException::class);
```

## Endpoints Disponibles

El SDK actualmente soporta los siguientes endpoints de la API de AlphaVantage:

### Stock Endpoints

1. **Global Quote** (`function=GLOBAL_QUOTE`)
   - Obtiene la cotización global más reciente
   - Método: `quote()`

2. **Intraday Time Series** (`function=TIME_SERIES_INTRADAY`)
   - Obtiene datos históricos intradía
   - Método: `intraday(string $interval = '5min')`
   - Intervalos: `1min`, `5min`, `15min`, `30min`, `60min`

3. **Daily Time Series** (`function=TIME_SERIES_DAILY`)
   - Obtiene datos históricos diarios
   - Método: `daily(string $outputSize = 'compact')`
   - Tamaños: `compact` (100 días), `full` (historial completo)

## Mejores Prácticas

1. **Maneja Errores**: Siempre envuelve las llamadas en try-catch para manejar errores de API
2. **Respeta Rate Limits**: AlphaVantage tiene límites estrictos, implementa retry logic con delays
3. **Cachea Respuestas**: Considera cachear respuestas para reducir llamadas a la API
4. **Valida Símbolos**: Asegúrate de que los símbolos estén en mayúsculas antes de hacer la solicitud
5. **Usa Output Size Apropiado**: Usa `compact` cuando solo necesites datos recientes
6. **Testing**: Usa `fake()` para tests y evitar llamadas reales a la API
7. **Maneja Datos Vacíos**: Verifica que los datos no estén vacíos antes de procesarlos
8. **Planifica Llamadas**: Para múltiples símbolos, distribuye las llamadas en el tiempo para evitar rate limits

## Límites de la API

AlphaVantage tiene diferentes límites según el plan:

- **Free Plan**: 
  - 5 llamadas por minuto
  - 500 llamadas por día
- **Premium Plans**: 
  - Límites más altos según el plan contratado
  - Consulta [AlphaVantage Premium](https://www.alphavantage.co/premium/) para más detalles

### Implementación de Rate Limiting

El SDK no implementa rate limiting automático, pero puedes implementarlo:

```php
use Illuminate\Support\Facades\Cache;
use App\Services\Integrations\AlphaVantage\Facades\AVSdk;

function getQuoteWithRateLimit(string $symbol): array
{
    $cacheKey = "alphavantage_rate_limit";
    
    // Verificar si estamos en el límite
    $calls = Cache::get($cacheKey, 0);
    if ($calls >= 5) {
        // Esperar hasta el siguiente minuto
        sleep(60);
        Cache::forget($cacheKey);
    }
    
    // Incrementar contador
    Cache::put($cacheKey, $calls + 1, 60); // 60 segundos
    
    return AVSdk::stock($symbol)->quote();
}
```

## Soporte

Para más información sobre la API de AlphaVantage, consulta la [documentación oficial](https://www.alphavantage.co/documentation/).

