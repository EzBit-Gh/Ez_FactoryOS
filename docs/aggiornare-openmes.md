# Aggiornare OpenMES senza rompere nulla

## Procedura

1. **Pinna la versione** (opzionale): imposta `OPENMES_REF=<tag>` in `.env`
2. **Branch dedicato**: `git switch -c feature/upstream-sync`
3. **Importa**: `bash scripts/import-openmes.sh`
4. **Rebuild**: `docker compose build backend && docker compose up -d`
5. **Verifica hook** (vedi sotto)
6. **Test**: `mkdocs build --strict`, aggiorna `CHANGELOG.md`
7. **Merge**: `feature/*` → `dev` → `staging` → `main`

## Cosa fa import-openmes.sh

- Clona OpenMES upstream (ref pinnabile)
- Copia **solo** `backend/` nel progetto
- Preserva `modules/`, `connectors/`, `docs/`, `.env` e tutta la config nostra

## Verifica hook dopo l'update

```bash
# 1) L'evento esiste?
grep -rn "class WorkOrderCompleted" backend/app/Events

# 2) Viene dispatchato dal core?
grep -rn "WorkOrderCompleted" backend/app/Services backend/app/Http backend/app/Models

# 3) Esiste discovery moduli?
grep -rn "module.json\|ModuleManager\|modules_enabled" backend/app backend/config
```

## Se un update rompe un hook

**Adegua il modulo, non il core.**

- Aggiorna l'import dell'evento nel listener del modulo
- Se un evento sparisce, trova un evento equivalente o un altro punto di aggancio
- **Mai** modificare file in `backend/`

## Rollback

```bash
git checkout dev -- backend/
docker compose build backend && docker compose up -d
```
