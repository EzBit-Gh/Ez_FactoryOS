# Modulo Agricolo

Template di modulo per tracciabilità lotti in produzione agricola.

## Funzionalità

Al completamento di un work order (`WorkOrderCompleted`), registra un log con il numero ordine.

## Hook usati

- `App\Events\WorkOrder\WorkOrderCompleted`

## Abilitazione

Admin → Modules → Agricolo

## Sviluppo futuro

- Tabella `agricolo_lotti` con migration
- Route `/agricolo/lotti` per consultazione
- Integrazione con ERP/magazzino
