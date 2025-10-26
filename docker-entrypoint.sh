#!/bin/bash

# Script de inicialización para el contenedor PHP
# Asegura que los permisos estén correctos para uploads

# Crear directorio uploads si no existe
mkdir -p /var/www/html/public/uploads

# Establecer permisos correctos
chown -R www-data:www-data /var/www/html/public/uploads
chmod -R 755 /var/www/html/public/uploads

# Ejecutar el comando original
exec "$@"
