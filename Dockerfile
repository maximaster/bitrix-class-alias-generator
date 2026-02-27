FROM php:8.3-cli-alpine

WORKDIR /app

COPY src/ ./src/
COPY bin/ ./bin/

RUN chmod +x ./bin/console.php

ENTRYPOINT ["php", "./bin/console.php"]
