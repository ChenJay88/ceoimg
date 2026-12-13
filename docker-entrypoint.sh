#!/bin/sh
# 挂载卷（i/config/admin/logs）在宿主机上多为 root 属主，
# 容器内 www-data 无法写入会导致上传/保存配置失败，启动时修正属主。
set -e
mkdir -p /var/www/html/i /var/www/html/config /var/www/html/admin/logs
chown -R www-data:www-data /var/www/html/i /var/www/html/config /var/www/html/admin/logs
exec "$@"
