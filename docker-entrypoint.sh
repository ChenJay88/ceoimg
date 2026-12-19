#!/bin/sh
set -e
mkdir -p /var/www/html/i /var/www/html/config /var/www/html/admin/logs
# config 卷为空（首次部署挂载空目录）时，用镜像内的默认模板初始化
if [ ! -f /var/www/html/config/config.php ] && [ -d /usr/local/share/ceoimg-defaults/config ]; then
  cp -a /usr/local/share/ceoimg-defaults/config/. /var/www/html/config/
fi
# 属主已是 www-data 则跳过递归 chown（图片多时避免启动卡死）
for d in /var/www/html/i /var/www/html/config /var/www/html/admin/logs; do
  if [ "$(stat -c %U "$d")" != "www-data" ]; then
    chown -R www-data:www-data "$d"
  fi
done
exec "$@"
