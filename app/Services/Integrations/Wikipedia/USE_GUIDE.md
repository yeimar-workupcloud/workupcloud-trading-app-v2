# Wikipedia SDK - Guía de Uso

Este documento proporciona una guía completa para usar el SDK de Wikipedia (MediaWiki API) en la aplicación Laravel.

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

El SDK de Wikipedia proporciona una interfaz fluida y fácil de usar para interactuar con la API de MediaWiki (Wikipedia). Está diseñado con un patrón builder que permite realizar búsquedas y obtener resúmenes de artículos de manera intuitiva.

### Componentes Principales

- **WikipediaClient**: Cliente principal que actúa como punto de entrada
- **SearchBuilder**: Constructor fluido para búsquedas y consultas de contenido
- **Wikipedia Facade**: Facade de Laravel para acceso estático
- **WikipediaApiException**: Excepción personalizada para errores de API

## Configuración

### 1. Variables de Entorno

Opcionalmente, puedes configurar la URL base y el timeout en el archivo `.env`:

```env
WIKIPEDIA_API_BASE_URL=https://en.wikipedia.org/w/api.php
WIKIPEDIA_TIMEOUT=10
```

**Nota**: La API de Wikipedia no requiere autenticación ni API key. Es completamente gratuita y de acceso público.

### 2. Archivo de Configuración

El SDK utiliza el archivo `config/wikipedia.php` para su configuración:

```php
return [
    'base_url' => env('WIKIPEDIA_API_BASE_URL', 'https://en.wikipedia.org/w/api.php'),
    'timeout' => 10,
];
```

### 3. Service Provider

El `WikipediaServiceProvider` está registrado automáticamente y configura el cliente como singleton en el contenedor de servicios de Laravel.

## Métodos de Uso

El SDK ofrece tres formas principales de uso:

### 1. Usando la Facade (Recomendado)

```php
use App\Services\Integrations\Wikipedia\Facades\Wikipedia;

// Búsqueda de texto
$results = Wikipedia::search()->text('Artificial Intelligence');

// Obtener resumen de un artículo
$summary = Wikipedia::search()->summary('Apple Inc.');
```

### 2. Inyección de Dependencias

```php
use App\Services\Integrations\Wikipedia\WikipediaClient;

class MyService
{
    public function __construct(
        private readonly WikipediaClient $wikipedia
    ) {}

    public function searchArticles(string $query): array
    {
        return $this->wikipedia->search()->text($query);
    }
}
```

### 3. Resolución desde el Contenedor

```php
$wikipedia = app(WikipediaClient::class);
$results = $wikipedia->search()->text('Laravel');
```

## API Reference

### WikipediaClient

#### `search(): SearchBuilder`

Inicia un constructor fluido para búsquedas y consultas de contenido.

**Retorna:** `SearchBuilder` - Instancia del constructor para encadenar métodos

**Ejemplo:**
```php
$results = Wikipedia::search()->text('PHP');
```

#### `fake(array $responses = []): HttpFactory`

Método para simular respuestas HTTP en tests. Pasa a través del método `fake()` de Laravel HTTP Client.

**Parámetros:**
- `$responses` (array): Array de respuestas simuladas (opcional)

**Retorna:** `HttpFactory` - Instancia del factory HTTP

**Ejemplo:**
```php
Wikipedia::fake([
    '*' => Http::response(['query' => ['search' => []]]),
]);
```

### SearchBuilder

El `SearchBuilder` proporciona métodos para buscar artículos y obtener resúmenes.

#### `text(string $query, int $limit = 10): array`

Realiza una búsqueda de texto completo en artículos de Wikipedia.

**Parámetros:**
- `$query` (string): La frase o palabra clave a buscar
- `$limit` (int): Número máximo de resultados (máximo 500, por defecto 10)

**Retorna:** `array` - Array de resultados con campos:
- `title`: Título del artículo
- `snippet`: Fragmento de texto del artículo
- `titlesnippet`: Fragmento del título (si aplica)
- `redirecttitle`: Título de redirección (si aplica)
- `size`: Tamaño del artículo en bytes
- `wordcount`: Número de palabras
- `timestamp`: Timestamp de la última edición

**Ejemplo:**
```php
$results = Wikipedia::search()->text('Machine Learning', 20);

foreach ($results as $result) {
    echo "Título: {$result['title']}\n";
    echo "Fragmento: {$result['snippet']}\n\n";
}
```

#### `summary(string $title): ?string`

Obtiene el resumen (extracto) del primer párrafo de un artículo.

**Parámetros:**
- `$title` (string): El título exacto del artículo (ej: "Mona Lisa", "Apple Inc.")

**Retorna:** `string|null` - El resumen del artículo o `null` si no se encuentra

**Ejemplo:**
```php
$summary = Wikipedia::search()->summary('Apple Inc.');

if ($summary) {
    echo $summary;
} else {
    echo "Artículo no encontrado";
}
```

**Notas:**
- El título debe ser exacto (case-sensitive en algunos casos)
- La API sigue redirecciones automáticamente
- Retorna solo el primer párrafo (introducción) sin formato HTML ni markup de Wiki

