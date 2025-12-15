# Perplexity SDK - Guía de Uso

Este documento proporciona una guía completa para usar el SDK de Perplexity en la aplicación Laravel.

## Tabla de Contenidos

- [Descripción General](#descripción-general)
- [Configuración](#configuración)
- [Métodos de Uso](#métodos-de-uso)
- [API Reference](#api-reference)
- [Ejemplos de Uso](#ejemplos-de-uso)
- [Manejo de Errores](#manejo-de-errores)
- [Testing](#testing)
- [Modelos Disponibles](#modelos-disponibles)

## Descripción General

El SDK de Perplexity proporciona una interfaz fluida y fácil de usar para interactuar con la API de Perplexity AI. Está diseñado con un patrón builder que permite construir solicitudes de chat de manera intuitiva.

### Componentes Principales

- **PerplexityClient**: Cliente principal que actúa como punto de entrada
- **ChatBuilder**: Constructor fluido para construir solicitudes de chat
- **Perplexity Facade**: Facade de Laravel para acceso estático
- **PerplexityApiException**: Excepción personalizada para errores de API

## Configuración

### 1. Variables de Entorno

Agrega tu clave API de Perplexity al archivo `.env`:

```env
PERPLEXITY_API_KEY=tu_clave_api_aqui
```

### 2. Archivo de Configuración

El SDK utiliza el archivo `config/perplexity.php` para su configuración:

```php
return [
    'api_key' => env('PERPLEXITY_API_KEY'),
    'base_url' => 'https://api.perplexity.ai',
    'timeout' => 30,
];
```

### 3. Service Provider

El `PerplexityServiceProvider` está registrado automáticamente y configura el cliente como singleton en el contenedor de servicios de Laravel.

## Métodos de Uso

El SDK ofrece tres formas principales de uso:

### 1. Usando la Facade (Recomendado)

```php
use App\Services\Integrations\Perplexity\Facades\Perplexity;

// Uso simple
$response = Perplexity::chat('¿Cuál es el precio actual de AAPL?');

// Uso con modelo específico
$response = Perplexity::model('sonar-pro')
    ->ask('Analiza el sentimiento de esta noticia');
```

### 2. Inyección de Dependencias

```php
use App\Services\Integrations\Perplexity\PerplexityClient;

class MyService
{
    public function __construct(
        private readonly PerplexityClient $perplexity
    ) {}

    public function analyze(string $text): string
    {
        return $this->perplexity->chat($text) ?? '';
    }
}
```

### 3. Resolución desde el Contenedor

```php
$perplexity = app(PerplexityClient::class);
$response = $perplexity->chat('Hello');
```

## API Reference

### PerplexityClient

#### `chat(string $prompt, ?string $model = null): ?string`

Método de acceso rápido para el caso de uso más común. Retorna directamente el contenido de la respuesta.

**Parámetros:**
- `$prompt` (string): El prompt del usuario
- `$model` (string|null): Modelo a usar (por defecto: 'sonar-pro')

**Retorna:** `string|null` - El contenido de la respuesta del asistente

**Ejemplo:**
```php
$response = Perplexity::chat('¿Qué es Laravel?');
```

#### `model(string $modelName): ChatBuilder`

Inicia un constructor fluido especificando el modelo.

**Parámetros:**
- `$modelName` (string): Nombre del modelo (ej: 'llama-3-sonar-large-32k-online')

**Retorna:** `ChatBuilder` - Instancia del constructor para encadenar métodos

**Ejemplo:**
```php
$response = Perplexity::model('sonar-pro')
    ->ask('Analiza este texto');
```

#### `system(string $message): ChatBuilder`

Inicia un constructor fluido con un mensaje del sistema.

**Parámetros:**
- `$message` (string): El mensaje del sistema (system prompt)

**Retorna:** `ChatBuilder` - Instancia del constructor para encadenar métodos

**Ejemplo:**
```php
$response = Perplexity::system('Eres un analista financiero experto')
    ->ask('Analiza AAPL');
```

#### `fake(array $responses = []): HttpFactory`

Método para simular respuestas HTTP en tests. Pasa a través del método `fake()` de Laravel HTTP Client.

**Parámetros:**
- `$responses` (array): Array de respuestas simuladas (opcional)

**Retorna:** `HttpFactory` - Instancia del factory HTTP

**Ejemplo:**
```php
Perplexity::fake([
    'chat/completions' => Http::response(['choices' => [['message' => ['content' => 'Test']]]]),
]);
```

### ChatBuilder

El `ChatBuilder` proporciona una interfaz fluida para construir solicitudes de chat complejas.

#### `model(string $modelName): self`

Establece el modelo para la solicitud de chat.

**Ejemplo:**
```php
Perplexity::model('sonar-pro')
    ->ask('Hello');
```

#### `system(string $message): self`

Agrega un mensaje del sistema al chat. Se agrega al inicio de los mensajes.

**Ejemplo:**
```php
Perplexity::system('Eres un asistente útil')
    ->ask('¿Cómo puedo ayudarte?');
```

#### `message(string $role, string $content): self`

Agrega un mensaje al historial del chat.

**Parámetros:**
- `$role` (string): Rol del mensaje ('system', 'user', 'assistant')
- `$content` (string): Contenido del mensaje

**Ejemplo:**
```php
Perplexity::model('sonar-pro')
    ->message('user', 'Hello')
    ->message('assistant', 'Hi there!')
    ->ask('What can you do?');
```

#### `history(array $messages): self`

Agrega múltiples mensajes al historial del chat.

**Parámetros:**
- `$messages` (array): Array de mensajes con formato `['role' => '...', 'content' => '...']`

**Ejemplo:**
```php
$history = [
    ['role' => 'user', 'content' => 'Hello'],
    ['role' => 'assistant', 'content' => 'Hi!'],
];

Perplexity::model('sonar-pro')
    ->history($history)
    ->ask('Continue the conversation');
```

#### `maxTokens(int $tokens): self`

Establece el número máximo de tokens a generar.

**Ejemplo:**
```php
Perplexity::model('sonar-pro')
    ->maxTokens(100)
    ->ask('Give me a short answer');
```

#### `temperature(float $value): self`

Establece la temperatura para el muestreo (0.0 a 2.0). Valores más bajos hacen las respuestas más deterministas.

**Ejemplo:**
```php
Perplexity::model('sonar-pro')
    ->temperature(0.1)
    ->ask('Analyze this data');
```

#### `returnCitations(bool $enabled = true): self`

Habilita o deshabilita el retorno de citas en la respuesta. Útil para obtener fuentes y referencias.

**Ejemplo:**
```php
$response = Perplexity::model('sonar-pro')
    ->returnCitations(true)
    ->get('Analiza esta noticia');

$citations = $response->json('citations');
```

#### `returnImages(bool $enabled = true): self`

Habilita o deshabilita el retorno de imágenes en la respuesta.

**Ejemplo:**
```php
$response = Perplexity::model('sonar-pro')
    ->returnImages(true)
    ->get('Muestra imágenes relacionadas');
```

#### `searchRecencyFilter(string $filter): self`

Establece el filtro de recencia de búsqueda para limitar los resultados a un período específico. Valores válidos: `'day'`, `'week'`, `'month'`.

**Ejemplo:**
```php
$response = Perplexity::model('sonar-pro')
    ->searchRecencyFilter('day')
    ->ask('¿Cuáles son las últimas noticias sobre AAPL?');
```

#### `ask(string $prompt): ?string`

Agrega un prompt final del usuario y envía la solicitud. Retorna el contenido de la respuesta.

**Parámetros:**
- `$prompt` (string): El prompt final del usuario

**Retorna:** `string|null` - Contenido del mensaje del asistente

**Ejemplo:**
```php
$response = Perplexity::model('sonar-pro')
    ->system('Eres un experto')
    ->ask('Analiza esto');
```

#### `get(?string $prompt = null): Response`

Envía la solicitud y retorna la respuesta HTTP completa de Laravel.

**Parámetros:**
- `$prompt` (string|null): Prompt opcional del usuario

**Retorna:** `Illuminate\Http\Client\Response` - Respuesta HTTP completa

**Ejemplo:**
```php
$response = Perplexity::model('sonar-pro')
    ->get('Analyze this');

$fullData = $response->json();
$citations = $response->json('citations');
```

## Ejemplos de Uso

### Ejemplo 1: Uso Simple

```php
use App\Services\Integrations\Perplexity\Facades\Perplexity;

$response = Perplexity::chat('¿Cuál es el precio de Bitcoin?');
echo $response;
```

### Ejemplo 2: Análisis con System Prompt

```php
$analysis = Perplexity::model('sonar-pro')
    ->system('Eres un analista financiero profesional. Proporciona análisis precisos y basados en datos.')
    ->maxTokens(2000)
    ->temperature(0.1)
    ->ask('Analiza las tendencias del mercado de AAPL en las últimas 24 horas');
```

### Ejemplo 3: Chat con Historial

```php
$conversation = Perplexity::model('sonar-pro')
    ->system('Eres un asistente de trading')
    ->message('user', '¿Qué es un stop loss?')
    ->message('assistant', 'Un stop loss es una orden que...')
    ->ask('¿Cuándo debería usarlo?');
```

### Ejemplo 4: Respuesta Completa con Metadatos

```php
$response = Perplexity::model('sonar-pro')
    ->system('Proporciona información precisa con citas')
    ->get('¿Cuáles son las últimas noticias sobre Tesla?');

$content = $response->json('choices.0.message.content');
$citations = $response->json('citations', []);
$model = $response->json('model');
```

### Ejemplo 5: Análisis de Sentimiento (Caso Real)

```php
use App\Services\Integrations\Perplexity\Facades\Perplexity;

$text = "Tesla reports record quarterly earnings...";

$sentiment = Perplexity::model('sonar-pro')
    ->system('Eres un analizador de sentimiento financiero. Analiza el sentimiento del texto y retorna un score entre -1 (muy negativo) y 1 (muy positivo). Retorna solo el score numérico, nada más.')
    ->maxTokens(10)
    ->temperature(0.1)
    ->ask($text);

$score = (float) trim($sentiment);
```

### Ejemplo 6: Uso en un Service

```php
namespace App\Services;

use App\Services\Integrations\Perplexity\PerplexityClient;

final readonly class FinancialAnalysisService
{
    public function __construct(
        private PerplexityClient $perplexity
    ) {}

    public function analyzeStock(string $symbol): array
    {
        $prompt = "Proporciona un análisis completo de {$symbol} incluyendo: 
        1. Resumen ejecutivo
        2. Análisis de mercado
        3. Riesgos y oportunidades
        4. Recomendaciones";

        $response = $this->perplexity->model('sonar-pro')
            ->system('Eres un analista financiero experto')
            ->maxTokens(4000)
            ->temperature(0.2)
            ->get($prompt);

        return [
            'content' => $response->json('choices.0.message.content'),
            'citations' => $response->json('citations', []),
            'model' => $response->json('model'),
        ];
    }
}
```

## Manejo de Errores

El SDK lanza `PerplexityApiException` cuando ocurre un error en la API.

### Captura de Errores

```php
use App\Services\Integrations\Perplexity\Exceptions\PerplexityApiException;
use App\Services\Integrations\Perplexity\Facades\Perplexity;

try {
    $response = Perplexity::chat('Hello');
} catch (PerplexityApiException $e) {
    // Manejar error de API
    logger()->error('Perplexity API Error', [
        'message' => $e->getMessage(),
        'code' => $e->getCode(),
    ]);
    
    // $e->getCode() contiene el código de estado HTTP
    // $e->getMessage() contiene el mensaje de error de la API
}
```

### Códigos de Error Comunes

- **400**: Solicitud inválida (parámetros incorrectos)
- **401**: No autorizado (API key inválida o faltante)
- **429**: Límite de tasa excedido (rate limit)
- **500**: Error interno del servidor de Perplexity

## Testing

El SDK incluye soporte para testing mediante el método `fake()`.

### Ejemplo de Test

```php
use App\Services\Integrations\Perplexity\Facades\Perplexity;
use Illuminate\Support\Facades\Http;

test('analyzes sentiment correctly', function () {
    // Simular respuesta de la API
    Perplexity::fake([
        'chat/completions' => Http::response([
            'choices' => [
                [
                    'message' => [
                        'content' => '0.75',
                    ],
                ],
            ],
        ]),
    ]);

    $response = Perplexity::model('sonar-pro')
        ->system('Analiza sentimiento')
        ->ask('Tesla reports great earnings');

    expect($response)->toBe('0.75');
});
```

### Test con Múltiples Llamadas

```php
test('handles multiple API calls', function () {
    Perplexity::fake([
        'chat/completions' => Http::sequence()
            ->push(['choices' => [['message' => ['content' => 'First']]]])
            ->push(['choices' => [['message' => ['content' => 'Second']]]]),
    ]);

    $first = Perplexity::chat('First question');
    $second = Perplexity::chat('Second question');

    expect($first)->toBe('First');
    expect($second)->toBe('Second');
});
```

## Modelos Disponibles

Perplexity ofrece varios modelos. Los más comunes son:

### Modelos Online (con búsqueda web)

- **`sonar-pro`**: Modelo premium con capacidades de búsqueda web (recomendado)
- **`sonar`**: Modelo estándar con búsqueda web
- **`llama-3-sonar-large-32k-online`**: Modelo grande con contexto extendido
- **`llama-3-sonar-small-32k-online`**: Modelo pequeño y rápido

### Modelos Offline (sin búsqueda web)

- **`llama-3-sonar-large-32k-chat`**: Modelo grande sin búsqueda
- **`llama-3-sonar-small-32k-chat`**: Modelo pequeño sin búsqueda

### Selección de Modelo

- **Para análisis financieros y noticias**: Usa `sonar-pro` o modelos `-online`
- **Para conversaciones generales**: Cualquier modelo funciona
- **Para respuestas rápidas**: Usa modelos `small`
- **Para análisis complejos**: Usa modelos `large`

**Ejemplo:**
```php
// Para análisis financiero con búsqueda web
$response = Perplexity::model('sonar-pro')
    ->ask('¿Cuáles son las últimas noticias sobre AAPL?');

// Para conversación rápida sin búsqueda
$response = Perplexity::model('llama-3-sonar-small-32k-chat')
    ->ask('Explica qué es un stop loss');
```

## Mejores Prácticas

1. **Usa System Prompts**: Define claramente el rol y comportamiento del asistente
2. **Ajusta Temperature**: Usa valores bajos (0.1-0.3) para análisis, valores más altos (0.7-1.0) para creatividad
3. **Limita Tokens**: Usa `maxTokens()` para controlar la longitud de las respuestas
4. **Maneja Errores**: Siempre envuelve las llamadas en try-catch
5. **Usa Modelos Online**: Para información actualizada, usa modelos con sufijo `-online`
6. **Cachea Respuestas**: Considera cachear respuestas para reducir costos y mejorar rendimiento
7. **Testing**: Usa `fake()` para tests y evitar llamadas reales a la API

## Parámetros Específicos de Perplexity

El SDK soporta parámetros específicos de la API de Perplexity:

### `returnCitations(bool $enabled = true)`

Habilita o deshabilita el retorno de citas en la respuesta.

**Ejemplo:**
```php
$response = Perplexity::model('sonar-pro')
    ->returnCitations(true)
    ->get('Analiza esta noticia');

$citations = $response->json('citations');
```

### `returnImages(bool $enabled = true)`

Habilita o deshabilita el retorno de imágenes en la respuesta.

**Ejemplo:**
```php
$response = Perplexity::model('sonar-pro')
    ->returnImages(true)
    ->get('Muestra imágenes relacionadas');
```

### `searchRecencyFilter(string $filter)`

Establece el filtro de recencia de búsqueda. Valores válidos: `'day'`, `'week'`, `'month'`.

**Ejemplo:**
```php
$response = Perplexity::model('sonar-pro')
    ->searchRecencyFilter('day')
    ->ask('¿Cuáles son las últimas noticias sobre AAPL?');
```

## Soporte

Para más información sobre la API de Perplexity, consulta la [documentación oficial](https://docs.perplexity.ai/).

