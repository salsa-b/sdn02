#!/bin/sh
set -e

PORT_NUM="${PORT:-8080}"
sed -i "s/Listen 80/Listen ${PORT_NUM}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT_NUM}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p /var/www/html/assets/img
if [ -d /opt/initial-img ]; then
  cp -rn /opt/initial-img/* /var/www/html/assets/img/ 2>/dev/null || true
fi
chown -R www-data:www-data /var/www/html/assets/img

exec apache2-foreground
