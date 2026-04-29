# Telegram Bot Automation Platform

Платформа для создания, управления и автоматизации Telegram-ботов. Приложение помогает собирать цепочки сообщений, запускать рассылки, автоматически принимать подписчиков, отслеживать действия пользователей и подключать платежные сценарии.

Этот публичный репозиторий предназначен для покупателей и партнеров. В нем есть frontend-слой, Docker Compose для запуска, безопасные шаблоны переменных окружения и инструкция по установке. Полный backend-исходный код хранится в приватном репозитории.

## Что умеет приложение

1. Создание и управление Telegram-ботами: сборка цепочек, сценариев и механик.
2. Создание и управление рассылками, включая отложенные и цикличные рассылки.
3. Автоприем подписчиков в Telegram.
4. Автоматизация цепочек ботов по действиям `reg`, `fd`, `rd` со статусом в реальном времени.
5. Интеграция касс и платежных провайдеров.
6. Статистика по ботам, пользователям, событиям и рассылкам.

## Для чего подходит

- Воронки и автоворонки в Telegram.
- Прогрев и сопровождение пользователей через цепочки сообщений.
- Массовые, отложенные и регулярные рассылки.
- Автоматизация реакций на внешние события и статусы.
- Проекты, где нужны Telegram-боты, платежи, аналитика и управляемые сценарии.

## Что лежит в репозитории

- `frontend/` - публичная frontend-часть приложения: React/Inertia pages, Blade templates, CSS и Vite-настройки.
- `docker-compose.yaml` - production Docker Compose stack для запуска приложения из готовых Docker-образов.
- `.env.example` - шаблон настроек приложения и интеграций.
- `.env.database.example` - шаблон настроек базы данных.
- `prod/rabbitmq.conf` - конфигурация RabbitMQ.
- `LICENSE.md` - условия использования публичного пакета.

## Чего здесь нет

- Полного backend-исходного кода.
- Реальных `.env` файлов.
- Реальных токенов, паролей, ключей и доменов.
- Дампов базы данных.
- `vendor`, `node_modules`, логов и runtime-файлов.

## Требования для запуска

- Linux-сервер с Docker и Docker Compose plugin.
- Домен, направленный на сервер.
- Доступ к Docker-образам из `.env`.
- GitHub Container Registry token, если образы закрытые.

## Первый запуск

1. Создать локальные env-файлы:

```bash
cp .env.example .env
cp .env.database.example .env.database
```

2. Заполнить `.env`:

- Заменить `YOUR_GITHUB_USERNAME` в `APP_IMAGE` и `NGINX_IMAGE`.
- Указать домен в `APP_URL`, `ASSET_URL` и `NGINX_SERVER_NAME`.
- Проверить `NGINX_SSL_CERTIFICATE` и `NGINX_SSL_CERTIFICATE_KEY`.
- Заменить все `change_me_*` значения.
- Заполнить токены только тех интеграций, которые используются.

3. Заполнить `.env.database`:

- Использовать те же `MYSQL_DATABASE`, `MYSQL_USER` и `MYSQL_PASSWORD`, что и в `.env`.
- Задать уникальный `MYSQL_ROOT_PASSWORD`.

4. Если Docker-образы приватные, войти в GHCR:

```bash
docker login ghcr.io
```

5. Сгенерировать Laravel app key и записать его в `APP_KEY` внутри `.env`:

```bash
docker compose run --rm php-fpm php artisan key:generate --show
```

6. Запустить приложение:

```bash
docker compose pull
docker compose up -d
```

7. Запустить миграции:

```bash
docker compose exec php-fpm php artisan migrate --force
```

## Обновление

```bash
docker compose pull
docker compose up -d
docker compose exec php-fpm php artisan migrate --force
```

## Полезные команды

```bash
docker compose ps
docker compose logs -f php-fpm
docker compose logs -f nginx
docker compose restart php-fpm queue consumer_bot consumer_main1 consumer_webhook
```

## Порты

- `80` и `443` - HTTP/HTTPS.
- `15672` - RabbitMQ Management UI.
- `5672` - RabbitMQ AMQP.
- `3406` - MariaDB на host-машине.

Закройте непубличные порты firewall-ом, если удаленный доступ к MariaDB или RabbitMQ не нужен.

## Заметка владельцу

Сначала нужно собрать приватный репозиторий, чтобы Docker-образы появились в GHCR. Если покупатели должны запускать приложение без GitHub-доступа, сделайте GHCR packages публичными или выдайте им read-only token.
