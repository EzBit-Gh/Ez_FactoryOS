#!/usr/bin/env bash
set -euo pipefail
OPENMES_REPO="${OPENMES_REPO:-https://github.com/Mes-Open/OpenMes.git}"
OPENMES_REF="${OPENMES_REF:-main}"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
TMP="$(mktemp -d)"; trap 'rm -rf "$TMP"' EXIT

echo "-> Clono OpenMES @ $OPENMES_REF"
git clone --depth 1 --branch "$OPENMES_REF" "$OPENMES_REPO" "$TMP/openmes"

echo "-> Sincronizzo SOLO backend/ (il core). modules/ connectors/ docs/ .env e config nostri restano intatti."
rsync -a --delete --exclude '.env' "$TMP/openmes/backend/" "$ROOT/backend/"

echo "-> Import completato. Verifiche consigliate:"
echo "   1) docker compose build backend && docker compose up -d"
echo "   2) Fase 7: gli eventi/hook sono ancora dispatchati?"
echo "   3) I moduli in modules/ sono ancora caricati? (Admin -> Modules)"
