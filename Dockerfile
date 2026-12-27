# ---------- Tahap 1: build aset Vite ----------
FROM node:22-alpine AS assets
WORKDIR /app
COPY package*.json ./
RUN npm ci || npm install
COPY . .
RUN npm run build

# ---------- Tahap 2: PHP + nginx + Python (satu wadah untuk Laravel dan FastAPI) ----------
FROM php:8.3-fpm

ENV DEBIAN_FRONTEND=noninteractive \
    UV_PYTHON_INSTALL_DIR=/opt/python \
    UV_LINK_MODE=copy

RUN apt-get update \
    && apt-get install -y --no-install-recommends nginx gettext-base git unzip curl ca-certificates \
    && rm -rf /var/lib/apt/lists/* /etc/nginx/sites-enabled/default

ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN chmod +x /usr/local/bin/install-php-extensions \
    && install-php-extensions pdo_mysql bcmath zip gd intl opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY --from=ghcr.io/astral-sh/uv:latest /uv /usr/local/bin/uv

# ---- FastAPI (repo LLM-AI-Agent) -> /agent ----
# Jika repo private, isi AGENT_REPO_URL di Render dengan URL berisi token.
ARG AGENT_REPO_URL=https://github.com/RizwaR7/LLM-AI-Agent.git
RUN git clone --depth 1 "$AGENT_REPO_URL" /agent && rm -rf /agent/.git
RUN uv venv --python 3.14 /opt/venv \
    && uv pip install --python /opt/venv/bin/python -r /agent/requirements.txt reportlab

# ---- Laravel (repo llm-web) -> /var/www/html ----
WORKDIR /var/www/html
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
COPY --from=assets /app/public/build ./public/build
RUN composer dump-autoload --optimize --no-dev \
    && (php artisan package:discover --ansi || true)

# Konfigurasi PHP, FPM (env Render harus terbaca), dan nginx
RUN printf "upload_max_filesize=12M\npost_max_size=14M\nmemory_limit=256M\nmax_execution_time=300\n" > /usr/local/etc/php/conf.d/zz-app.ini \
    && printf "[www]\nclear_env = no\n" > /usr/local/etc/php-fpm.d/zz-env.conf
COPY docker/nginx.conf.template /etc/nginx/app.conf.template
COPY docker/start.sh /start.sh
RUN chmod +x /start.sh

EXPOSE 10000
CMD ["/start.sh"]