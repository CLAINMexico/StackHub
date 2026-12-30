# syntax=docker/dockerfile:1
# =================================================================================
# SQL Server
# =================================================================================
# Usa la imagen oficial y solo agrega un arranque que cierra bien SQL Server. También
# le da a la imagen el nombre del proyecto, igual que php y node. La versión llega
# desde .env a través de compose.yaml.
# =================================================================================

ARG MSSQL_VERSION
FROM mcr.microsoft.com/mssql/server:${MSSQL_VERSION}

COPY --chmod=755 entrypoint.sh /usr/local/bin/stackhub-entrypoint

ENTRYPOINT ["/usr/local/bin/stackhub-entrypoint"]
CMD ["/opt/mssql/bin/sqlservr"]
