# Deploy su Coolify (VPS)

## Prerequisiti

- VPS con Docker (es. Netcup 4 CPU, 8 GB RAM)
- Coolify installato e configurato
- Dominio puntato al VPS
- Porte aperte: 22, 80, 443

## Setup

1. Crea un nuovo progetto in Coolify → **Docker Compose**
2. Collega il repo `https://github.com/EzBit-Gh/Ez_FactoryOS.git`
3. Branch: `main` (produzione) o `staging` (pre-prod)
4. Carica le variabili da `.env.example` nel pannello Coolify
5. Genera segreti con `openssl rand -hex 32` per password e token

## Variabili obbligatorie

| Variabile | Note |
|-----------|------|
| `APP_KEY` | `base64:$(openssl rand -base64 32)` |
| `POSTGRES_PASSWORD` | `openssl rand -hex 32` |
| `ADMIN_PASSWORD` | Password admin iniziale |
| `APP_URL` | URL pubblico (es. `https://factory.example.com`) |

## Servizi

Stack minimo: `postgres` + `backend`.

Live sync (opzionale): aggiungi profilo `livesync` e configura Reverb. In Coolify/Traefik instrada `/app/*` verso `reverb:8080`.

## Regole

- Coolify gestisce proxy, HTTPS e domini — **non** installare Nginx/Caddy/Traefik manualmente
- Nessun segreto hardcoded nel repo
- Plane (se usato) va installato come Docker Compose custom, non one-click Coolify

## Rollback

1. In Coolify: redeploy della versione precedente
2. Se necessario: restore backup volume Postgres

## Verifica

```bash
curl -I https://factory.example.com
docker compose ps
docker compose logs backend --tail 50
```
