# Begin met een image waar PHP al in zit
FROM php:8.5-cli

# Alles hierna gebeurt in deze map in de image
WORKDIR /app

# Kopieer onze code de image in
COPY public public

# Niet als root draaien
USER www-data

# Wat er gebeurt als de container start
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
