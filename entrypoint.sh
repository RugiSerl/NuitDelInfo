#!/bin/bash

# Création d'un .env par défaut
if [ ! -f /var/www/html/.env ]; then
    echo "Création automatique du fichier .env..."
    cp /var/www/html/env /var/www/html/.env
fi

chmod -R 755 /var/www/html

# Création des dossier writable et activation des permissions
mkdir -p /var/www/html/writable/cache \
         /var/www/html/writable/logs \
         /var/www/html/writable/session \
         /var/www/html/writable/uploads
chmod -R 777 /var/www/html/writable

exec apache2-foreground