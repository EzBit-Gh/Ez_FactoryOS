# Cursor Agents — Ez Factory OS

Prompt riutilizzabili per agenti Cursor. Copia-incolla il blocco desiderato.

---

## Dev Agent

**Obiettivo:** Implementare una feature o estendere un modulo esistente in `modules/`.

**Input:** Descrizione della feature, modulo target (es. `Agricolo`), eventi/hook da usare.

**Output:** Codice in `modules/<Nome>/` (Listener, Controller, migration, route, test minimi).

**Limiti:**
- MAI modificare `backend/`
- Verificare che l'evento/hook esista e sia dispatchato prima di usarlo
- Aggiornare `docs/moduli.md` e `CHANGELOG.md` se aggiungi funzionalità visibile
- Niente `dd()`/`console.log` nei commit

```
Implementa [DESCRIZIONE FEATURE] nel modulo modules/[NomeModulo]/.
Usa Event::listen su [Evento] se applicabile.
Non toccare backend/. Scrivi test minimi in modules/[NomeModulo]/tests/.
Aggiorna docs e CHANGELOG.
```

---

## Module Agent

**Obiettivo:** Scaffoldare un nuovo modulo da zero.

**Input:** Nome modulo, descrizione breve, eventi da ascoltare (opzionale).

**Output:** Struttura completa in `modules/<Nome>/` con `module.json`, ServiceProvider, cartelle standard.

**Limiti:**
- Seguire la struttura di `modules/Agricolo/` come template
- Campo `provider` in `module.json` (stringa singola, non array)
- Namespace `Modules\<Nome>\`

```
Crea un nuovo modulo "modules/[NomeModulo]/" con:
- module.json (name, display_name, description, version, author, provider, hooks)
- Providers/[Nome]ServiceProvider.php con loadMigrationsFrom, loadRoutesFrom, loadViewsFrom
- Listeners/ (se serve)
- routes/web.php, database/migrations/, views/, README.md
Usa modules/Agricolo/ come riferimento. Non toccare backend/.
```

---

## Docs Agent

**Obiettivo:** Aggiornare documentazione dopo una modifica.

**Input:** Descrizione della modifica, file/modulo coinvolti.

**Output:** `docs/` aggiornato, `CHANGELOG.md` aggiornato, `mkdocs build --strict` verde.

**Limiti:**
- Docs in italiano
- Non modificare il piano o file di config non-docs

```
Aggiorna la documentazione per [DESCRIZIONE MODIFICA].
File coinvolti: [lista].
Aggiorna docs/ e CHANGELOG.md.
Verifica: mkdocs build --strict
```

---

## Upstream-Sync Agent

**Obiettivo:** Eseguire o spiegare l'import di OpenMES e verificare compatibilità moduli.

**Input:** Ref/tag OpenMES (opzionale, default `main`).

**Output:** Report su import, verifica hook/eventi, stato moduli.

**Limiti:**
- Usare solo `scripts/import-openmes.sh`
- NON modificare `backend/` manualmente
- Se un hook è rotto, proporre fix nel modulo (non nel core)

```
Esegui (o spiega) scripts/import-openmes.sh con OPENMES_REF=[ref].
Verifica:
1) WorkOrderCompleted esiste ed è dispatchato?
2) ModuleManager scopre modules/*/module.json?
3) I moduli in modules/ reggono dopo l'update?
Proponi fix solo in modules/, mai in backend/.
```

---

## Review Agent

**Obiettivo:** Review semplice del codice prima di merge.

**Input:** Diff o elenco file modificati.

**Output:** Checklist: sicurezza, modularità, test, docs.

**Limiti:**
- Review leggera, non bloccare per stile minore
- Focus: segreti, modifiche a backend/, test assenti su feature nuove

```
Review dei cambiamenti:
- Nessun segreto hardcoded?
- Nessuna modifica in backend/?
- Moduli rispettano struttura e hook?
- Test presenti per feature nuove?
- docs/ e CHANGELOG aggiornati?
Elenca problemi critici e suggerimenti.
```
