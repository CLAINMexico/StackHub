#!/bin/bash
# =================================================================================
# MySQL: restaurar una base de datos
# =================================================================================
# Uso:  docker exec mysql bash /scripts/restore.sh archivo [base]
#
# PRECAUCIÓN: reemplaza el contenido actual de la base. "archivo" es el nombre de un
# respaldo de la carpeta "backups". Sin [base] restaura la base inicial de .env.
# =================================================================================
set -euo pipefail

file="/backups/${1:?Indica el nombre del respaldo}"
database="${2:-$MYSQL_DATABASE}"

if [[ ! -f "$file" ]]; then
    echo "No existe el respaldo: $file" >&2
    exit 1
fi

# Comprueba que el respaldo no esté dañado antes de borrar la base actual.
gunzip --test "$file"

export MYSQL_PWD="$MYSQL_ROOT_PASSWORD"
mysql --user root --execute "DROP DATABASE IF EXISTS \`$database\`; CREATE DATABASE \`$database\`;"
gunzip --stdout "$file" | mysql --user root "$database"
echo "Base restaurada: $database"
