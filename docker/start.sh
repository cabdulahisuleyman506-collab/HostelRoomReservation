#!/bin/sh
set -eu
port="${PORT:-8080}"
case "$port" in *[!0-9]*|'') echo 'Invalid PORT' >&2; exit 1;; esac
mkdir -p /var/www/html/storage/uploads
chown www-data:www-data /var/www/html/storage/uploads
chmod 750 /var/www/html/storage/uploads
rm -f /etc/apache2/mods-enabled/mpm_event.load /etc/apache2/mods-enabled/mpm_event.conf /etc/apache2/mods-enabled/mpm_worker.load /etc/apache2/mods-enabled/mpm_worker.conf
sed -i "s/Listen 80$/Listen ${port}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${port}>/" /etc/apache2/sites-available/000-default.conf
exec apache2-foreground
