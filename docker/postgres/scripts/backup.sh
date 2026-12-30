#!/bin/bash
# =================================================================================
# PostgreSQL: respaldar una base de datos
# =================================================================================
# Uso:  docker exec postgres bash /scripts/backup.sh [base]
#
# Sin [base] respalda la base inicial de .env. El archivo queda en la carpeta
# "backups" de PostgreSQL, dentro de VOLUMES_PATH.
# =================================================================================
set -euo pipefail

database="${1:-$POSTGRES_DB}"
file="/backups/${database}_$(date +%Y-%m-%d_%H%M%S).dump"

pg_dump --username "$POSTGRES_USER" --format custom --file "$file" "$database"
echo "Respaldo creado: $file"
