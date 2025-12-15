# 📋 Plan de Trabajo - Trading App V2
> **Última actualización**: 2025-12-12 15:58 (EST)
> **Estado**: En progreso - Migración a DDD

---

## 📊 Estado Actual de los Dominios

| Dominio | Estado | Tests | Observaciones |
|---------|--------|-------|---------------|
| **Identity** | ✅ Completo | 🟢 API OK / 🟡 Web Auth pendiente | Tests Web Auth fallando (Dashboard, Password, Profile) |
| **Copilot** | ✅ Completo | 🟢 44 tests pasando | ✅ ARREGLADO - Imports, Resources, Enums corregidos |
| **Tickers** | ✅ Completo | 🟢 OK | 6 tests Feature pasando |
| **Watchlists** | ✅ Completo | 🟢 OK | HATEOAS implementado |
| **Alerts** | 🟡 En progreso | 🔴 Fallando | AlertsApiTest fallando |
| **News** | 🟡 En progreso | 🔴 Fallando | NewsApiTest fallando (tickers endpoint) |
| **Insights** | 🟡 En progreso | 🔴 Fallando | InsightApiTest, InsightSummaryTest fallando |
| **System** | 🟡 En progreso | 🔴 Parcial | JobProgressApiTest fallando |
| **Shared** (Integraciones) | 🟡 En progreso | 🟡 Parcial | Algunos builders fallando |

---

## ✅ Completado Hoy (2025-12-12)

### Módulo Copilot - Correcciones Realizadas

1. ✅ **Corregidos imports en `CopilotAgentController`**
   - Cambiado de `App\Http\Requests\Api\v1\Copilot\...` a `App\Domains\Copilot\Http\Requests\...`

2. ✅ **Corregidos imports en `CopilotCommandController`**
   - Cambiado de `App\Http\Requests\Api\v1\Copilot\ExecuteCopilotCommandRequest` a `App\Domains\Copilot\Http\Requests\ExecuteCopilotCommandRequest`

3. ✅ **Creado `CopilotAgentResource`**
   - Nueva clase en `App\Domains\Copilot\Http\Resources\CopilotAgentResource`
   - Soporta modelos Agent, DTOs AgentData y CreateAgentResultData
   - Incluye links HATEOAS

4. ✅ **Expandido `AgentType` enum**
   - Añadidos tipos: `SCALPER`, `SWING`, `TREND`, `MEAN_REVERSION`, `MOMENTUM`, `ARBITRAGE`, `CUSTOM`
   - Métodos helper: `strategyTypes()`, `coreTypes()`, `isStrategy()`

5. ✅ **Actualizado modelo `Agent`**
   - Añadido método `newFactory()` para resolver la factory correctamente

6. ✅ **Actualizado `AgentData` DTO**
   - Ahora soporta `AgentType|string` para el campo `type`

7. ✅ **Creada migración para expandir enum type**
   - `2025_12_12_000000_expand_copilot_agents_type_enum.php`

8. ✅ **Corregida factory `CopilotAgentFactory`**
   - Eliminado campo `configuration` que no existe en la tabla

---

## 🔴 Prioridad ALTA - Arreglar Tests Fallando

### 1. **Dominio Alerts** 
- [ ] Revisar y corregir `AlertsApiTest`
- [ ] Verificar que las Actions devuelvan DTOs correctamente
- [ ] Asegurar que el controlador siga la estructura DDD

### 2. **Dominio News**
- [ ] Corregir tests relacionados con `tickers endpoint`
- [ ] Arreglar validación de `symbols array`
- [ ] Corregir límite de 5 symbols

### 3. **Dominio Insights**
- [ ] Investigar el `null` en `InsightController.php:42`
- [ ] Corregir `InsightApiTest`
- [ ] Corregir `InsightSummaryTest`

### 4. **Dominio System (Jobs)**
- [ ] Corregir `JobProgressApiTest` (10 tests fallando)
- [ ] Verificar que el modelo `JobProgress` exista
- [ ] Revisar la estructura del resource

---

## 🟡 Prioridad MEDIA - Completar Estructura DDD

### 5. **Estandarizar Actions con DTOs**
Las Actions deben devolver DTOs de resultado (`*ResultData`):
- [ ] Verificar que todas las Actions retornen `ResultData`
- [ ] Crear DTOs faltantes para input (`*Data`)
- [ ] Crear DTOs faltantes para output (`*ResultData`)

### 6. **Integraciones (Shared)**
- [ ] Corregir `AlphaVantage/StockBuilderTest`
- [ ] Corregir `CSchwab/SchwabAuthClientTest`
- [ ] Corregir `CSchwab/SchwabMarketClientTest`
- [ ] Corregir `Finnhub/StockBuilderTest`
- [ ] Corregir `Wikipedia/SearchBuilderTest`

---

## 🟢 Prioridad BAJA - Web Auth Tests

### 7. **Identity - Web Authentication**
Estos tests son de frontend/web, menor prioridad si la API funciona:
- [ ] `AuthenticationTest` (dashboard redirect)
- [ ] `EmailVerificationTest`
- [ ] `PasswordConfirmationTest`
- [ ] `PasswordResetTest`
- [ ] `RegistrationTest`
- [ ] `TwoFactorChallengeTest`
- [ ] `SchwabOAuthTest`
- [ ] `PasswordUpdateTest`
- [ ] `ProfileUpdateTest`
- [ ] `TwoFactorAuthenticationTest`

---

## 📝 Resumen de Tareas Pendientes

### Próximo (Día 1):
1. **🔴 Arreglar InsightController.php:42** - Hay un `null` inesperado
2. **🔴 Corregir AlertsApiTest** - Dominio Alert incompleto
3. **🔴 Corregir NewsApiTest** - Endpoint de tickers
4. **🔴 Corregir JobProgressApiTest** - 10 tests fallando

### Después (Día 2):
5. **🟡 Corregir integraciones** (StockBuilder, AuthClient)
6. **🟡 Revisar DTOs en todos los dominios**

### Opcional/Futuro:
7. **🟢 Tests de Web Auth** - Menor prioridad

---

## 📈 Métricas Actuales

```
Tests Copilot: 44 pasando ✅
Tests Totales: ~100+
Tests Pasando: ~55%
Dominios: 8 + Shared
Estructura DDD: 85% implementada
```

---

## 🔧 Comandos Útiles

```bash
# Ejecutar todos los tests
php artisan test

# Ejecutar tests de un dominio específico
php artisan test --filter="Copilot"    # ✅ 44 pasando
php artisan test --filter="Alerts"
php artisan test --filter="News"
php artisan test --filter="Insights"
php artisan test --filter="JobProgress"

# Generar documentación Swagger
php artisan l5-swagger:generate

# Listar rutas
php artisan route:list --path=api/v1

# Ejecutar migraciones
php artisan migrate
```

---

## 📂 Archivos Modificados Hoy

- ✅ `app/Domains/Copilot/Http/Controllers/CopilotAgentController.php`
- ✅ `app/Domains/Copilot/Http/Controllers/CopilotCommandController.php`
- ✅ `app/Domains/Copilot/Http/Resources/CopilotAgentResource.php` (nuevo)
- ✅ `app/Domains/Copilot/Enums/AgentType.php`
- ✅ `app/Domains/Copilot/Models/Agent.php`
- ✅ `app/Domains/Copilot/Data/AgentData.php`
- ✅ `database/factories/CopilotAgentFactory.php`
- ✅ `database/migrations/domains/copilot/2025_12_12_000000_expand_copilot_agents_type_enum.php` (nuevo)
