FROM php:8.5-cli

# De image heeft standaard geen driver voor MariaDB, die zetten we erbij
RUN docker-php-ext-install pdo_mysql

WORKDIR /app
COPY public public
USER www-data

CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
