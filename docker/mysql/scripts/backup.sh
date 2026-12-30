#!/bin/bash
# =================================================================================
# MySQL: respaldar una base de datos
# =================================================================================
# Uso:  docker exec mysql bash /scripts/backup.sh [base]
#
# Sin [base] respalda la base inicial de .env. El archivo queda en la carpeta
# "backups" de MySQL, dentro de VOLUMES_PATH.
# =================================================================================
set -euo pipefail

database="${1:-$MYSQL_DATABASE}"
file="/backups/${database}_$(date +%Y-%m-%d_%H%M%S).sql.gz"

export MYSQL_PWD="$MYSQL_ROOT_PASSWORD"
mysqldump --user root --single-transaction --routines --triggers --events \
    --set-gtid-purged=OFF "$database" \
    | gzip > "$file"
echo "Respaldo creado: $file"
