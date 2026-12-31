FROM php:8.2-apache
# EasyImage 需要的扩展：gd（缩略图/水印）、exif、zip、intl、mbstring
RUN apt-get update && apt-get install -y --no-install-recommends \
        libpng-dev libjpeg-dev libfreetype6-dev libwebp-dev libzip-dev libicu-dev libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" gd exif zip intl mbstring \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*
# 上传上限：与后台滑杆上限对齐（单文件最高 100MB）
RUN { \
      echo 'upload_max_filesize = 105M'; \
      echo 'post_max_size = 110M'; \
      echo 'max_file_uploads = 30'; \
      echo 'memory_limit = 512M'; \
      echo 'display_errors = Off'; \
      echo 'log_errors = On'; \
    } > /usr/local/etc/php/conf.d/ceoimg.ini
WORKDIR /var/www/html
COPY . /var/www/html/
RUN mkdir -p /var/www/html/i /var/www/html/config /var/www/html/admin/logs \
    && chown -R www-data:www-data /var/www/html/i /var/www/html/config /var/www/html/admin/logs \
    && chmod -R u+rwX /var/www/html/i /var/www/html/config /var/www/html/admin/logs
# 默认配置模板（config/*.default.php，不被 .dockerignore 排除）另存一份，
# 首次启动时 entrypoint 用它生成正式配置；真实配置绝不进镜像。
# 模板缺失时构建直接失败，避免再次打出首次启动必挂的镜像。
RUN mkdir -p /usr/local/share/ceoimg-defaults/config \
    && cp -a /var/www/html/config/. /usr/local/share/ceoimg-defaults/config/ \
    && test -f /usr/local/share/ceoimg-defaults/config/config.default.php \
    && test -f /usr/local/share/ceoimg-defaults/config/api_key.default.php \
    && test -f /usr/local/share/ceoimg-defaults/config/config.guest.default.php
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh
ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
# 上传目录禁止执行 PHP、关闭目录列表、屏蔽敏感文件
RUN printf '<Directory /var/www/html/i>\n    AllowOverride None\n    php_admin_flag engine off\n    Options -Indexes -ExecCGI\n</Directory>\n<Directory /var/www/html>\n    Options -Indexes\n</Directory>\n<FilesMatch "\\.(bak|sql|log|ini)$">\n    Require all denied\n</FilesMatch>\n' > /etc/apache2/conf-available/ceoimg-hardening.conf \
    && a2enconf ceoimg-hardening
EXPOSE 80
