FROM php:8.2-apache

# Habilita módulos úteis do Apache e PHP
RUN a2enmod rewrite headers \
    && docker-php-ext-install opcache

# Configuração básica do Apache
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Copia a aplicação
WORKDIR /var/www/html
COPY public ./public

# Exposição da porta padrão
EXPOSE 80

# Saúde básica (útil em readiness/liveness)
HEALTHCHECK --interval=30s --timeout=3s --retries=3 CMD curl -fsS http://localhost/public/index.php || exit 1


