# Ez Factory OS

MES per aziende agricole e produzione insalate, basato su OpenMES.

## Avvio rapido

```bash
cp .env.example .env
docker compose up -d
```

Apri [http://localhost:8000](http://localhost:8000) per completare l'installazione web.

## Principi

- **Semplicità**: stack minimo di default, opzionali solo quando servono
- **Modularità**: personalizzazioni solo in `modules/` e `connectors/`
- **Core intatto**: `backend/` (OpenMES) non si modifica mai

## Sezioni

- [Architettura](architettura.md) — stack e struttura del progetto
- [Moduli](moduli.md) — come creare ed estendere funzionalità
- [Connettori](connettori.md) — integrazione I4.0 (predisposizione)
- [Deploy Coolify](deploy-coolify.md) — produzione su VPS
- [Aggiornare OpenMES](aggiornare-openmes.md) — sync upstream senza rompere nulla
