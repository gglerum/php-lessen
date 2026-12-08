# Een vaste versie in plaats van latest
FROM php:8.5-cli

COPY . /app
WORKDIR /app

# Niet als root draaien
USER www-data

# Zo weet Docker of de applicatie nog antwoordt
HEALTHCHECK CMD php -r "exit(@file_get_contents('http://localhost:8000') === false ? 1 : 0);"

CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
