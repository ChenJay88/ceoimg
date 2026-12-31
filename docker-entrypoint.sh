#!/bin/sh
set -e
mkdir -p /var/www/html/i /var/www/html/config /var/www/html/admin/logs
# 首次启动（config 卷为空或缺文件）时，用镜像内的默认模板生成正式配置。
# 模板以 *.default.php 随镜像分发；真实 config.php/api_key.php/config.guest.php
# 被 .dockerignore 排除，绝不打进镜像。已有正式配置不覆盖。
for pair in "config.default.php:config.php" "api_key.default.php:api_key.php" "config.guest.default.php:config.guest.php"; do
  src="/usr/local/share/ceoimg-defaults/config/${pair%%:*}"
  dst="/var/www/html/config/${pair##*:}"
  if [ ! -f "$dst" ] && [ -f "$src" ]; then
    cp "$src" "$dst"
  fi
done
# 其余默认文件（如 config/.htaccess、config.manager.php）缺失时补齐，不覆盖已有
if [ -d /usr/local/share/ceoimg-defaults/config ]; then
  for f in /usr/local/share/ceoimg-defaults/config/* /usr/local/share/ceoimg-defaults/config/.[!.]*; do
    [ -f "$f" ] || continue
    base=$(basename "$f")
    case "$base" in *.default.php) continue ;; esac
    [ -f "/var/www/html/config/$base" ] || cp "$f" "/var/www/html/config/$base"
  done
fi
# 属主已是 www-data 则跳过递归 chown（图片多时避免启动卡死）
for d in /var/www/html/i /var/www/html/config /var/www/html/admin/logs; do
  if [ "$(stat -c %U "$d")" != "www-data" ]; then
    chown -R www-data:www-data "$d"
  fi
done
exec "$@"
