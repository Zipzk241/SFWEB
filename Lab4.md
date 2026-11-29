# Лабораторна робота №4 

Для всіх 5 сутностей (`room_types`, `rooms`, `clients`, `bookings`, `payments`) у Symfony і Laravel додано:

1. фільтрацію по кожному полю таблиці;
2. пагінацію з можливістю змінити кількість елементів на сторінці (`itemsPerPage`).

## Як працює

Над таблицею є форма (метод GET) з полем на кожну колонку, списком `itemsPerPage` (5, 10, 20, 50) і кнопками «Фільтрувати» та «Скинути».
Параметри передаються в адресі, наприклад `/bookings?status=con&itemsPerPage=5&page=2`.

- Текстові, числові поля й дати шукаються через `LIKE '%значення%'`.
- Поле `id` і зв'язки (клієнт, номер, тип, бронювання) шукаються за точним id.
- `itemsPerPage` обмежений діапазоном 1–100, за замовчуванням 10.

## Symfony

- `src/Controller/CrudController.php` — базовий клас з методом `listing()`: бере поля з метаданих Doctrine, будує `QueryBuilder` з умовами `LIKE` / `IDENTITY(...) =` і ділить результат на сторінки через `Doctrine\ORM\Tools\Pagination\Paginator`.
- Усі 5 контролерів наслідують `CrudController`, їхній `index()` викликає `$this->listing(...)`.
- `templates/crud/index.html.twig` — форма фільтрів і посилання на сторінки.

## Laravel

- `app/Http/Controllers/Controller.php` — метод `listing()`: поля беруться з `$fillable` моделі, умови додаються через `where()`, результат `paginate($perPage)->withQueryString()`.
- Усі 5 контролерів у `index()` викликають `$this->listing(...)`.
- `resources/views/crud/index.blade.php` — форма фільтрів і `{{ $items->links() }}`.
- У `AppServiceProvider` вказано `Paginator::defaultView('pagination::default')`.

## Приклади

| Фреймворк | Адреса |
|-----------|--------|
| Symfony | `/payments?method=card&paidAt=2026-11&itemsPerPage=20` |
| Laravel | `/rooms?room_type_id=3&status=avail&itemsPerPage=5&page=2` |

У Symfony параметри мають назви полів сутності (`checkIn`, `roomType`), у Laravel — назви колонок (`check_in`, `room_type_id`).

## Запуск

```bash
cd Symfony && symfony serve      # http://127.0.0.1:8000/bookings
cd Laravel && php artisan serve  # http://127.0.0.1:8000/bookings
```
