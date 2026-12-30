#!/bin/bash
# =================================================================================
# SQL Server: respaldar una base de datos
# =================================================================================
# Uso:  docker exec mssql bash /scripts/backup.sh [base]
#
# Sin [base] respalda la base inicial de .env. El archivo queda en la carpeta
# "backups" de SQL Server, dentro de VOLUMES_PATH.
# =================================================================================
set -euo pipefail

database="${1:-$MSSQL_DATABASE}"
file="/backups/${database}_$(date +%Y-%m-%d_%H%M%S).bak"

export SQLCMDPASSWORD="$MSSQL_SA_PASSWORD"
/opt/mssql-tools18/bin/sqlcmd -C -b -S localhost -U sa -Q "
    BACKUP DATABASE [$database] TO DISK = N'$file' WITH INIT, COMPRESSION;"
echo "Respaldo creado: $file"
