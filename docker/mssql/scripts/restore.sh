#!/bin/bash
# =================================================================================
# SQL Server: restaurar una base de datos
# =================================================================================
# Uso:  docker exec mssql bash /scripts/restore.sh archivo [base]
#
# PRECAUCIÓN: reemplaza el contenido actual de la base. "archivo" es el nombre de un
# respaldo de la carpeta "backups". Sin [base] restaura la base inicial de .env.
# =================================================================================
set -euo pipefail

file="/backups/${1:?Indica el nombre del respaldo}"
database="${2:-$MSSQL_DATABASE}"

if [[ ! -f "$file" ]]; then
    echo "No existe el respaldo: $file" >&2
    exit 1
fi

export SQLCMDPASSWORD="$MSSQL_SA_PASSWORD"
/opt/mssql-tools18/bin/sqlcmd -C -b -S localhost -U sa -Q "
    IF DB_ID(N'$database') IS NOT NULL
        ALTER DATABASE [$database] SET SINGLE_USER WITH ROLLBACK IMMEDIATE;
    RESTORE DATABASE [$database] FROM DISK = N'$file' WITH REPLACE;
    ALTER DATABASE [$database] SET MULTI_USER;"
echo "Base restaurada: $database"