## Ejemplos de Uso

### Ejemplo 1: Búsqueda Simple

```php
use App\Services\Integrations\Wikipedia\Facades\Wikipedia;

$results = Wikipedia::search()->text('Laravel Framework');

foreach ($results as $result) {
    echo "Título: {$result['title']}\n";
    echo "Fragmento: {$result['snippet']}\n\n";
}
```

### Ejemplo 2: Obtener Resumen de un Artículo

```php
$summary = Wikipedia::search()->summary('Apple Inc.');

if ($summary) {
    echo "Resumen de Apple Inc.:\n";
    echo $summary;
} else {
    echo "No se encontró el artículo";
}
```

### Ejemplo 3: Búsqueda con Límite Personalizado

```php
// Obtener hasta 50 resultados
$results = Wikipedia::search()->text('Artificial Intelligence', 50);

echo "Se encontraron " . count($results) . " artículos\n";
```

### Ejemplo 4: Búsqueda y Resumen Combinados

```php
// Primero buscar
$results = Wikipedia::search()->text('Tesla Inc.', 5);

// Luego obtener el resumen del primer resultado
if (!empty($results)) {
    $firstResult = $results[0];
    $summary = Wikipedia::search()->summary($firstResult['title']);
    
    echo "Título: {$firstResult['title']}\n";
    echo "Resumen: {$summary}\n";
}
```

### Ejemplo 5: Uso en un Service

```php
namespace App\Services;

use App\Services\Integrations\Wikipedia\Facades\Wikipedia;

final readonly class CompanyInfoService
{
    public function getCompanyInfo(string $companyName): array
    {
        // Buscar artículos relacionados
        $searchResults = Wikipedia::search()->text($companyName, 10);
        
        // Intentar obtener el resumen del primer resultado
        $summary = null;
        if (!empty($searchResults)) {
            $firstResult = $searchResults[0];
            $summary = Wikipedia::search()->summary($firstResult['title']);
        }
        
        return [
            'search_results' => $searchResults,
            'summary' => $summary,
            'found' => !empty($searchResults),
        ];
    }
    
    public function searchAndGetBestMatch(string $query): ?array
    {
        $results = Wikipedia::search()->text($query, 5);
        
        if (empty($results)) {
            return null;
        }
        
        // Obtener el resumen del mejor resultado (el primero)
        $bestMatch = $results[0];
        $summary = Wikipedia::search()->summary($bestMatch['title']);
        
        return [
            'title' => $bestMatch['title'],
            'snippet' => $bestMatch['snippet'],
            'summary' => $summary,
            'wordcount' => $bestMatch['wordcount'] ?? 0,
        ];
    }
}
```

### Ejemplo 6: Búsqueda de Múltiples Términos

```php
use App\Services\Integrations\Wikipedia\Facades\Wikipedia;

$terms = ['Machine Learning', 'Deep Learning', 'Neural Networks'];

$allResults = [];
foreach ($terms as $term) {
    $results = Wikipedia::search()->text($term, 5);
    $allResults[$term] = $results;
}

// Procesar todos los resultados
foreach ($allResults as $term => $results) {
    echo "Resultados para '{$term}': " . count($results) . "\n";
}
```

### Ejemplo 7: Validar Existencia de Artículo

```php
function articleExists(string $title): bool
{
    $summary = Wikipedia::search()->summary($title);
    
    return $summary !== null;
}

// Uso
if (articleExists('Apple Inc.')) {
    echo "El artículo existe";
} else {
    echo "El artículo no existe";
}
```

## Manejo de Errores

El SDK lanza `WikipediaApiException` cuando ocurre un error en la API.

### Captura de Errores

```php
use App\Services\Integrations\Wikipedia\Exceptions\WikipediaApiException;
use App\Services\Integrations\Wikipedia\Facades\Wikipedia;

try {
    $results = Wikipedia::search()->text('Laravel');
} catch (WikipediaApiException $e) {
    // Manejar error de API
    logger()->error('Wikipedia API Error', [
        'message' => $e->getMessage(),
        'code' => $e->getCode(),
    ]);
    
    // $e->getCode() contiene el código de estado HTTP (si aplica)
    // $e->getMessage() contiene el mensaje de error
}
```

### Códigos de Error Comunes

- **400**: Solicitud inválida (parámetros incorrectos)
- **404**: Recurso no encontrado
- **429**: Límite de tasa excedido (rate limit)
- **500**: Error interno del servidor de Wikipedia

### Errores Específicos de la API

La API de MediaWiki puede retornar errores en el formato `{'error': {'info': 'mensaje'}}`. El SDK detecta estos errores automáticamente y lanza una `WikipediaApiException`.

**Ejemplo:**
```php
try {
    $results = Wikipedia::search()->text('Invalid Query');
} catch (WikipediaApiException $e) {
    // El error será capturado y lanzado como excepción
    echo "Error: " . $e->getMessage();
}
```

### Manejo de Artículos No Encontrados

El método `summary()` retorna `null` cuando un artículo no existe, en lugar de lanzar una excepción:

