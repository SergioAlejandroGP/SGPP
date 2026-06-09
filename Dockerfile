# Usamos una imagen oficial de PHP con Apache
FROM php:8.1-apache

# Instalamos las extensiones necesarias para bases de datos
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    && docker-php-ext-install mysqli pdo pdo_mysql zip

# Habilitamos mod_rewrite por si en el futuro usas URLs limpias
RUN a2enmod rewrite

# Establecemos el directorio de trabajo
WORKDIR /var/www/html

# Copiamos todo el código fuente al contenedor
COPY . /var/www/html/

# Damos permisos a Apache para que pueda guardar los PDFs e imágenes
RUN chown -R www-data:www-data /var/www/html/assets/uploads \
    && chmod -R 775 /var/www/html/assets/uploads