FROM php:8.1-apache

# Instalar extensões MySQL necessárias
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Ativar mod_rewrite do Apache
RUN a2enmod rewrite

# Copiar configuração customizada do PHP
COPY php.ini /usr/local/etc/php/conf.d/custom.ini

# Configurar o diretório raiz do Apache
ENV APACHE_DOCUMENT_ROOT=/var/www/html

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Expor porta 80
EXPOSE 80

# Iniciar Apache
CMD ["apache2-foreground"]
