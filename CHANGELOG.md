# CHANGELOG | StackHub

## **`v.1.1.0`**

### Resumen

El contenedor **node** publica un rango de puertos, para tener varias aplicaciones encendidas a la vez, y su dirección en el dashboard usa HTTPS.

---

### Cambios

- Se publican los puertos `3001` a `3009` del contenedor **node**, además del `3000` y el `5173`.
- Se agrega la variable `NODE_APPS_PORTS` en **.env.example**.
- La dirección de **node** en el dashboard usa HTTPS, con el mismo dominio del dashboard y el puerto de la aplicación.
- Se actualiza **README.md** con el uso de los puertos y la dirección de **node**.

---

### Mejoras

- No aplica.

---

### Correcciones

- No aplica.

---

## **`v.1.0.1`**

### Resumen

**`StackHub`** pasa a ser de código abierto, con la licencia **Apache 2.0**.

---

### Cambios

- Se agrega **LICENSE** con el texto oficial de la licencia **Apache 2.0**.
- Se agrega **NOTICE** con la autoría de **CLAIN México, S.A. de C.V.**
- Se actualiza la sección **Licencia** de **README.md**, con las reglas de uso del nombre y los logos.

---

### Mejoras

- No aplica.

---

### Correcciones

- No aplica.

---

## **`v.1.0.0`**

### Resumen

Primera versión estable de **`StackHub`**: ambiente de desarrollo completo con **PHP**, **Node**, cuatro bases de datos, **Redis**, **Mailpit**, **MinIO** y dashboard.

---

### Cambios

- Se agrega **msmtp** en el contenedor **php**, para que la función `mail()` entregue los correos a **Mailpit**.

---

### Mejoras

- Se aclara en **README.md** el uso de `CONTAINER_PREFIX` en los comandos y el alcance de `BIND_ADDRESS`.

---

### Correcciones

- Se corrige la función `mail()` de PHP, que no enviaba correos.

---

## **`v.0.5.0`**

### Resumen

Se agrega el dashboard de **`StackHub`**, hecho con **UIkit** e incluido en el contenedor **php**.

---

### Cambios

- Se agrega la página principal, con la versión, la dirección y el estado de cada servicio.
- Se agrega la página **Proyectos**, con el tipo, la ruta y la última modificación de cada carpeta, además de un buscador y un filtro por tipo.
- Se agrega la página **phpinfo**, con la configuración y las extensiones de PHP.
- Se agregan las variables `UIKIT_VERSION` y `DASHBOARD_DB_HOST` en **.env.example**.
- Se agrega la sección **Dashboard** en **README.md**.

---

### Mejoras

- Se agrega la versión al nombre de las imágenes, por ejemplo `stackhub-postgres:19.0`.
- Se dejan de registrar en los logs de **php** las revisiones automáticas de estado.

---

### Correcciones

- No aplica.

---

## **`v.0.4.0`**

### Resumen

Se agregan los servicios de apoyo de **`StackHub`**: **Redis**, **Mailpit** y **MinIO**, cada uno en su propio contenedor.

---

### Cambios

- Se agregan los contenedores **redis**, **mailpit** y **minio** en **compose.yaml**.
- Se actualiza **MinIO** a la imagen de **Silo**, su continuación por la comunidad.
- Se agrega la sección **Redis, Mailpit y MinIO** en **README.md**.

---

### Mejoras

- Se permite elegir los servicios de apoyo en `COMPOSE_PROFILES`.
- Se guardan los datos de los servicios de apoyo en volúmenes de Docker.

---

### Correcciones

- No aplica.

---

## **`v.0.3.0`**

### Resumen

Se agregan las bases de datos de **`StackHub`**: **PostgreSQL**, **MySQL**, **SQL Server** y **MongoDB**, cada una en su propio contenedor.

---

### Cambios

