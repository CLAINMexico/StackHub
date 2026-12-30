#!/bin/bash
# =================================================================================
# MongoDB: respaldar una base de datos
# =================================================================================
# Uso:  docker exec mongo bash /scripts/backup.sh [base]
#
# Sin [base] respalda la base inicial de .env. El archivo queda en la carpeta
# "backups" de MongoDB, dentro de VOLUMES_PATH.
# =================================================================================
set -euo pipefail

database="${1:-$MONGO_INITDB_DATABASE}"
file="/backups/${database}_$(date +%Y-%m-%d_%H%M%S).archive.gz"

mongodump --username "$MONGO_INITDB_ROOT_USERNAME" --password "$MONGO_INITDB_ROOT_PASSWORD" \
    --authenticationDatabase admin --db "$database" --gzip --archive="$file"
echo "Respaldo creado: $file"
