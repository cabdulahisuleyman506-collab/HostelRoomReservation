#!/bin/sh
set -eu
port="${PORT:-8080}"
case "$port" in *[!0-9]*|'') echo 'Invalid PORT' >&2; exit 1;; esac
mkdir -p /var/www/html/storage/uploads
chown www-data:www-data /var/www/html/storage/uploads
chmod 750 /var/www/html/storage/uploads
echo 'Inspecting Apache MPM configuration'
ls -l /etc/apache2/mods-enabled/mpm_* || true
grep -n 'LoadModule.*mpm_' /etc/apache2/mods-enabled/mpm_*.load || true
grep -n 'mods-enabled' /etc/apache2/apache2.conf || true
sed -i "s/Listen 80$/Listen ${port}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${port}>/" /etc/apache2/sites-available/000-default.conf
exec apache2-foreground
