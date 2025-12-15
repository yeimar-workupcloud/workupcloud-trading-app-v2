# Finnhub SDK - Guía de Uso

Este documento proporciona una guía completa para usar el SDK de Finnhub en la aplicación Laravel.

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

El SDK de Finnhub proporciona una interfaz fluida y fácil de usar para interactuar con la API de Finnhub. Está diseñado con un patrón builder que permite construir solicitudes de manera intuitiva.

### Componentes Principales

- **FinnhubClient**: Cliente principal que actúa como punto de entrada
- **StockBuilder**: Constructor fluido para consultas relacionadas con acciones
- **Finnhub Facade**: Facade de Laravel para acceso estático
- **FinnhubApiException**: Excepción personalizada para errores de API

## Configuración

### 1. Variables de Entorno

Agrega tu clave API de Finnhub al archivo `.env`:

```env
FINNHUB_API_KEY=tu_clave_api_aqui
```

Opcionalmente, puedes configurar la URL base y el timeout:

```env
FINNHUB_API_BASE_URL=https://finnhub.io/api/v1
FINNHUB_TIMEOUT=10
```

### 2. Archivo de Configuración

El SDK utiliza el archivo `config/finnhub.php` para su configuración:

```php
return [
    'key' => env('FINNHUB_API_KEY'),
    'base_url' => env('FINNHUB_API_BASE_URL', 'https://finnhub.io/api/v1'),
    'timeout' => 10,
];
```

### 3. Service Provider

El `FinnhubServiceProvider` está registrado automáticamente y configura el cliente como singleton en el contenedor de servicios de Laravel.

## Métodos de Uso

El SDK ofrece tres formas principales de uso:

### 1. Usando la Facade (Recomendado)

```php
use App\Services\Integrations\Finnhub\Facades\Finnhub;

// Obtener cotización de una acción
$quote = Finnhub::stock()->getQuote('AAPL');

// Obtener noticias de una empresa
$news = Finnhub::stock()->getCompanyNews('AAPL', now()->subDays(7), now());
```

### 2. Inyección de Dependencias

```php
use App\Services\Integrations\Finnhub\FinnhubClient;

class MyService
{
    public function __construct(
        private readonly FinnhubClient $finnhub
    ) {}

    public function getStockQuote(string $symbol): array
    {
        return $this->finnhub->stock()->getQuote($symbol);
    }
}
```

### 3. Resolución desde el Contenedor

```php
$finnhub = app(FinnhubClient::class);
$quote = $finnhub->stock()->getQuote('AAPL');
```

## API Reference

### FinnhubClient

#### `stock(): StockBuilder`

Inicia un constructor fluido para consultas relacionadas con acciones.

**Retorna:** `StockBuilder` - Instancia del constructor para encadenar métodos

**Ejemplo:**
```php
$quote = Finnhub::stock()->getQuote('AAPL');
```

#### `fake(array $responses = []): HttpFactory`

Método para simular respuestas HTTP en tests. Pasa a través del método `fake()` de Laravel HTTP Client.

**Parámetros:**
- `$responses` (array): Array de respuestas simuladas (opcional)

**Retorna:** `HttpFactory` - Instancia del factory HTTP

**Ejemplo:**
```php
Finnhub::fake([
    'quote' => Http::response(['c' => 150.25, 'h' => 152.00]),
]);
```

### StockBuilder

El `StockBuilder` proporciona métodos para consultar datos de acciones, cotizaciones, velas históricas y noticias.

#### `getQuote(string $symbol): array`

Obtiene la cotización en tiempo real (o el último cierre) para un símbolo.

**Parámetros:**
- `$symbol` (string): Símbolo de la acción (ej: 'AAPL', 'GOOGL')

**Retorna:** `array` - Datos de la cotización con campos:
- `c`: Precio actual/último cierre
- `h`: Precio máximo del día
- `l`: Precio mínimo del día
- `o`: Precio de apertura
- `pc`: Precio de cierre anterior
- `t`: Timestamp

**Ejemplo:**
```php
$quote = Finnhub::stock()->getQuote('AAPL');
// ['c' => 150.25, 'h' => 152.00, 'l' => 149.50, 'o' => 150.00, 'pc' => 149.75, 't' => 1234567890]
```

#### `getCandles(string $symbol, string $resolution, Carbon $from, Carbon $to): array`

Obtiene datos históricos de velas (candlesticks) para un símbolo.

**Parámetros:**
- `$symbol` (string): Símbolo de la acción
- `$resolution` (string): Resolución del intervalo. Usa las constantes:
  - `StockBuilder::RESOLUTION_1_MINUTE` - '1'
  - `StockBuilder::RESOLUTION_5_MINUTES` - '5'
  - `StockBuilder::RESOLUTION_30_MINUTES` - '30'
  - `StockBuilder::RESOLUTION_DAILY` - 'D'
  - `StockBuilder::RESOLUTION_WEEKLY` - 'W'
  - `StockBuilder::RESOLUTION_MONTHLY` - 'M'
