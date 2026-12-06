# Imagem oficial do FrankenPHP (PHP + servidor web Caddy), que é o que a Vercel usa nos exemplos
FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Extensão do PostgreSQL para o PDO
RUN install-php-extensions pdo_pgsql

COPY Caddyfile /etc/caddy/Caddyfile
COPY app ./app
COPY public ./public

ENV PORT=80
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
