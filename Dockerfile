FROM php:8.2-apache

WORKDIR /var/www/html

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite headers \
    && printf '<Directory /var/www/html>\n    AllowOverride All\n    Require all granted\n</Directory>\n' \
        > /etc/apache2/conf-available/clinic.conf \
    && a2enconf clinic \
    && printf 'upload_max_filesize=6M\npost_max_size=8M\n' \
        > /usr/local/etc/php/conf.d/uploads.ini

COPY . /var/www/html

RUN cp server/config/db.sample.php server/config/db.php \
    && chown www-data:www-data frontend/images/profiles frontend/images/team

EXPOSE 80
