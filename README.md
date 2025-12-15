Инструкция по запуску проекта 


Простой трекер обращений клиентов.
Стек: PHP 8, PDO, MySQL, PSR-4, HTML + jQuery.


Структура проекта

    public/       — фронтенд и точка входа
    src/          — классы проекта (DB, модели, контроллеры)
    migrations/   — схема БД + тестовые данные
    storage/      — логи и временные файлы
    composer.json — автозагрузка


Запуск проекта в Windows

Три варианта запуска: 
1. Через OSPanel 
2. Через встроенный PHP сервер (PowerShell)
3. На удалённом сервере хостинге


Запуск с помощью OSPanel / OpenServer
Создание базы данных

1.  Открыть phpMyAdmin\
2.  Создать базу данных:

    amasty_test

Импортировать:
 migrations/schema.sql

Настройка config.php

Открыть:

    public\config.php

Пример:

``` php
return [
    'db' => [
        'dsn' => 'mysql:host=MySQL-8.4;dbname=amasty_test;charset=utf8mb4',
        'user' => 'root',
        'pass' => '',
    ]
];
```
Внести корректировки в файл 
Размещение проекта

    C:\OSPanel\domains\example.local\

Открытие проекта в браузере

    http://example.local/client.html
    http://example.local/admin.html


Запуск через встроенный PHP сервер (PowerShell)

Создание базы

Через phpMyAdmin или HeidiSQL.

Настройка config.php

(аналогично предыдущему способу)

Запуск встроенного PHP сервера

Открыть PowerShell в корне проекта:

powershell
cd "C:\Users\Имя\example.local"
php -S localhost:8000 -t public


Открыть в браузере

    http://localhost:8000/client.html
    http://localhost:8000/admin.html


Запуск на удалённом сервере

Apache

    DocumentRoot "/var/www/project/public"
    <Directory "/var/www/project/public">
        AllowOverride All
        Require all granted
    </Directory>

Nginx

    server {
        server_name example.com;
        root /var/www/project/public;

        index index.php index.html;

        location / {
            try_files $uri $uri/ /index.php?$query_string;
        }

        location ~ \.php$ {
            include fastcgi_params;
            fastcgi_pass unix:/run/php/php8.2-fpm.sock;
            fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        }
    }



Тестовые пользователи

Клиент

    Email: client@example.com
    Password: password123

Администратор

    Email: admin@example.com
    Password: password123