- `$from` (Carbon): Fecha de inicio
- `$to` (Carbon): Fecha de fin

**Retorna:** `array` - Datos de velas con campos:
- `c`: Array de precios de cierre
- `h`: Array de precios máximos
- `l`: Array de precios mínimos
- `o`: Array de precios de apertura
- `t`: Array de timestamps
- `s`: Estado ('ok' o 'no_data')

**Ejemplo:**
```php
use App\Services\Integrations\Finnhub\Builders\StockBuilder;
use App\Services\Integrations\Finnhub\Facades\Finnhub;
use Illuminate\Support\Carbon;

$candles = Finnhub::stock()->getCandles(
    'AAPL',
    StockBuilder::RESOLUTION_DAILY,
    Carbon::now()->subDays(30),
    Carbon::now()
);
```

#### `getCompanyNews(string $symbol, Carbon $from, Carbon $to): array`

Obtiene noticias de una empresa entre dos fechas.

**Parámetros:**
- `$symbol` (string): Símbolo de la empresa
- `$from` (Carbon): Fecha de inicio (formato: YYYY-MM-DD)
- `$to` (Carbon): Fecha de fin (formato: YYYY-MM-DD)

**Retorna:** `array` - Array de artículos de noticias con campos:
- `category`: Categoría de la noticia
- `datetime`: Timestamp de publicación
- `headline`: Título de la noticia
- `id`: ID único de la noticia
- `image`: URL de la imagen
- `related`: Símbolos relacionados
- `source`: Fuente de la noticia
- `summary`: Resumen del artículo
- `url`: URL del artículo completo

**Ejemplo:**
```php
use App\Services\Integrations\Finnhub\Facades\Finnhub;
use Illuminate\Support\Carbon;

$news = Finnhub::stock()->getCompanyNews(
    'AAPL',
    Carbon::now()->subDays(7),
    Carbon::now()
);

foreach ($news as $article) {
    echo $article['headline'] . "\n";
    echo $article['summary'] . "\n";
    echo $article['url'] . "\n\n";
}
```

#### `getGeneralNews(string $category = 'general'): array`

Obtiene noticias generales del mercado por categoría.

**Parámetros:**
- `$category` (string): Categoría de noticias. Valores comunes:
  - `'general'`: Noticias generales del mercado
  - `'forex'`: Noticias de divisas
  - `'crypto'`: Noticias de criptomonedas
  - `'merger'`: Noticias de fusiones y adquisiciones

**Retorna:** `array` - Array de artículos de noticias (mismo formato que `getCompanyNews`)

**Ejemplo:**
```php
// Noticias generales
$generalNews = Finnhub::stock()->getGeneralNews('general');

// Noticias de criptomonedas
$cryptoNews = Finnhub::stock()->getGeneralNews('crypto');
```

## Ejemplos de Uso

### Ejemplo 1: Obtener Cotización Simple

```php
use App\Services\Integrations\Finnhub\Facades\Finnhub;

$quote = Finnhub::stock()->getQuote('AAPL');

echo "Precio actual: $" . $quote['c'] . "\n";
echo "Precio máximo: $" . $quote['h'] . "\n";
echo "Precio mínimo: $" . $quote['l'] . "\n";
```

### Ejemplo 2: Obtener Datos Históricos (Velas)

```php
use App\Services\Integrations\Finnhub\Builders\StockBuilder;
use App\Services\Integrations\Finnhub\Facades\Finnhub;
use Illuminate\Support\Carbon;

$candles = Finnhub::stock()->getCandles(
    'AAPL',
    StockBuilder::RESOLUTION_DAILY,
    Carbon::now()->subMonths(3),
    Carbon::now()
);

if (!empty($candles)) {
    $closes = $candles['c'];
    $highs = $candles['h'];
    $lows = $candles['l'];
    $opens = $candles['o'];
    $timestamps = $candles['t'];
    
    // Procesar datos históricos
    foreach ($closes as $index => $close) {
        $date = Carbon::createFromTimestamp($timestamps[$index]);
        echo "Fecha: {$date->format('Y-m-d')}, Cierre: $close\n";
    }
}
```

### Ejemplo 3: Obtener Noticias de una Empresa

```php
use App\Services\Integrations\Finnhub\Facades\Finnhub;
use Illuminate\Support\Carbon;

$news = Finnhub::stock()->getCompanyNews(
    'TSLA',
    Carbon::now()->subDays(7),
    Carbon::now()
);

foreach ($news as $article) {
    echo "Título: {$article['headline']}\n";
    echo "Fuente: {$article['source']}\n";
    echo "Fecha: " . Carbon::createFromTimestamp($article['datetime'])->format('Y-m-d H:i') . "\n";
    echo "Resumen: {$article['summary']}\n";
    echo "URL: {$article['url']}\n\n";
}
```

