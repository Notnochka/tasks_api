# Инструкция по установке приложения

1. Клонировать репозиторий.

2. Установить зависимости:
    composer install

3. Создать файл `.env` на основе `.env.example` и настроить доступ к MySQL.

4. Сгенерировать ключ приложения:
    php artisan key:generate

5. Выполнить миграции:
    php artisan migrate

6. Запустить сервер:
    php artisan serve
