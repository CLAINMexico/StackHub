# syntax=docker/dockerfile:1
# =================================================================================
# PostgreSQL
# =================================================================================
# Usa la imagen oficial sin cambios. Sirve para que la imagen lleve el nombre del
# proyecto, igual que php y node. La versión llega desde .env a través de compose.yaml.
# =================================================================================

ARG POSTGRES_VERSION
FROM postgres:${POSTGRES_VERSION}
