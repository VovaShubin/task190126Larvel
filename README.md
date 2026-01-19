## Products API (Laravel 12)

Проект: API для поиска и фильтрации товаров.

### Краткая инструкция (Laravel 12)

**Требования:** PHP 8.2+, Composer, БД (MySQL/Postgres или включённый `pdo_sqlite`)

### Установка

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Настройте в `.env` переменные `DB_*` и `APP_URL`, затем миграции:

```bash
php artisan migrate
```

### Запуск локально

```bash
php artisan serve
```

### Сиды (демо-данные)

```bash
php artisan db:seed
```

**После сидов создаётся пользователь для разработки:**
- email: `admin@admin.com`
- password: `admin`

Полное пересоздание БД на время разработки:

```bash
php artisan migrate:fresh --seed
```

### API

- `GET /api/products` — список товаров (фильтры, сортировка, пагинация)

**Query-параметры:**
- `q` — поиск по подстроке в `name`
- `price_from`, `price_to`
- `category_id`
- `in_stock` (true/false)
- `rating_from`
- `sort` (одно из: `price_asc`, `price_desc`, `rating_desc`, `newest`)
- `page`, `per_page` (по умолчанию 15, максимум 100)

### Swagger (OpenAPI)

- Swagger UI: `/api/documentation`
- Генерация Swagger: `php artisan l5-swagger:generate`

### Тесты

```bash
php artisan test
```
