# Contributor environment: everything needed to apply a patch, check it and open a pull request.
FROM php:8.4-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        ca-certificates curl gh git make nodejs npm unzip \
        libcurl4-openssl-dev libfreetype6-dev libicu-dev libjpeg62-turbo-dev \
        libonig-dev libpng-dev libsqlite3-dev libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" curl exif gd intl mbstring pdo_sqlite zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

RUN echo 'memory_limit = 1G' > /usr/local/etc/php/conf.d/contributor.ini

COPY menu.sh /usr/local/bin/myclub-menu
COPY PROMPT.md /usr/local/share/myclub/PROMPT.md
RUN chmod +x /usr/local/bin/myclub-menu

WORKDIR /work
EXPOSE 80
CMD ["myclub-menu"]
