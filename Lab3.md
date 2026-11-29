# Лабораторна робота №3 — MySQL, Doctrine/Eloquent, CRUD зі зв'язками

**Варіант 3:** система бронювання готелів (номери, бронювання, клієнти, оплати).

## 1–2. MySQL

Сервер MySQL, користувач `root`, пароль `1111`, хост `127.0.0.1:3306`.
Бази: `hotel_symfony` і `hotel_laravel`.

## 3. Підключення до БД

**Symfony (Doctrine)** — `Symfony/.env`:

```dotenv
DATABASE_URL="mysql://root:1111@127.0.0.1:3306/hotel_symfony?serverVersion=8.4.3&charset=utf8mb4"
```

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

**Laravel** — `Laravel/.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_laravel
DB_USERNAME=root
DB_PASSWORD=1111
```

```bash
php artisan migrate
```

## 4. Таблиці (5 у кожному фреймворку)

| Таблиця | Поля | Зв'язок |
|---------|------|---------|
| `room_types` | id, name, description, price_per_night, capacity | 1 → багато `rooms` |
| `rooms` | id, number, floor, status, room_type_id | належить `room_types`; 1 → багато `bookings` |
| `clients` | id, first_name, last_name, email, phone | 1 → багато `bookings` |
| `bookings` | id, client_id, room_id, check_in, check_out, guests, status | належить `clients` і `rooms`; 1 → багато `payments` |
| `payments` | id, booking_id, amount, method, status, paid_at | належить `bookings` |

## 5. CRUD для кожної таблиці

Кожна таблиця має свій контролер з діями створення, перегляду, редагування й видалення.
Зв'язок у формі вибирається зі списку (наприклад, клієнт і номер у бронюванні).

**Symfony:** `Entity/*` (зв'язки `#[ORM\ManyToOne]` / `#[ORM\OneToMany]`), `Form/*`, `Controller/*`, шаблони `templates/crud/`.
URL: `/room-types`, `/rooms`, `/clients`, `/bookings`, `/payments`.

**Laravel:** `Models/*` (зв'язки `belongsTo()` / `hasMany()`), `Controllers/*`, міграції, шаблони `resources/views/crud/`.
Маршрути: `Route::resource()` для кожної таблиці в `routes/web.php`.

Порядок заповнення: типи номерів → номери → клієнти → бронювання → оплати.

## Запуск

```bash
cd Symfony && symfony serve      # http://127.0.0.1:8000/room-types
cd Laravel && php artisan serve  # http://127.0.0.1:8000/room-types
```
