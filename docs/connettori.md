# Connettori I4.0

Predisposizione per integrazione con macchinari e protocolli industriali.

## Stato attuale

I connettori non sono ancora implementati. La cartella `connectors/` è pronta per microservizi Node esterni.

## Protocolli previsti

| Protocollo | Descrizione |
|------------|-------------|
| OPC-UA | Gateway Node verso server OPC-UA |
| Modbus | Poller Modbus TCP (artisan daemon upstream) |
| MQTT | Listener MQTT (artisan daemon upstream) |

## Configurazione (.env)

Variabili predisposte in `.env.example`:

```bash
# OPENMES_API_TOKEN=
# OPCUA_CONNECTION_ID=
# MQTT_CONNECTION_ID=
# MODBUS_CONNECTION_ID=
```

## Requisiti futuri

- Microservizi in `connectors/<nome>/`
- Configurazione via variabili d'ambiente
- Endpoint `/health` per ogni connettore
- Avvio opzionale dietro profilo Docker (non partono di default)

## OpenMES upstream

OpenMES include già:

- `opcua-gateway/` — gateway Node OPC-UA
- Daemon artisan `mqtt:listen` e `modbus:poll` (profilo `connectivity` nel compose upstream)

Quando attiveremo i connettori, valuteremo se riusare i componenti upstream o creare wrapper in `connectors/`.
