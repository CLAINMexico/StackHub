<p align="center">
  <img src="./assets/images/branding/stackhub-logotipo.png" alt="StackHub | All your stacks. One hub." width="360" />
</p>

---

## Introducción

**`StackHub | All your stacks. One hub.`** (Todos tus módulos. Un centro.) es un proyecto modular, encargado de crear y montar un entorno de desarrollo seguro, confiable y escalable para aplicaciones empresariales modernas de **`CLAIN México, S.A. de C.V.`**

---

## Objetivo

El objetivo de **`StackHub`** es proporcionar un ambiente de desarrollo capaz de centralizar y estandarizar funcionalidades comunes para distintos proyectos, aplicaciones y servicios internos.

---

## Instalación

Para realizar la instalación de **`StackHub`**, se deben seguir los siguientes pasos:

### 1. Clonar el repositorio

```bash
git clone https://github.com/CLAINMexico/StackHub.git
```

### 2. Entrar al directorio del proyecto

```bash
cd StackHub
```

### 3. Copiar el archivo de variables de entorno

```bash
cp .env.example .env
```

Antes de continuar, ajusta los valores a tu equipo como se indica en [Configuración del `.env`](#configuración-del-env).

### 4. Levantar el ambiente de desarrollo

```bash
docker compose up -d --build
```

---

## Configuración del `.env`

El archivo **`.env.example`** es una plantilla con valores de ejemplo. Los valores de tu equipo se colocan en **`.env`**, que nunca se sube al repositorio.

### Rutas

Son las únicas variables que siempre se deben cambiar. Usa diagonales normales (`/`), también en Windows.

| Sistema | `PROJECTS_PATH` | `VOLUMES_PATH` |
|---|---|---|
| Windows | `"D:/Developments/Projects"` | `"D:/Developments/Volumes"` |
| Linux | `"/home/usuario/projects"` | `"/home/usuario/volumes"` |
| macOS | `"/Users/usuario/projects"` | `"/Users/usuario/volumes"` |

- **`PROJECTS_PATH`**: carpeta donde están tus proyectos.
- **`VOLUMES_PATH`**: carpeta donde se guardan los datos y respaldos de los servicios.

Dentro de `VOLUMES_PATH` crea estas carpetas:

```text
Volumes
├── MicrosoftSQL
│   ├── backups
│   └── data
├── Mailpit
│   └── data
├── MinIO
│   └── data
├── MongoDB
│   └── backups
├── MySQL
│   ├── backups
│   └── data
├── PostgreSQL
│   ├── backups
│   └── data
└── Redis
    └── data
```

Los datos de MongoDB se guardan en un volumen administrado por Docker (`MONGO_DATA=mongo_data`), porque MongoDB no soporta carpetas de Windows ni de macOS. En Linux puedes usar `"${VOLUMES_PATH}/MongoDB/data"`.

### Puertos

Si un puerto ya está ocupado en tu equipo, cambia la variable `*_PORT` correspondiente. Las variables `*_HOST` no se cambian.

### Password de SQL Server

`MSSQL_PASSWORD` necesita 8 caracteres o más y al menos 3 de estos 4 tipos: mayúsculas, minúsculas, números y símbolos. Si no cumple, SQL Server no arranca.

### Variables opcionales

| Variable | Cuándo cambiarla |
|---|---|
| `CONTAINER_PREFIX` | Si necesitas un prefijo en los contenedores, por ejemplo `clainmexico-postgres`. Quita el `#` para activarla. |
| `BIND_ADDRESS` | `127.0.0.1` permite conexiones solo desde tu equipo. Usa `0.0.0.0` para permitir otros equipos de tu red. |
| `WORKSPACE_UID` y `WORKSPACE_GID` | En Linux, usa los valores de `id -u` e `id -g`. En Windows y macOS no se cambian. |
| `PHP_SHORT_OPEN_TAG` | Usa `On` solo si un proyecto antiguo abre PHP con `<?` en lugar de `<?php`. |

---

## Licencia

Este proyecto es privado y propietario.

Copyright (c) CLAIN México, S.A. de C.V.

Todos los derechos reservados.
