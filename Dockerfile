FROM php:8.2-apache

# Extensiones PHP que el proyecto necesita
RUN apt-get update && apt-get install -y libcurl4-openssl-dev libonig-dev \
    && docker-php-ext-install curl mbstring \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Habilitar mod_rewrite y headers de Apache (para .htaccess / rutas amigables)
RUN a2enmod rewrite headers

# Permitir .htaccess
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Copiar el proyecto
COPY . /var/www/html/

# Permisos
RUN chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \; \
    && (chmod 666 /var/www/html/blocked_ips.txt /var/www/html/allowed_ips.txt 2>/dev/null || true)

EXPOSE 80

CMD ["apache2-foreground"]
