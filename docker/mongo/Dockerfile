# syntax=docker/dockerfile:1
# =================================================================================
# MongoDB
# =================================================================================
# Usa la imagen oficial sin cambios. Sirve para que la imagen lleve el nombre del
# proyecto, igual que php y node. La versión llega desde .env a través de compose.yaml.
# =================================================================================

ARG MONGO_VERSION
FROM mongo:${MONGO_VERSION}
