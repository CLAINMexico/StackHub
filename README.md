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

La primera vez tarda varios minutos, porque descarga y construye las imágenes.

---

## Uso diario

| Contenedor | Incluye | Desde tu equipo |
|---|---|---|
| `php` | Dashboard, PHP, Apache, Composer y Git | http://localhost y https://localhost |
| `node` | Node.js, PNPM y Git | http://localhost:3000 a http://localhost:3009, y http://localhost:5173 (Vite) |
| `postgres` | PostgreSQL | `localhost`, puerto `5432` |
| `mysql` | MySQL | `localhost`, puerto `3306` |
| `mssql` | SQL Server | `localhost`, puerto `1433` |
| `mongo` | MongoDB | `localhost`, puerto `27017` |
| `redis` | Redis | `localhost`, puerto `6379` |
| `mailpit` | Mailpit | http://localhost:8025 |
| `minio` | MinIO | http://localhost:9001 (consola) y http://localhost:9000 (API S3) |

| Para | Comando |
|---|---|
| Levantar el ambiente | `docker compose up -d` |
| Detener el ambiente | `docker compose stop` |
| Entrar al contenedor de PHP | `docker exec -it php bash` |
| Entrar al contenedor de Node | `docker exec -it node bash` |
| Ver el estado de los contenedores | `docker compose ps` |
| Ver los logs de un contenedor | `docker compose logs -f php` |

### Dashboard

Abre http://localhost, o el host que apunte a toda tu carpeta de proyectos:

| Página | Qué muestra |
|---|---|
| `/` y `/servicios` | Los servicios de `COMPOSE_PROFILES`, con su versión, su dirección y si están encendidos |
| `/proyectos` | Las carpetas de `PROJECTS_PATH`, de la más reciente a la más antigua, con buscador y filtro por tipo |
| `/servicios/php/phpinfo` | La configuración y las extensiones de PHP |