### Ejemplo 4: Obtener Noticias Generales del Mercado

```php
use App\Services\Integrations\Finnhub\Facades\Finnhub;

// Noticias generales
$generalNews = Finnhub::stock()->getGeneralNews('general');

// Noticias de criptomonedas
$cryptoNews = Finnhub::stock()->getGeneralNews('crypto');

// Procesar noticias
foreach ($generalNews as $news) {
    echo "{$news['headline']}\n";
    echo "{$news['summary']}\n\n";
}
```

### Ejemplo 5: Uso en un Service

```php
namespace App\Services;

use App\Services\Integrations\Finnhub\Builders\StockBuilder;
use App\Services\Integrations\Finnhub\Facades\Finnhub;
use Illuminate\Support\Carbon;

final readonly class StockAnalysisService
{
    public function getStockData(string $symbol): array
    {
        // Obtener cotización actual
        $quote = Finnhub::stock()->getQuote($symbol);
        
        // Obtener datos históricos (últimos 30 días)
        $candles = Finnhub::stock()->getCandles(
            $symbol,
            StockBuilder::RESOLUTION_DAILY,
            Carbon::now()->subDays(30),
            Carbon::now()
        );
        
        // Obtener noticias recientes
        $news = Finnhub::stock()->getCompanyNews(
            $symbol,
            Carbon::now()->subDays(7),
            Carbon::now()
        );
        
        return [
            'quote' => $quote,
            'historical' => $candles,
            'news' => $news,
        ];
    }
    
    public function calculatePriceChange(string $symbol): ?float
    {
        $quote = Finnhub::stock()->getQuote($symbol);
        
        if (!isset($quote['c']) || !isset($quote['pc'])) {
            return null;
        }
        
        $currentPrice = $quote['c'];
        $previousClose = $quote['pc'];
        
        return (($currentPrice - $previousClose) / $previousClose) * 100;
    }
}
```

### Ejemplo 6: Monitoreo de Múltiples Acciones

```php
use App\Services\Integrations\Finnhub\Facades\Finnhub;

$symbols = ['AAPL', 'GOOGL', 'MSFT', 'TSLA', 'AMZN'];

$quotes = [];
foreach ($symbols as $symbol) {
    try {
        $quote = Finnhub::stock()->getQuote($symbol);
        $quotes[$symbol] = [
            'price' => $quote['c'],
            'change' => $quote['c'] - $quote['pc'],
            'change_percent' => (($quote['c'] - $quote['pc']) / $quote['pc']) * 100,
        ];
    } catch (\Exception $e) {
        // Manejar error
        continue;
    }
}

// Procesar resultados
foreach ($quotes as $symbol => $data) {
    echo "{$symbol}: \${$data['price']} ({$data['change_percent']}%)\n";
}
```

## Manejo de Errores

El SDK lanza `FinnhubApiException` cuando ocurre un error en la API.

### Captura de Errores

```php
use App\Services\Integrations\Finnhub\Exceptions\FinnhubApiException;
use App\Services\Integrations\Finnhub\Facades\Finnhub;

try {
    $quote = Finnhub::stock()->getQuote('AAPL');
} catch (FinnhubApiException $e) {
    // Manejar error de API
    logger()->error('Finnhub API Error', [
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
- **500**: Error interno del servidor de Finnhub

### Errores Específicos de la API

Finnhub puede retornar errores en el formato `{'error': 'mensaje'}`. El SDK detecta estos errores automáticamente y lanza una `FinnhubApiException`.

**Ejemplo:**
```php
try {
    $quote = Finnhub::stock()->getQuote('INVALID_SYMBOL');
} catch (FinnhubApiException $e) {
    // El error será capturado y lanzado como excepción
    echo "Error: " . $e->getMessage();
}
```

## Testing

El SDK incluye soporte para testing mediante el método `fake()`.

### Ejemplo de Test

```php
use App\Services\Integrations\Finnhub\Facades\Finnhub;
use Illuminate\Support\Facades\Http;

