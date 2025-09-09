FROM php:7.2-fpm

ARG PROJECT_DIR_ARG='/srv/zizoo'
ENV PROJECT_DIR=$PROJECT_DIR_ARG
ENV REDIS_VERSION 4.0.2

# Get repository and install wget, vim, git, unzip
RUN apt-get update && apt-get install --no-install-recommends -y \
        wget \
        vim \
        git \
        unzip \
        procps \
        telnet \
        && apt-get autoremove && apt-get autoclean \
        && rm -rf /var/lib/apt/lists/*

# Install Extensions
RUN docker-php-ext-install -j$(nproc) bcmath \
    && docker-php-ext-install -j$(nproc) sockets \
    && docker-php-ext-install -j$(nproc) mysqli \
    && docker-php-ext-install pdo_mysql

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && composer --version

# Add XDEBUG
RUN yes | pecl install xdebug \
    && echo "xdebug.remote_enable=1\n" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
            "xdebug.remote_handler=dbgp\n" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
            "xdebug.profiler_enable=0\n" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && docker-php-ext-enable xdebug

# Create XDebug comand to enable and disable
COPY php-no-xdebug /usr/local/bin/
COPY php-xdebug /usr/local/bin/

# Make Root Folder
RUN mkdir -p $PROJECT_DIR
COPY ./ $PROJECT_DIR
RUN chown -R www-data:www-data $PROJECT_DIR_ARG
RUN chown -R www-data:www-data /var/www/

COPY php-cli.ini /usr/local/etc/php/php-cli.ini
COPY php-fpm.ini /etc/php/7.2/fpm/php.ini
COPY pool.d /etc/php/7.2/fpm/pool.d

# Add entrypoint
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

WORKDIR $PROJECT_DIR

ENTRYPOINT ["/entrypoint.sh"]

CMD ["php-fpm"]
