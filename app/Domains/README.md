# Domain-Driven Design (DDD) Structure

## Overview
Esta aplicación sigue los principios de Domain-Driven Design (DDD) para organizar el código en dominios de negocio cohesivos y bien definidos.

## Estructura de Dominios

### Dominios Implementados

1. **News** - Gestión de noticias financieras
2. **Tickers** - Gestión de símbolos bursátiles
3. **Alerts** - Sistema de alertas de precios
4. **Watchlists** - Listas de seguimiento de acciones
5. **Copilot** - Asistente de IA para análisis financiero
6. **Identity** - Gestión de usuarios e identidad
7. **Insights** - Análisis e insights financieros
8. **System** - Funcionalidades del sistema (colas, trabajos)

### Estructura de Cada Dominio

Cada dominio sigue la siguiente estructura estándar:

```
app/Domains/{DomainName}/
├── Models/           # Modelos Eloquent del dominio
├── Actions/          # Casos de uso y lógica de negocio
├── Data/            # DTOs (Data Transfer Objects)
├── Resources/       # Recursos API (transformadores)
├── Docs/           # Documentación Swagger/OpenAPI
├── Jobs/           # Trabajos en cola específicos del dominio
├── Support/        # Clases de soporte y utilidades
├── Contracts/      # Interfaces y contratos
└── README.md       # Documentación específica del dominio
```

## Documentación API

### Swagger/OpenAPI
Cada dominio incluye documentación completa de Swagger/OpenAPI:

- **Traits de Documentación**: Ubicados en `Docs/{ControllerName}Doc.php`
- **Schemas**: Definidos en `Docs/{ResourceName}Schema.php`
- **Ejemplos**: Incluidos en cada endpoint

### Patrones de Documentación

1. **Controladores**: Usan traits para documentación
2. **Recursos**: Schemas OpenAPI separados
3. **Validación**: Documentada en requestBody
4. **Respuestas**: Códigos de estado y estructuras definidas

## Controladores

### Organización
Los controladores están organizados por versión de API y dominio:

```
app/Http/Controllers/Api/v1/
├── NewsController.php
├── TickerController.php
├── AlertController.php
├── WatchlistController.php
└── ...
```

### Principios
- Un controlador por dominio principal
- Métodos específicos y enfocados
- Uso de Actions para lógica de negocio
- Documentación Swagger completa

## Actions (Casos de Uso)

### Patrón
Cada Action representa un caso de uso específico:

```php
class CreateNewsAction
{
    public function execute(CreateNewsData $data): News
    {
        // Lógica de negocio
    }
}
```

### Beneficios
- Lógica de negocio centralizada
- Reutilizable entre controladores
- Fácil testing
- Separación de responsabilidades

## Data Transfer Objects (DTOs)

### Propósito
Los DTOs validan y transportan datos entre capas:

```php
class NewsData extends Data
{
    public function __construct(
        public string $title,
        public string $content,
        public ?string $summary = null,
    ) {}
}
```

## Validación de Estructura

Para validar que todos los módulos tengan documentación completa:

1. Cada dominio debe tener carpeta `Docs/`
2. Cada controlador debe tener trait de documentación
3. Cada recurso debe tener schema OpenAPI
4. Cada método debe estar documentado

## Comandos Útiles

```bash
# Generar documentación Swagger
php artisan l5-swagger:generate

# Validar estructura DDD
php artisan domain:validate

# Limpiar controladores obsoletos
php artisan controller:cleanup
```
