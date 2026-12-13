#!/bin/sh
set -e
mkdir -p /var/www/html/i /var/www/html/config /var/www/html/admin/logs
# 属主已是 www-data 则跳过递归 chown（图片多时避免启动卡死）
for d in /var/www/html/i /var/www/html/config /var/www/html/admin/logs; do
  if [ "$(stat -c %U "$d")" != "www-data" ]; then
    chown -R www-data:www-data "$d"
  fi
done
exec "$@"
