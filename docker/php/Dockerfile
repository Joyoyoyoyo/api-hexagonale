FROM php:8.2-apache

# Installation des dépendances système
RUN apt-get update && apt-get install -y \
    zip \
    unzip \
    git

# Installation des extensions PHP
RUN docker-php-ext-install pdo pdo_mysql

# INSTALLATION DE COMPOSER
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# --- CORRECTION ICI : On pointe sur /public et non /src ---
ENV APACHE_DOCUMENT_ROOT /var/www/html/public

# 1. On modifie le DocumentRoot dans la conf des sites
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

# 2. On modifie la config globale d'Apache
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf

# 3. On autorise proprement le .htaccess (On pointe aussi sur /public)
RUN echo "<Directory ${APACHE_DOCUMENT_ROOT}>\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>" >> /etc/apache2/apache2.conf

RUN a2enmod rewrite
WORKDIR /var/www/html