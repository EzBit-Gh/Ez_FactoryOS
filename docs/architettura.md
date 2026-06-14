# Architettura

## Stack

| Componente | Tecnologia |
|------------|------------|
| Backend | Laravel 12, Octane/RoadRunner |
| Frontend | Blade + Livewire 4, React via Inertia (incrementale) |
| Database | PostgreSQL 17 |
| Live sync | Laravel Reverb (opzionale, profilo `livesync`) |
| Deploy | Docker Compose, Coolify in produzione |
| Docs | MkDocs Material |

## Struttura repository

```
Ez_FactoryOS/
├── backend/          # Core OpenMES (importato, MAI modificato)
├── modules/          # Moduli custom Ez Factory OS
├── connectors/       # Connettori I4.0 (futuro)
├── docs/             # Documentazione MkDocs
├── scripts/          # Script di utilità (import OpenMES)
├── docker-compose.yml
└── .env              # Configurazione locale (non committato)
```

## Regola d'oro

**Tutte le personalizzazioni vivono in `modules/` o `connectors/`.**

Il core `backend/` viene importato da OpenMES upstream via `scripts/import-openmes.sh` e non va mai modificato. Gli update upstream restano applicabili.

## Estensione ammessa

- `Event::listen(App\Events\*)` — hook del ciclo di produzione
- `MenuRegistry` — voci di menu
- `loadRoutesFrom` / `loadViewsFrom` / `loadMigrationsFrom` — nel ServiceProvider del modulo

## Live sync (Reverb)

Di default disattivata (`BROADCAST_CONNECTION=log`). Per attivarla:

1. Imposta `BROADCAST_CONNECTION=reverb` in `.env`
2. Avvia con `docker compose --profile livesync up -d`

Caddy (nel profilo `livesync`) instrada `/app/*` verso Reverb.

## Produzione (Coolify)

Coolify gestisce proxy, HTTPS e domini. Non installare Nginx/Caddy/Traefik manualmente.
In produzione con live sync, instrada `/app/*` → `reverb:8080` a livello Traefik.