```php
$summary = Wikipedia::search()->summary('NonExistentArticle12345');

if ($summary === null) {
    // El artículo no existe
    echo "Artículo no encontrado";
} else {
    echo $summary;
}
```

## Testing

El SDK incluye soporte para testing mediante el método `fake()`.

### Ejemplo de Test

```php
use App\Services\Integrations\Wikipedia\Facades\Wikipedia;
use Illuminate\Support\Facades\Http;

test('searches Wikipedia correctly', function () {
    // Simular respuesta de la API
    Wikipedia::fake([
        '*' => Http::response([
            'query' => [
                'search' => [
                    [
                        'title' => 'Laravel',
                        'snippet' => 'Laravel is a PHP web framework...',
                        'wordcount' => 5000,
                    ],
                ],
            ],
        ]),
    ]);

    $results = Wikipedia::search()->text('Laravel');

    expect($results)->toHaveCount(1);
    expect($results[0]['title'])->toBe('Laravel');
});
```

### Test con Resumen

```php
test('gets article summary correctly', function () {
    Wikipedia::fake([
        '*' => Http::response([
            'query' => [
                'pages' => [
                    [
                        'extract' => 'Laravel is a free, open-source PHP web framework...',
                    ],
                ],
            ],
        ]),
    ]);

    $summary = Wikipedia::search()->summary('Laravel');

    expect($summary)->toBe('Laravel is a free, open-source PHP web framework...');
});
```

### Test con Artículo No Encontrado

```php
test('returns null for missing article', function () {
    Wikipedia::fake([
        '*' => Http::response([
            'query' => [
                'pages' => [
                    ['missing' => true],
                ],
            ],
        ]),
    ]);

    $summary = Wikipedia::search()->summary('NonExistentArticle');

    expect($summary)->toBeNull();
});
```

### Test con Múltiples Llamadas

```php
test('handles multiple API calls', function () {
    Wikipedia::fake([
        '*' => Http::sequence()
            ->push(['query' => ['search' => [['title' => 'First']]]])
            ->push(['query' => ['search' => [['title' => 'Second']]]]),
    ]);

    $first = Wikipedia::search()->text('First');
    $second = Wikipedia::search()->text('Second');

    expect($first[0]['title'])->toBe('First');
    expect($second[0]['title'])->toBe('Second');
});
```

## Endpoints Disponibles

El SDK actualmente soporta los siguientes endpoints de la API de MediaWiki:

### Search Endpoints

1. **Text Search** (`list=search`)
   - Realiza búsqueda de texto completo en artículos
   - Método: `text(string $query, int $limit = 10)`

2. **Article Summary** (`prop=extracts`)
   - Obtiene el resumen (primer párrafo) de un artículo
   - Método: `summary(string $title)`

### Parámetros de Búsqueda

El método `text()` incluye automáticamente:
- `srprop=snippet|titlesnippet|redirecttitle`: Propiedades a retornar
- `srlimit`: Límite de resultados (máximo 500)

### Parámetros de Resumen

El método `summary()` incluye automáticamente:
- `exintro=true`: Solo la introducción (primer párrafo)
- `explaintext=true`: Texto sin HTML ni markup de Wiki
- `redirects=true`: Seguir redirecciones automáticamente

## Mejores Prácticas

1. **Maneja Errores**: Siempre envuelve las llamadas en try-catch para manejar errores de API
2. **Valida Resultados**: Verifica que los resultados no estén vacíos antes de procesarlos
3. **Usa Límites Apropiados**: No solicites más resultados de los necesarios (máximo 500)
4. **Cachea Respuestas**: Considera cachear respuestas para reducir carga en los servidores de Wikipedia
5. **Respeta Rate Limits**: Wikipedia tiene límites de tasa, implementa retry logic si es necesario
6. **Títulos Exactos**: Para `summary()`, usa títulos exactos cuando sea posible
7. **Testing**: Usa `fake()` para tests y evitar llamadas reales a la API
8. **Maneja Null**: El método `summary()` puede retornar `null`, siempre verifica antes de usar

## Límites de la API

Wikipedia tiene los siguientes límites:

- **Búsqueda de texto**: Máximo 500 resultados por consulta
- **Rate Limiting**: Aproximadamente 200 solicitudes por segundo por IP
- **Timeout**: El timeout por defecto es de 10 segundos

El SDK no implementa rate limiting automático, pero puedes implementarlo usando Laravel's Rate Limiter o middleware personalizado.

## Idiomas y Versiones

Puedes cambiar la versión de Wikipedia configurando la URL base:

```php
// En config/wikipedia.php o .env
'base_url' => 'https://es.wikipedia.org/w/api.php', // Wikipedia en español
'base_url' => 'https://fr.wikipedia.org/w/api.php', // Wikipedia en francés
'base_url' => 'https://de.wikipedia.org/w/api.php', // Wikipedia en alemán
```

**Ejemplo:**
```php
// Usar Wikipedia en español
config(['wikipedia.base_url' => 'https://es.wikipedia.org/w/api.php']);

$results = Wikipedia::search()->text('Laravel');
```

## Soporte

Para más información sobre la API de MediaWiki, consulta la [documentación oficial](https://www.mediawiki.org/wiki/API:Main_page).

