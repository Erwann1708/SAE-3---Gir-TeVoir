# On part de la version PHP choisie
FROM php:8.5-apache

# 1. Installation des dépendances système (git et unzip sont requis par Composer)
RUN apt-get update && apt-get install -y \
    libpq-dev \
    git \
    unzip \
    zip \
    && rm -rf /var/lib/apt/lists/*

# 2. Installation des extensions PHP pour PostgreSQL
RUN docker-php-ext-install pdo pdo_pgsql pgsql

# 3. Activation du module Apache Rewrite
RUN a2enmod rewrite

# Autoriser Git à faire confiance au dossier monté
RUN git config --global --add safe.directory /var/www/html

# 4. === AJOUT ICI : INSTALLATION DE COMPOSER ===
# On copie l'exécutable Composer depuis l'image officielle Docker de Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Config PHP (Optionnel)
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

WORKDIR /var/www/html