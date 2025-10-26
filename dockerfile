# Dockerfile
FROM php:8.0-apache

# Evitar preguntas interactivas y configurar locale si se desea
ENV DEBIAN_FRONTEND=noninteractive

# Instala paquetes necesarios y extensiones PHP comunes
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
       libpq-dev \
       libpng-dev \
       libonig-dev \
       libxml2-dev \
       zip \
       unzip \
       git \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_pgsql mbstring exif pcntl bcmath gd

# Instala Composer (desde la imagen oficial de Composer)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Instalar Xdebug
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

# Instalar mysqli
RUN docker-php-ext-install mysqli

# Configura el document root (apuntar a /var/www/html/public)
ENV APACHE_DOCUMENT_ROOT /var/www/html/public

# Cambia el document root en las configuraciones de Apache
RUN sed -ri -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf \
 && sed -ri -e "s!/var/www/!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Habilita mod_rewrite
RUN a2enmod rewrite

# Asegura permisos para el directorio web (opcional, según tu host)
RUN mkdir -p ${APACHE_DOCUMENT_ROOT} \
 && mkdir -p ${APACHE_DOCUMENT_ROOT}/uploads \
 && chown -R www-data:www-data ${APACHE_DOCUMENT_ROOT} \
 && chmod -R 755 ${APACHE_DOCUMENT_ROOT}/uploads

WORKDIR /home/app

# Exponer puerto 80 (informativo)
EXPOSE 80

RUN echo "xdebug.mode=debug" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.start_with_request=yes" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.client_host=host.docker.internal" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.client_port=9003" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

# Copiar script de inicialización
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Comando por defecto (el contenedor arrancará Apache)
ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]