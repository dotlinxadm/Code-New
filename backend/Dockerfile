FROM php:8.3-fpm

RUN apt-get update \
    && apt-get install -y --no-install-recommends libcurl4-openssl-dev \
    && docker-php-ext-install mysqli curl \
    && docker-php-ext-enable opcache \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# nginx (running on the host) talks to php-fpm over TCP so it can reach this container
RUN sed -i 's/^listen = .*/listen = 0.0.0.0:9000/' /usr/local/etc/php-fpm.d/www.conf

# persist sessions on a mounted host path so a redeploy doesn't log everyone out
RUN echo "session.save_path = /var/lib/php/sessions" > /usr/local/etc/php/conf.d/session-path.ini

# pin the mysql socket path explicitly - the compiled-in default doesn't reliably
# match where the host's socket ends up bind-mounted
RUN { echo "mysqli.default_socket = /var/run/mysqld/mysqld.sock"; echo "pdo_mysql.default_socket = /var/run/mysqld/mysqld.sock"; } > /usr/local/etc/php/conf.d/mysql-socket.ini

# log PHP errors so they're visible via `docker logs` instead of silently returning a blank 500
RUN { echo "log_errors = On"; echo "error_log = /dev/stderr"; } > /usr/local/etc/php/conf.d/error-log.ini

WORKDIR /var/www/movingbazar
COPY . /var/www/movingbazar

RUN mkdir -p /var/lib/php/sessions \
    && chown -R www-data:www-data /var/www/movingbazar /var/lib/php/sessions

EXPOSE 9000
CMD ["php-fpm"]
