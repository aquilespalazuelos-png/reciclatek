# Imagen base: PHP 8.2 con Apache ya integrado
FROM php:8.2.7-apache

ARG DEBIAN_FRONTEND=noninteractive

# Paquetes del sistema: ProFTPD, utilidades y librerías para gd, zip y mbstring
# - libonig-dev  -> necesario para compilar mbstring (oniguruma)
# - libjpeg62-turbo-dev -> soporte JPEG en gd
RUN apt-get update && apt-get install -y --no-install-recommends \
    proftpd-basic \
    openssl \
    nano \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    && rm -rf /var/lib/apt/lists/* \
    && apt-get clean

# Nombre del servidor para evitar el warning de Apache
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Configuración personalizada de PHP
COPY php.ini /usr/local/etc/php/php.ini

# Configurar gd con freetype y jpeg, y compilar las extensiones.
# (pdo NO se incluye: ya viene cargado en la imagen base y provoca "already loaded")
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j1 zip mysqli pdo_mysql gd exif mbstring

# Módulos de Apache (socache_shmcb es necesario para SSL)
RUN a2enmod userdir rewrite headers ssl socache_shmcb

# Usuario debian, su contraseña y su carpeta public_html
# (la contraseña es necesaria para que ProFTPD autentique por sistema)
RUN useradd -m -s /bin/bash debian \
    && echo "debian:debian" | chpasswd \
    && mkdir -p /home/debian/public_html \
    && chown -R debian:debian /home/debian/public_html \
    && chmod 755 /home/debian \
    && chmod -R 755 /home/debian/public_html

# Directorio de logs del VirtualHost
RUN mkdir -p /var/log/apache2/debian

# Certificado SSL autofirmado para HTTPS (reciclatek.local)
RUN mkdir -p /etc/apache2/ssl \
    && openssl req -x509 -nodes -days 3650 -newkey rsa:2048 \
        -keyout /etc/apache2/ssl/reciclatek.key \
        -out /etc/apache2/ssl/reciclatek.crt \
        -subj "/C=MX/ST=Sinaloa/L=Culiacan/O=ReciclaTek/CN=reciclatek.local"

# Copiar el VirtualHost del sitio (ESTE ES EL QUE SE ACTIVA)
COPY debian.fimaz.net.conf /etc/apache2/sites-available/debian.fimaz.net.conf

# Activar el sitio del usuario y desactivar el sitio por defecto
RUN a2ensite debian.fimaz.net.conf && a2dissite 000-default.conf default-ssl.conf

# Configuración de ProFTPD
COPY proftpd.conf /etc/proftpd/proftpd.conf

# Asegurar permisos de ProFTPD
RUN chown root:root /etc/proftpd/proftpd.conf \
    && chmod 0644 /etc/proftpd/proftpd.conf

EXPOSE 21 80 443 30000-30009

CMD ["apache2-foreground"]