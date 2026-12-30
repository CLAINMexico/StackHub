#!/bin/bash
# =================================================================================
# PostgreSQL: restaurar una base de datos
# =================================================================================
# Uso:  docker exec postgres bash /scripts/restore.sh archivo [base]
#
# PRECAUCIÓN: reemplaza el contenido actual de la base. "archivo" es el nombre de un
# respaldo de la carpeta "backups". Sin [base] restaura la base inicial de .env.
# =================================================================================
set -euo pipefail

file="/backups/${1:?Indica el nombre del respaldo}"
database="${2:-$POSTGRES_DB}"

if [[ ! -f "$file" ]]; then
    echo "No existe el respaldo: $file" >&2
    exit 1
fi

# Crea la base si no existe.
if ! psql --username "$POSTGRES_USER" --dbname "$database" --command '' 2>/dev/null; then
    createdb --username "$POSTGRES_USER" "$database"
fi
pg_restore --username "$POSTGRES_USER" --dbname "$database" --clean --if-exists \
    --single-transaction "$file"
echo "Base restaurada: $database"
