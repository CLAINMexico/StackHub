# syntax=docker/dockerfile:1
# =================================================================================
# MinIO
# =================================================================================
# MinIO dejó de publicar imágenes. Silo es su continuación por la comunidad: usa las
# mismas variables MINIO_* y es compatible con S3. La versión llega desde .env a través
# de compose.yaml.
# =================================================================================

ARG MINIO_VERSION
FROM pgsty/silo:${MINIO_VERSION}
