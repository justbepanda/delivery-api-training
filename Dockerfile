FROM php:8.4-cli

ARG UID=1000
ARG GID=1000

# Создаём системного пользователя приложения
RUN groupadd -g ${GID} app \
    && useradd -m -u ${UID} -g ${GID} app

# Устанавливаем системные зависимости
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libpq-dev \
    supervisor \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Redis
RUN pecl install redis \
    && docker-php-ext-enable redis

# PHP расширения
RUN docker-php-ext-install pdo_pgsql mbstring exif pcntl bcmath gd sockets

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# RoadRunner (для Octane)
COPY --from=spiralscout/roadrunner:latest /usr/bin/rr /usr/bin/rr

# Рабочая директория
WORKDIR /var/www
COPY . .

# Создаём папку для логов Supervisor и Laravel
RUN mkdir -p /var/www/storage/logs \
    && chown -R app:app /var/www

# Цветной bash prompt для пользователя
RUN echo "export PS1='\[\e[36m\]\u@\h\[\e[0m\]:\[\e[32m\]\w\[\e[0m\]\$ '" >> /home/app/.bashrc

# Запуск процессов от пользователя app
USER app

# Expose Octane порт
EXPOSE 8000

# CMD запускает Supervisor
CMD ["supervisord", "-c", "/var/www/supervisord.conf"]
