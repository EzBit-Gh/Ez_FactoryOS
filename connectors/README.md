# Connettori I4.0

Predisposizione per microservizi Node esterni (OPC-UA, Modbus, MQTT).

**Stato attuale:** docs-only. Nessun connettore implementato.

Quando implementati, ogni connettore avrà:

- Cartella propria in `connectors/<nome>/`
- Configurazione via `.env`
- Endpoint `/health`
- Avvio opzionale dietro profilo Docker

Vedi [docs/connettori.md](../docs/connettori.md).