test('gets stock quote correctly', function () {
    // Simular respuesta de la API
    Finnhub::fake([
        'quote' => Http::response([
            'c' => 150.25,
            'h' => 152.00,
            'l' => 149.50,
            'o' => 150.00,
            'pc' => 149.75,
            't' => 1234567890,
        ]),
    ]);

    $quote = Finnhub::stock()->getQuote('AAPL');

    expect($quote['c'])->toBe(150.25);
    expect($quote['h'])->toBe(152.00);
});
```

### Test con Múltiples Endpoints

```php
test('handles multiple API calls', function () {
    Finnhub::fake([
        'quote' => Http::response(['c' => 150.25, 'h' => 152.00]),
        'company-news' => Http::response([
            [
                'headline' => 'Test News',
                'summary' => 'Test Summary',
                'url' => 'https://example.com',
            ],
        ]),
    ]);

    $quote = Finnhub::stock()->getQuote('AAPL');
    $news = Finnhub::stock()->getCompanyNews('AAPL', now()->subDays(7), now());

    expect($quote['c'])->toBe(150.25);
    expect($news)->toHaveCount(1);
    expect($news[0]['headline'])->toBe('Test News');
});
```

### Test con URLs Completas

```php
test('can fake with full URLs', function () {
    Finnhub::fake([
        'https://finnhub.io/api/v1/quote?symbol=AAPL' => Http::response(['c' => 150.25]),
    ]);

    $quote = Finnhub::stock()->getQuote('AAPL');
    expect($quote['c'])->toBe(150.25);
});
```

## Endpoints Disponibles

El SDK actualmente soporta los siguientes endpoints de la API de Finnhub:

### Stock Endpoints

1. **Quote** (`/quote`)
   - Obtiene la cotización en tiempo real de una acción
   - Método: `getQuote(string $symbol)`

2. **Candles** (`/stock/candle`)
   - Obtiene datos históricos de velas
   - Método: `getCandles(string $symbol, string $resolution, Carbon $from, Carbon $to)`

3. **Company News** (`/company-news`)
   - Obtiene noticias de una empresa específica
   - Método: `getCompanyNews(string $symbol, Carbon $from, Carbon $to)`

4. **General News** (`/news`)
   - Obtiene noticias generales del mercado por categoría
   - Método: `getGeneralNews(string $category = 'general')`

### Resoluciones Disponibles

Para datos históricos (candles), puedes usar las siguientes constantes:

- `StockBuilder::RESOLUTION_1_MINUTE` - '1' - 1 minuto
- `StockBuilder::RESOLUTION_5_MINUTES` - '5' - 5 minutos
- `StockBuilder::RESOLUTION_30_MINUTES` - '30' - 30 minutos
- `StockBuilder::RESOLUTION_DAILY` - 'D' - Diario
- `StockBuilder::RESOLUTION_WEEKLY` - 'W' - Semanal
- `StockBuilder::RESOLUTION_MONTHLY` - 'M' - Mensual

### Categorías de Noticias

Para noticias generales, puedes usar las siguientes categorías:

- `'general'` - Noticias generales del mercado
- `'forex'` - Noticias de divisas
- `'crypto'` - Noticias de criptomonedas
- `'merger'` - Noticias de fusiones y adquisiciones

## Mejores Prácticas

1. **Maneja Errores**: Siempre envuelve las llamadas en try-catch para manejar errores de API
2. **Cachea Respuestas**: Considera cachear respuestas para reducir costos y mejorar rendimiento
3. **Respeta Rate Limits**: Finnhub tiene límites de tasa, implementa retry logic si es necesario
4. **Valida Símbolos**: Asegúrate de que los símbolos estén en mayúsculas antes de hacer la solicitud
5. **Usa Constantes**: Usa las constantes de resolución en lugar de strings mágicos
6. **Testing**: Usa `fake()` para tests y evitar llamadas reales a la API
7. **Fechas**: Usa Carbon para manejar fechas de manera consistente

## Límites de la API

Finnhub tiene diferentes límites según el plan:

- **Free Plan**: 60 llamadas/minuto
- **Basic Plan**: 100 llamadas/minuto
- **Professional Plan**: 300 llamadas/minuto

El SDK no implementa rate limiting automático, pero puedes implementarlo usando Laravel's Rate Limiter o middleware personalizado.

## Integración con Análisis de Sentimiento

Para análisis de sentimiento de noticias, puedes usar el SDK de Perplexity junto con Finnhub:

```php
use App\Services\Integrations\Finnhub\Facades\Finnhub;
use App\Services\Integrations\Perplexity\Facades\Perplexity;
use Illuminate\Support\Carbon;

// Obtener noticias
$news = Finnhub::stock()->getCompanyNews('AAPL', Carbon::now()->subDays(7), Carbon::now());

// Analizar sentimiento de cada noticia
foreach ($news as $article) {
    $sentiment = Perplexity::model('sonar-pro')
        ->system('You are a financial sentiment analyzer. Return a score between -1 and 1.')
        ->maxTokens(10)
        ->temperature(0.1)
        ->ask($article['summary'] ?? $article['headline']);
    
    // Procesar sentimiento...
}
```

## Soporte

Para más información sobre la API de Finnhub, consulta la [documentación oficial](https://finnhub.io/docs/api).

