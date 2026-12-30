#!/bin/bash
# =================================================================================
# Arranque del contenedor php
# =================================================================================
# 1. Prepara los certificados HTTPS.
# 2. Crea los sitios de Apache definidos en APACHE_HOSTS.
# 3. Inicia Apache.
# =================================================================================
set -euo pipefail

CERTS_DIR=/certs
APACHE_DIR=/etc/apache2/stackhub

# ---------------------------------------------------------------------------------
# Certificados HTTPS
# ---------------------------------------------------------------------------------
# Cada host tiene su carpeta en CERTS_PATH, por ejemplo:
#   mi-api.test/mi-api.test.cert.pem
#   mi-api.test/mi-api.test.key.pem
# Si no existe, se crea un certificado temporal: HTTPS funciona, pero el navegador
# muestra una advertencia. $1 = host.
prepare_cert() {
    local source="$CERTS_DIR/$1/$1" target="$APACHE_DIR/certs/$1"
    mkdir -p "$target"
    if [[ -r "$source.cert.pem" && -r "$source.key.pem" ]]; then
        cp "$source.cert.pem" "$target/cert.pem"
        cp "$source.key.pem" "$target/key.pem"
        echo "StackHub: $1 usa el certificado de CERTS_PATH."
    else
        openssl req -x509 -newkey ec -pkeyopt ec_paramgen_curve:prime256v1 -nodes -days 365 \
            -subj "/CN=$1" \
            -addext "basicConstraints=critical,CA:FALSE" \
            -addext "subjectAltName=DNS:$1" \
            -keyout "$target/key.pem" -out "$target/cert.pem" 2>/dev/null
        echo "StackHub: $1 usa un certificado temporal."
    fi
}

rm -rf "$APACHE_DIR/certs"
prepare_cert localhost

# ---------------------------------------------------------------------------------
# Hosts locales
# ---------------------------------------------------------------------------------
# Escribe el contenido de un sitio. $1 = host, $2 = destino.
write_site() {
    echo "    ServerName $1"
    if [[ "$2" =~ ^[A-Za-z0-9_-]+:[0-9]+$ ]]; then
        # Aplicación en otro contenedor, por ejemplo node:3000.
        # retry=0 evita esperar un minuto cuando la aplicación se acaba de iniciar.
        # Las rutas ocultas se permiten porque Vite las usa y no son archivos de Apache.
        cat <<SITE
    ProxyPreserveHost On
    ProxyPass "/" "http://$2/" upgrade=websocket disablereuse=on retry=0
    <LocationMatch "/\.">
        Require all granted
    </LocationMatch>
SITE
    else
        # Carpeta dentro de PROJECTS_PATH, por ejemplo mi-app/public.
        echo "    DocumentRoot \"/var/www/html/$2\""
        # La carpeta de proyectos completa muestra también el dashboard.
        if [[ "$2" == "." ]]; then
            echo "    Include /etc/apache2/stackhub-dashboard.conf"
        fi
    fi
}

: > "$APACHE_DIR/hosts.conf"
IFS=',' read -ra entries <<< "${APACHE_HOSTS:-}"
for entry in "${entries[@]}"; do
    # Quita los espacios de los extremos.
    entry="$(sed -E 's/^[[:space:]]+|[[:space:]]+$//g' <<< "$entry")"
    [[ -z "$entry" ]] && continue

    host="${entry%%=*}"
    target="${entry#*=}"
    if [[ "$entry" != *=* || ! "$host" =~ ^[A-Za-z0-9][A-Za-z0-9.-]*$ || -z "$target" || "$target" == *..* || "$target" == *[\"\\\$%]* ]]; then
        echo "StackHub: se omitió \"$entry\" de APACHE_HOSTS. Usa host=carpeta o host=contenedor:puerto." >&2
        continue
    fi

    prepare_cert "$host"
    {
        echo "<VirtualHost *:80>"
        write_site "$host" "$target"
        echo "</VirtualHost>"
        echo "<VirtualHost *:443>"
        echo "    SSLEngine on"
        echo "    SSLCertificateFile $APACHE_DIR/certs/$host/cert.pem"
        echo "    SSLCertificateKeyFile $APACHE_DIR/certs/$host/key.pem"
        echo "    RequestHeader set X-Forwarded-Proto https"
        write_site "$host" "$target"
        echo "</VirtualHost>"
    } >> "$APACHE_DIR/hosts.conf"
    echo "StackHub: https://$host -> $target"
done

exec docker-php-entrypoint "$@"
