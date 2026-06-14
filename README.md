# Ez Factory OS

MES per aziende agricole e produzione insalate, basato su [OpenMES](https://getopenmes.com/).

## Stack

- **Backend**: Laravel 12, Inertia + React, PostgreSQL 17, Octane/RoadRunner
- **Live sync** (opzionale): Laravel Reverb
- **Deploy**: Docker Compose (produzione via Coolify)
- **Docs**: MkDocs Material

## Regola d'oro

Tutte le personalizzazioni vivono in `modules/` o `connectors/`. Il core `backend/` (OpenMES) **non si modifica mai**.

## Avvio rapido

```bash
cp .env.example .env
# Genera segreti (vedi .env.example)
docker compose up -d
# Apri http://localhost:8000 → wizard installazione OpenMES
```

Live sync opzionale:

```bash
# In .env: BROADCAST_CONNECTION=reverb
docker compose --profile livesync up -d
```

## Branch model

| Branch | Uso |
|--------|-----|
| `main` | Produzione stabile |
| `staging` | Pre-produzione |
| `dev` | Integrazione corrente |
| `feature/*` | Branch temporanei |

Flusso: `feature/*` → `dev` → `staging` → `main`

## Documentazione

```bash
pip install mkdocs-material
mkdocs serve
```

Docs online: GitHub Pages (deploy automatico su merge in `main`).

## Aggiornare OpenMES

```bash
bash scripts/import-openmes.sh
```

Vedi [docs/aggiornare-openmes.md](docs/aggiornare-openmes.md).

## Licenza

Core OpenMES: AGPL-3.0. Moduli propri: da definire per modulo.
