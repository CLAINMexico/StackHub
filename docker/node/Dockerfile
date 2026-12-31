# syntax=docker/dockerfile:1
# =================================================================================
# Node: Node.js, PNPM y Git
# =================================================================================
# Las versiones llegan desde .env a través de compose.yaml.
# =================================================================================

ARG NODE_VERSION
FROM node:${NODE_VERSION}-trixie-slim

# Si cualquier parte de un comando falla, se detiene la construcción.
SHELL ["/bin/bash", "-euo", "pipefail", "-c"]

# ---------------------------------------------------------------------------------
# Paquetes del sistema
# ---------------------------------------------------------------------------------
# - ca-certificates, git, openssh-client:  Git por HTTPS y por SSH.
# - less, nano:                            comodidad en la terminal.
RUN apt-get update; \
    apt-get install -y --no-install-recommends \
        ca-certificates \
        git \
        less \
        nano \
        openssh-client; \
    rm -rf /var/lib/apt/lists/*

# ---------------------------------------------------------------------------------
# PNPM
# ---------------------------------------------------------------------------------
ARG PNPM_VERSION
RUN npm install --global "pnpm@${PNPM_VERSION}"; \
    npm cache clean --force

# ---------------------------------------------------------------------------------
# Usuario de trabajo
# ---------------------------------------------------------------------------------
# Es el mismo usuario "dev" del contenedor php. Se elimina el usuario "node" que trae
# la imagen, porque también usa el UID 1000. --non-unique evita errores si el UID o
# GID de tu equipo ya existe en la imagen.
ARG DEV_UID
ARG DEV_GID
RUN userdel --remove node; \
    groupadd --non-unique --gid "${DEV_GID}" dev; \
    useradd --non-unique --uid "${DEV_UID}" --gid dev --create-home --shell /bin/bash dev; \
    # Git rechaza carpetas de otro dueño, y así se ven las que monta Docker Desktop.
    git config --system --add safe.directory '*'
USER dev

WORKDIR /var/www/html
EXPOSE 3000-3009 5173
