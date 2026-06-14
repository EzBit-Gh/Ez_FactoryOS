# Moduli

I moduli estendono Ez Factory OS senza modificare il core OpenMES.

## Struttura di un modulo

```
modules/NomeModulo/
├── module.json
├── Providers/NomeModuloServiceProvider.php
├── Listeners/
├── routes/web.php
├── database/migrations/
├── views/
└── README.md
```

## module.json

```json
{
  "name": "NomeModulo",
  "display_name": "Nome Modulo",
  "description": "Descrizione breve",
  "version": "0.1.0",
  "author": "EzBit",
  "provider": "Modules\\NomeModulo\\Providers\\NomeModuloServiceProvider",
  "hooks": [],
  "requires": []
}
```

> **Nota:** OpenMES usa il campo `provider` (stringa singola), non `providers` (array).

## ServiceProvider

Nel `boot()` del ServiceProvider:

- `Event::listen(...)` — reagire agli hook OpenMES
- `$this->loadRoutesFrom(...)` — route del modulo
- `$this->loadViewsFrom(...)` — view Blade
- `$this->loadMigrationsFrom(...)` — migration DB

## Abilitazione

I moduli vengono scoperti da OpenMES e abilitati da **Admin → Modules** (tabella `system_settings.modules_enabled`).

## Modulo esempio: Agricolo

Vedi `modules/Agricolo/` — registra un log al completamento di un work order tramite l'evento `WorkOrderCompleted`.

## Verifica hook prima di usarli

Prima di costruire un modulo che dipende da un evento, verifica che sia dispatchato dal core:

```bash
grep -rn "WorkOrderCompleted" backend/app/
grep -rn "event(.*WorkOrderCompleted\|WorkOrderCompleted::dispatch" backend/app/
```

### Esito verifica (bootstrap OpenMES @ main)

| Check | Esito |
|-------|-------|
| Classe `WorkOrderCompleted` | Presente in `backend/app/Events/WorkOrder/` |
| Dispatch dal core | **Non trovato** — l'evento esiste ma non viene ancora dispatchato |
| `ModuleManager` | Presente in `backend/app/Services/ModuleManager.php` |
| Discovery moduli | Scansiona `modules/*/module.json`, campo `provider`, stato in `system_settings.modules_enabled` |

Se un evento non è dispatchato, adeguare il modulo (non il core) o attendere un update upstream.

## Nota: WidgetRegistry

La dashboard React/Electric **non renderizza** la `WidgetRegistry` Blade. Non dipendere da WidgetRegistry per estensioni dashboard.