- Se agregan los contenedores **postgres**, **mysql**, **mssql** y **mongo** en **compose.yaml**.
- Se crea la base inicial de SQL Server la primera vez que se levanta.
- Se agregan scripts para respaldar y restaurar cada base de datos.
- Se agregan las variables `COMPOSE_PROFILES` y `MONGO_CACHE_SIZE_GB` en **.env.example**.
- Se agrega la sección **Bases de datos** en **README.md**.

---

### Mejoras

- Se permite elegir desde **.env** qué bases de datos se levantan.
- Se nombran todas las imágenes con el nombre del proyecto, por ejemplo `stackhub-postgres`.
- Se guardan los datos de las bases en volúmenes de Docker y los respaldos en `VOLUMES_PATH`.
- Se cierra **SQL Server** correctamente al detener su contenedor.

---

### Correcciones

- No aplica.

---

## **`v.0.2.0`**

### Resumen

Se agregan los primeros contenedores de **`StackHub`**: **php** y **node**, separados para actualizarlos y reiniciarlos de forma independiente.

---

### Cambios

- Se agrega **compose.yaml** con los contenedores **php** y **node**.
- Se agrega la imagen de **php** con Apache, Composer, Git y las extensiones de PHP.
- Se agrega la imagen de **node** con PNPM y Git.
- Se renombra la variable `APACHE_PORT` a `APACHE_HTTP_PORT` y se usa el puerto `80`.
- Se reemplazan las variables `WORKSPACE_*` por `DEV_*` en **.env.example**.
- Se agregan las variables `NODE_VITE_PORT`, `PNPM_NODE_LINKER`, `APACHE_HTTPS_PORT`, `APACHE_HOSTS` y `CERTS_PATH` en **.env.example**.
- Se agrega la sección **Uso diario** en **README.md**.

---

### Mejoras

- Se permite usar hosts locales con HTTPS, configurables desde **.env**.
- Se comparten la configuración de Git y las llaves SSH entre los dos contenedores.
- Se bloquea en Apache el acceso a archivos y carpetas ocultos, como `.env` y `.git`.

---

### Correcciones

- No aplica.

---

## **`v.0.1.3`**

### Resumen

Se define la configuración compartida de **VS Code** y de **Git** para que los archivos se manejen igual en todos los equipos.

---

### Cambios

- Se agrega la configuración del proyecto en **.vscode/settings.json**.
- Se agrega **.gitattributes** para usar saltos de línea LF en los archivos de texto.

---

### Mejoras

- Se unifican la codificación, la sangría y la limpieza de archivos al guardar.
- Se evitan fallas en los contenedores por saltos de línea de Windows (CRLF).

---

### Correcciones

- No aplica.

---

## **`v.0.1.2`**

### Resumen

Se agrega la plantilla de variables de entorno **.env.example** y se documenta cómo configurar el ambiente local.

---

### Cambios

- Se agrega **.env.example** con las variables del proyecto, organizadas por secciones.
- Se agrega la sección **Configuración del `.env`** en **README.md**.

---

### Mejoras

- Se permite adaptar rutas, puertos y versiones al equipo de cada desarrollador desde un solo archivo.
- Se amplía **.gitignore** para proteger secretos, datos locales y respaldos.
- Se retiran de **.gitignore** las reglas de compilación y pruebas que no aplican al proyecto.

---

### Correcciones

- Se elimina de **.gitignore** la regla de `settings.json`, que no corresponde a este proyecto.

---

## **`v.0.1.1`**

### Resumen

Se agrega el **CHANGELOG.md** raíz del proyecto para concentrar el historial oficial de cambios de **`StackHub`** durante la etapa inicial del proyecto.

---

### Cambios

- Se agrega **CHANGELOG.md** en la raíz del proyecto.

---

### Mejoras

- Se mejora la trazabilidad documental del proyecto.

---

### Correcciones

- No aplica. Esta versión es documental.

---

## **`v.0.1.0`**

### Resumen

Se crea la estructura inicial de **`StackHub`**

---

### Cambios

- Se crea la estructura base del repositorio.
- Se agregan carpetas iniciales.

---

### Mejoras

- Se establece el punto de partida para el desarrollo

---

### Correcciones

- No aplica.

---
