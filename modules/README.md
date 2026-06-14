# Moduli Ez Factory OS

Moduli custom che estendono OpenMES senza modificare il core.

A differenza del repo upstream OpenMES (dove i moduli sono repo separati), **qui i moduli sono parte integrante del progetto** e vivono in questa cartella.

## Struttura

Ogni modulo ha:

- `module.json` — metadati e provider
- `Providers/*ServiceProvider.php` — registrazione hook, route, view, migration
- `Listeners/` — reazione agli eventi OpenMES
- `routes/`, `views/`, `database/migrations/` — risorse del modulo

## Moduli disponibili

| Modulo | Descrizione |
|--------|-------------|
| Agricolo | Template: tracciabilità lotti al completamento work order |

## Abilitazione

Admin → Modules nell'interfaccia OpenMES.

## Creare un nuovo modulo

Usa `Agricolo/` come template o chiedi al **Module Agent** (vedi `.cursor/agents/README.md`).