- La dirección de Node siempre usa HTTPS, con el dominio que apunta a toda tu carpeta de proyectos y el puerto de la aplicación, por ejemplo https://mi-ambiente.test:3000. Sin ese dominio usa https://localhost:3000. Tu aplicación debe servir HTTPS con un certificado de ese dominio.
- Si agregas un host para `node:3000`, Node usa ese host. Las direcciones de Mailpit y MinIO usan el host que tengan en [`APACHE_HOSTS`](#hosts-locales-con-https). Las de las bases y Redis usan `DASHBOARD_DB_HOST`.
- No uses `servicios` ni `proyectos` como nombre de una carpeta de proyecto: se abriría la página del dashboard.
- Si tu carpeta de proyectos tiene su propio `index.php` o `index.html`, la portada muestra el tuyo.
- El dashboard no muestra passwords, pero la página de `phpinfo` sí muestra datos técnicos de tu ambiente. Tenlo en cuenta si cambias `BIND_ADDRESS` para dar acceso a otros equipos.

### Proyectos

La carpeta de `PROJECTS_PATH` se ve en `/var/www/html` dentro de los dos contenedores.

- **PHP con carpeta `public`** (Laravel, Symfony): `mi-app` abre en http://mi-app.localhost.
- **PHP simple:** `mi-app` abre en http://localhost/mi-app.
- **Node:** la aplicación debe escuchar en `0.0.0.0`, en un puerto del `3000` al `3009`, o en el `5173` si usa Vite. Usa un puerto distinto por aplicación para tener varias encendidas a la vez.

En Windows instala los paquetes de Node con `pnpm`. `npm` puede fallar, porque necesita enlaces simbólicos y Windows no siempre los permite.

Apache bloquea los archivos y carpetas ocultos, como `.env` y `.git`.

### Hosts locales con HTTPS

Puedes abrir tus proyectos con un dominio propio, por ejemplo https://mi-api.test.

**1. Define tus hosts en `.env`.** El formato es `dominio=destino`, separados con comas. El destino es una carpeta de `PROJECTS_PATH` o una aplicación de Node:

```env
APACHE_HOSTS="mi-api.test=mi-api/public,mi-app.test=node:3000"
```

Para que un dominio muestre toda la carpeta de proyectos, como `localhost`, usa un punto como destino: `mi-ambiente.test=.`

**2. Agrégalos al archivo `hosts` de tu equipo,** con permisos de administrador. En Windows es `C:\Windows\System32\drivers\etc\hosts`; en Linux y macOS, `/etc/hosts`:

```text
127.0.0.1 mi-api.test
127.0.0.1 mi-app.test
```

**3. Crea los certificados de confianza** con [mkcert](https://github.com/FiloSottile/mkcert). Solo la primera vez, instálalo y registra su autoridad de certificados en tu equipo. En Windows, abre una terminal nueva después de instalarlo:

```bash
# Windows. En macOS usa: brew install mkcert
winget install FiloSottile.mkcert
```

```bash
mkcert -install
```

Desde tu carpeta `CERTS_PATH`, crea una carpeta por dominio. Los archivos llevan el mismo nombre que la carpeta, terminados en `.cert.pem` y `.key.pem`:

```bash
mkdir localhost
mkcert -cert-file localhost/localhost.cert.pem -key-file localhost/localhost.key.pem localhost

mkdir mi-api.test
mkcert -cert-file mi-api.test/mi-api.test.cert.pem -key-file mi-api.test/mi-api.test.key.pem mi-api.test

mkdir mi-app.test
mkcert -cert-file mi-app.test/mi-app.test.cert.pem -key-file mi-app.test/mi-app.test.key.pem mi-app.test
```

```text
Certs
├── localhost
│   ├── localhost.cert.pem
│   └── localhost.key.pem
├── mi-api.test
│   ├── mi-api.test.cert.pem
│   └── mi-api.test.key.pem
└── mi-app.test
    ├── mi-app.test.cert.pem
    └── mi-app.test.key.pem
```

Si un dominio no tiene certificado, HTTPS también funciona, pero el navegador muestra una advertencia.

**4. Aplica los cambios:**

```bash
docker compose up -d
```

No hace falta reconstruir las imágenes. El comando depende de lo que cambies:

| Si cambias | Ejecuta |
|---|---|
| Hosts, puertos, rutas o límites de PHP en `.env` | `docker compose up -d` |
| Solo un certificado | `docker compose restart php` |
| Una versión en `.env` o un archivo de `docker/` | `docker compose up -d --build` |

Cada imagen lleva su versión, por ejemplo `stackhub-postgres:19.0`. Al cambiar una versión, la imagen anterior se conserva hasta que la borres con `docker image rm`.

Para confirmar que tus hosts se cargaron, revisa `docker compose logs php`.

- Usa dominios `.test`, que están reservados para pruebas. Con un dominio real, tu equipo deja de ver el sitio publicado mientras esté en tu archivo `hosts`.
- Si cambias `APACHE_HTTPS_PORT`, agrega el puerto a la dirección, por ejemplo https://mi-api.test:8443.
- Si usas Vite con un host propio, agrégalo a `server.allowedHosts` en su configuración.
- El archivo `hosts` también sirve para las bases de datos. Con `127.0.0.1 mi-db.test` puedes usar `mi-db.test` como servidor en tu extensión de VS Code, con el puerto de cada base.

### Bases de datos

**Elegir cuáles se levantan.** Deja en `.env` solo las que uses:

```env
COMPOSE_PROFILES=postgres,mysql
```

Para apagar una que ya está encendida, primero ejecuta `docker compose stop mysql` y después quítala de la lista.

**Conectarte:**

| Desde | Servidor | Puerto |
|---|---|---|
| Tu equipo (VS Code, DBeaver, SSMS, Compass) | `localhost`, o tu propio host | El `*_PORT` de `.env` |
| Tu código en `php` o `node` | `postgres`, `mysql`, `mssql` o `mongo` | `5432`, `3306`, `1433` o `27017` |

- El usuario, el password y la base inicial de cada una están en `.env`. Solo se aplican la primera vez que arranca, cuando todavía no tiene datos.
- **SQL Server** usa un certificado propio: activa "Confiar en el certificado del servidor", o `TrustServerCertificate=1` en tu código. En SSMS el puerto va con coma: `localhost,1433`.
- **MongoDB** necesita `authSource=admin`, por ejemplo `mongodb://usuario:password@localhost:27017/?authSource=admin`.

**Respaldar y restaurar.** Cambia `postgres` por `mysql`, `mssql` o `mongo`:

```bash
# Respalda la base inicial, u otra si agregas su nombre al final
docker exec postgres bash /scripts/backup.sh

# Restaura un archivo de la carpeta "backups". Reemplaza los datos actuales
docker exec postgres bash /scripts/restore.sh nombre-del-respaldo
```

Los respaldos quedan en la carpeta `backups` de cada base, dentro de `VOLUMES_PATH`.

**Antes de cambiar la versión de una base, haz un respaldo.** Una versión mayor nueva puede no abrir los datos de la anterior.

### Redis, Mailpit y MinIO

También se eligen en `COMPOSE_PROFILES`. Desde tu código en `php` o `node` usa estos datos:

| Servicio | Servidor | Acceso |
|---|---|---|
| Redis | `redis`, puerto `6379` | Sin password |
| Mailpit (SMTP) | `mailpit`, puerto `1025` | Sin usuario, password ni cifrado |
| MinIO (S3) | `http://minio:9000` | `MINIO_ROOT_USER` y `MINIO_ROOT_PASSWORD` de `.env` |

- **Mailpit** guarda los correos que envían tus proyectos y nunca los entrega. Revísalos en http://localhost:8025. La función `mail()` de PHP ya los envía ahí, sin configurar nada.
- **MinIO** no trae buckets: crea el primero en la consola, http://localhost:9001. En tu cliente S3 usa la región `us-east-1` y activa las rutas con el bucket (`use_path_style_endpoint` en Laravel).
- **Con tu propio host y HTTPS:** agrégalos a [`APACHE_HOSTS`](#hosts-locales-con-https), uno por página: `mi-correo.test=mailpit:8025,mi-minio.test=minio:9001,mi-s3.test=minio:9000`. Redis no lo necesita, porque no tiene página web.

### Git

Los dos contenedores comparten la configuración de Git y las llaves SSH. Solo se configura una vez, desde cualquiera de ellos:

```bash
git config --global user.name "Tu nombre"
git config --global user.email "tu@correo.com"
```

---

## Configuración del `.env`

El archivo **`.env.example`** es una plantilla con valores de ejemplo. Los valores de tu equipo se colocan en **`.env`**, que nunca se sube al repositorio.

### Rutas

Son las únicas variables que siempre se deben cambiar. Usa diagonales normales (`/`), también en Windows.

| Sistema | `PROJECTS_PATH` | `VOLUMES_PATH` | `CERTS_PATH` |
|---|---|---|---|
| Windows | `"D:/Developments/Projects"` | `"D:/Developments/Volumes"` | `"D:/Developments/Certs"` |
| Linux | `"/home/usuario/projects"` | `"/home/usuario/volumes"` | `"/home/usuario/certs"` |
| macOS | `"/Users/usuario/projects"` | `"/Users/usuario/volumes"` | `"/Users/usuario/certs"` |

- **`PROJECTS_PATH`**: carpeta donde están tus proyectos.
- **`VOLUMES_PATH`**: carpeta donde se guardan los respaldos de las bases de datos.
- **`CERTS_PATH`**: carpeta donde se guardan los certificados HTTPS. Puede estar vacía.

Dentro de `VOLUMES_PATH` crea estas carpetas:

```text
Volumes
├── MicrosoftSQL
│   └── backups
├── MongoDB
│   └── backups
├── MySQL
│   └── backups
└── PostgreSQL
    └── backups
```

Los datos de todos los servicios se guardan en volúmenes administrados por Docker, y los respaldos de las bases en `VOLUMES_PATH`.

**Precaución:** `docker compose down -v` borra los datos de las bases, Redis, Mailpit y MinIO. `docker compose down`, sin `-v`, los conserva.

En Windows y macOS no guardes los datos de las bases en una carpeta: PostgreSQL y MongoDB pueden fallar, y todas escriben más lento. En Linux sí puedes hacerlo, por ejemplo con `POSTGRES_DATA="${VOLUMES_PATH}/PostgreSQL/data"`. Elígelo antes de guardar información, porque cambiarlo no mueve los datos.

En Linux, SQL Server necesita permiso para escribir en su carpeta: `sudo chown -R 10001 MicrosoftSQL`, desde `VOLUMES_PATH`.

### Puertos

Si un puerto ya está ocupado en tu equipo, cambia la variable `*_PORT` correspondiente. Las variables `*_HOST` no se cambian.

`NODE_APPS_PORTS` es un rango y siempre debe tener 9 puertos, porque corresponden del `3001` al `3009` del contenedor `node`. Por ejemplo, con `3101-3109` el `3001` del contenedor se abre en http://localhost:3101.

### Password de SQL Server

`MSSQL_PASSWORD` necesita 8 caracteres o más y al menos 3 de estos 4 tipos: mayúsculas, minúsculas, números y símbolos. Si no cumple, SQL Server no arranca.

### Usuario y password de MinIO

`MINIO_ROOT_USER` necesita 3 caracteres o más, y `MINIO_ROOT_PASSWORD`, 8 o más. Si no cumplen, MinIO no arranca.

### Variables opcionales

| Variable | Cuándo cambiarla |
|---|---|
| `COMPOSE_PROFILES` | Bases y servicios que se levantan, separados con comas: `postgres`, `mysql`, `mssql`, `mongo`, `redis`, `mailpit` y `minio`. |
| `MSSQL_MEMORY_LIMIT_MB` y `MONGO_CACHE_SIZE_GB` | Memoria máxima de SQL Server (al menos `2000`) y de la caché de MongoDB. |
| `DASHBOARD_DB_HOST` | Si agregaste un host para tus bases en el archivo `hosts` de tu equipo, por ejemplo `mi-db.test`. Es el que muestra el dashboard. |
| `CONTAINER_PREFIX` | Si necesitas un prefijo en los contenedores, por ejemplo `mi-prefijo-php`. Quita el `#` para activarla y usa ese nombre en los comandos `docker exec`. |
| `BIND_ADDRESS` | `127.0.0.1` permite conexiones solo desde tu equipo. Con `0.0.0.0` cualquier equipo de tu red puede entrar a todos los servicios, también a las bases. |
| `DEV_UID` y `DEV_GID` | En Linux, usa los valores de `id -u` e `id -g`. En Windows y macOS no se cambian. |
| `PNPM_NODE_LINKER` | `hoisted` funciona en cualquier equipo. Los monorepos de PNPM necesitan enlaces simbólicos; donde estén permitidos, puedes usar `isolated`, el modo normal de PNPM. |
| `PHP_SHORT_OPEN_TAG` | Usa `On` solo si un proyecto antiguo abre PHP con `<?` en lugar de `<?php`. |

---

## Licencia

Copyright 2026 CLAIN México, S.A. de C.V.

El código de StackHub es libre y gratuito, con la licencia [Apache 2.0](LICENSE). Puedes usarlo, modificarlo y compartirlo, también en proyectos comerciales. Si lo distribuyes, conserva los archivos **LICENSE** y **NOTICE**, que dan crédito a CLAIN México, e indica qué archivos modificaste.

**Nombre y logos:** la licencia no incluye el nombre ni los logos de StackHub y de CLAIN México.

- Puedes conservarlos al usar StackHub o al compartirlo sin cambios, y mencionarlos para decir de dónde viene tu versión.
- Si distribuyes una versión modificada, usa otro nombre y otro logo, para que no se confunda con la oficial.

Los programas que se instalan en los contenedores, como MySQL o SQL Server, tienen sus propias licencias.
