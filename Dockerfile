FROM php:8.3-cli-alpine

WORKDIR /app

COPY src/ ./src/
COPY bin/ ./bin/

ENTRYPOINT ["php", "/app/bin/console.php"]
