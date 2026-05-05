#!/bin/bash

cd /var/www

# Garante .env
if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

# Instala pacotes composer
if [ ! -d vendor ]; then
    composer install
fi

# Gera JWT_SECRET se não existir
if ! grep -q "JWT_SECRET=" .env; then
    php artisan jwt:secret
fi

echo "Waiting MySQL..."

while ! (echo > /dev/tcp/db/3306) >/dev/null 2>&1; do
  sleep 2
done

echo "MySQL is up!"

echo "Running migrations..."

php artisan migrate --force
php artisan db:seed --force

echo "Starting API..."

php -S 0.0.0.0:9000 -t public
