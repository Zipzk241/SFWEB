# Лабораторна робота №5

У Symfony і Laravel додано:

1. автентифікацію з використанням JWT;
2. три ролі: `client`, `manager`, `admin`;
3. контроль доступу до всіх CRUD-операцій згідно з ролями.

## Як це працює

- Сторінки `/login` і `/register`. Реєстрація створює користувача з роллю `client`.
- Після входу сервер видає JWT (HS256, термін дії 1 година, у токені `email`, `role`, `exp`) і кладе його в cookie `token`.
- На кожному запиті токен перевіряється. Немає токена або він невірний: перенаправлення на `/login`. Роль не підходить: помилка 403.
- Вихід: `/logout` видаляє cookie.
- Для JWT використано бібліотеку `firebase/php-jwt`, підпис — секрет застосунку (`APP_SECRET` у Symfony, `APP_KEY` у Laravel).

## Права ролей

| Дія | client | manager | admin |
|-----|:------:|:-------:|:-----:|
| Список і перегляд запису | + | + | + |
| Створення, редагування | – | + | + |
| Видалення | – | – | + |

Кнопки «Додати», «Редагувати», «Видалити» у шаблонах показуються лише тим ролям, яким дозволена дія.

## Symfony

- `src/Entity/User.php` — користувач (`email`, `password`, `role`), таблиця `users` (міграція `Version20261129193735`).
- `src/Security/JwtAuthenticator.php` — читає токен із cookie й знаходить користувача.
- `src/Controller/SecurityController.php` — `login`, `register`, `logout`.
- `config/packages/security.yaml` — firewall з JwtAuthenticator, `role_hierarchy` (`ROLE_ADMIN` > `ROLE_MANAGER` > `ROLE_CLIENT`) і `access_control` за адресою та методом:
  - `POST /x/{id}` (видалення) — `ROLE_ADMIN`;
  - `/x/new`, `/x/{id}/edit` — `ROLE_MANAGER`;
  - решта — `ROLE_CLIENT`.
- Шаблони `templates/security/*`, перевірка в шаблонах через `is_granted()`.

## Laravel

- Міграція `add_role_to_users_table` додає колонку `role` до `users`.
- `app/Http/Middleware/JwtAuth.php` — middleware `jwt`: перевіряє токен, приймає список дозволених ролей (`jwt:manager,admin`).
- `app/Http/Controllers/AuthController.php` — `login`, `register`, `logout`.
- `routes/web.php` — для кожної таблиці дії розділені за ролями:
  - `create`, `store`, `edit`, `update` — `jwt:manager,admin`;
  - `index`, `show` — `jwt`;
  - `destroy` — `jwt:admin`.
- Шаблони `resources/views/auth/*`, перевірка ролі в шаблонах через `request()->attributes`.

## Тестові користувачі

Пароль у всіх `1111`.

| Email | Роль |
|-------|------|
| `admin@example.com` | admin |
| `manager@example.com` | manager |
| `client@example.com` | client |

## Запуск

```bash
cd Symfony
composer require symfony/security-bundle firebase/php-jwt
php bin/console doctrine:migrations:migrate
symfony serve      # http://127.0.0.1:8000/login

cd Laravel
composer require firebase/php-jwt
php artisan migrate
php artisan db:seed
php artisan serve  # http://127.0.0.1:8000/login
```
