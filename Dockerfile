# On part de la version exacte de VM1
FROM php:8.5-apache

# 1. Mise à jour et installation des dépendances système pour Postgres
RUN apt-get update && apt-get install -y \
    libpq-dev \
    git \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# 2. Installation des extensions PHP pour PostgreSQL (Vital !)
RUN docker-php-ext-install pdo pdo_pgsql pgsql

# 3. Activation du module Apache Rewrite (Nécessaire pour la plupart des frameworks modernes)
RUN a2enmod rewrite

# 4. (Optionnel) Copie d'une config PHP recommandée pour la prod
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Le dossier de travail
WORKDIR /var/www/html
