#!/bin/bash
# =================================================================================
# MongoDB: restaurar una base de datos
# =================================================================================
# Uso:  docker exec mongo bash /scripts/restore.sh archivo [base]
#
# PRECAUCIÓN: reemplaza el contenido actual de la base. "archivo" es el nombre de un
# respaldo de la carpeta "backups". Sin [base] restaura la base inicial de .env.
# =================================================================================
set -euo pipefail

file="/backups/${1:?Indica el nombre del respaldo}"
database="${2:-$MONGO_INITDB_DATABASE}"

if [[ ! -f "$file" ]]; then
    echo "No existe el respaldo: $file" >&2
    exit 1
fi

mongorestore --username "$MONGO_INITDB_ROOT_USERNAME" --password "$MONGO_INITDB_ROOT_PASSWORD" \
    --authenticationDatabase admin --nsInclude "$database.*" --drop --gzip --archive="$file"
echo "Base restaurada: $database"
