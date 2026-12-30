# syntax=docker/dockerfile:1
# =================================================================================
# PHP: Apache, PHP, Composer y Git
# =================================================================================
# Las versiones llegan desde .env a través de compose.yaml. No tienen un valor
# predeterminado aquí para que exista un solo lugar donde cambiarlas.
# =================================================================================

ARG PHP_VERSION
ARG COMPOSER_VERSION
ARG PIE_VERSION

# Etapas auxiliares: de estas imágenes oficiales solo se copian los programas.
FROM composer:${COMPOSER_VERSION} AS composer
FROM ghcr.io/php/pie:${PIE_VERSION}-bin AS pie

# Imagen final: PHP y Apache ya vienen integrados.
FROM php:${PHP_VERSION}-apache-trixie

# Si cualquier parte de un comando falla, se detiene la construcción.
SHELL ["/bin/bash", "-euo", "pipefail", "-c"]

# ---------------------------------------------------------------------------------
# Paquetes del sistema
# ---------------------------------------------------------------------------------
# - git, unzip:                  los usan Composer y PIE para descargar paquetes.
# - less, nano, openssh-client:  comodidad en la terminal y Git por SSH.
# - lib*-dev:                    necesarios para compilar las extensiones de PHP.
# - msodbcsql18:                 driver de Microsoft que usan sqlsrv y pdo_sqlsrv.
#                                Instalarlo acepta su licencia (ACCEPT_EULA=Y).
ADD https://packages.microsoft.com/keys/microsoft-2025.asc /etc/apt/keyrings/microsoft.asc
RUN chmod 644 /etc/apt/keyrings/microsoft.asc; \
    echo "deb [arch=amd64,arm64 signed-by=/etc/apt/keyrings/microsoft.asc] https://packages.microsoft.com/debian/13/prod trixie main" \
        > /etc/apt/sources.list.d/microsoft.list; \
    apt-get update; \
    ACCEPT_EULA=Y apt-get install -y --no-install-recommends \
        git \
        less \
        libfreetype6-dev \
        libicu-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libpq-dev \
        libssl-dev \
        libwebp-dev \
        libzip-dev \
        msmtp \
        msodbcsql18 \
        nano \
        openssh-client \
        unixodbc-dev \
        unzip; \
    rm -rf /var/lib/apt/lists/*

# ---------------------------------------------------------------------------------
# Extensiones de PHP incluidas en el código fuente de PHP
# ---------------------------------------------------------------------------------
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp; \
    docker-php-ext-install -j"$(nproc)" \
        bcmath \
        exif \
        gd \
        intl \
        mbstring \
        mysqli \
        pcntl \
        pdo_mysql \
        pdo_pgsql \
        pgsql \
        sockets \
        zip

# ---------------------------------------------------------------------------------
# Extensiones de PHP externas: Redis, MongoDB y SQL Server
# ---------------------------------------------------------------------------------
ARG PHP_REDIS_VERSION
ARG PHP_MONGODB_VERSION
ARG PHP_SQLSRV_VERSION
COPY --from=pie /pie /usr/local/bin/pie
RUN pie install "phpredis/phpredis:${PHP_REDIS_VERSION}"; \
    pie install "mongodb/mongodb-extension:${PHP_MONGODB_VERSION}"; \
    pie install "microsoft/sqlsrv:${PHP_SQLSRV_VERSION}"; \
    pie install "microsoft/pdo_sqlsrv:${PHP_SQLSRV_VERSION}"; \
    # Comprueba que todas cargan; si falta una, la construcción falla aquí.
    for ext in redis mongodb sqlsrv pdo_sqlsrv; do php -r "exit(extension_loaded('$ext') ? 0 : 1);"; done

# ---------------------------------------------------------------------------------
# Composer
# ---------------------------------------------------------------------------------
COPY --from=composer /usr/bin/composer /usr/local/bin/composer

# ---------------------------------------------------------------------------------
# Dashboard de StackHub
# ---------------------------------------------------------------------------------
# Se guarda fuera de /var/www/html, porque ahí se monta tu carpeta de proyectos. UIkit
# se incluye en la imagen para que funcione sin internet.
ARG UIKIT_VERSION
RUN mkdir -p /opt/stackhub/dashboard/uikit; \
    curl -fsSL "https://registry.npmjs.org/uikit/-/uikit-${UIKIT_VERSION}.tgz" \
        | tar -xz -C /opt/stackhub/dashboard/uikit --strip-components=2 \
            package/dist/css/uikit.min.css \
            package/dist/js/uikit.min.js \
            package/dist/js/uikit-icons.min.js
COPY dashboard /opt/stackhub/dashboard
RUN chmod -R a+rX /opt/stackhub

# ---------------------------------------------------------------------------------
# Configuración de PHP y Apache
# ---------------------------------------------------------------------------------
RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"
COPY config/stackhub.ini $PHP_INI_DIR/conf.d/zz-stackhub.ini
COPY apache/stackhub.conf /etc/apache2/sites-available/000-default.conf
COPY apache/dashboard.conf /etc/apache2/stackhub-dashboard.conf
RUN a2enmod headers proxy proxy_http rewrite ssl vhost_alias

# Prepara los certificados y los hosts locales cada vez que arranca el contenedor.
COPY --chmod=755 scripts/entrypoint.sh /usr/local/bin/stackhub-entrypoint

# ---------------------------------------------------------------------------------
# Usuario de trabajo
# ---------------------------------------------------------------------------------
# Apache y la terminal corren como "dev", no como root. --non-unique evita errores
# si el UID o GID de tu equipo ya existe en la imagen.
ARG DEV_UID
ARG DEV_GID
RUN groupadd --non-unique --gid "${DEV_GID}" dev; \
    useradd --non-unique --uid "${DEV_UID}" --gid dev --create-home --shell /bin/bash dev; \
    # Git rechaza carpetas de otro dueño, y así se ven las que monta Docker Desktop.
    git config --system --add safe.directory '*'; \
    # Aquí se guardan los certificados y los sitios que se crean al arrancar.
    install -d -o dev -g dev /etc/apache2/stackhub
ENV APACHE_RUN_USER=dev APACHE_RUN_GROUP=dev
USER dev

WORKDIR /var/www/html
EXPOSE 80 443

ENTRYPOINT ["stackhub-entrypoint"]
CMD ["apache2-foreground"]
