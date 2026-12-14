#!/bin/sh
PORT=${PORT:-80}
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
# Render Disk /data ga ulangan bo'lsa, bot ma'lumotlari saqlanib qoladi
if [ -d /data ]; then
  for d in set user pul; do
    mkdir -p /data/$d
    rm -rf /var/www/html/bot/$d
    ln -s /data/$d /var/www/html/bot/$d
  done
  chown -R www-data:www-data /data
fi
chown -R www-data:www-data /var/www/html/bot
exec apache2-foreground
