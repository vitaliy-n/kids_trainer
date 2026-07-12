# Kids Trainer

Додаток для батьків, що займаються розвитком дітей 0-5 років вдома: структуровані програми вправ з відео-інструкціями, відстеження прогресу та чек-листи етапів розвитку.

## Технічний стек

- **Бекенд:** PHP 8.3+ / Laravel 11 + PostgreSQL 16 + Redis
- **Фронтенд:** Vue 3 + Vuetify 3 + Vite + Pinia + Vue I18n
- **Інфраструктура:** Docker + Nginx + PHP-FPM

## Структура проєкту

```
kids_trainer/
├── backend/               # Laravel API
│   ├── app/
│   │   ├── Models/        # Eloquent моделі (18 моделей)
│   │   └── Http/Controllers/Api/
│   │       ├── AuthController, ProfileController, ChildController
│   │       ├── ProgramController, ExerciseController, ProgressController
│   │       ├── ChecklistController, ArticleController
│   │       ├── BadgeController, StickerController, ReminderController
│   │       └── Admin/ (Exercise, Program, Article, Checklist, Badge, User)
│   ├── database/migrations/   # 27 міграцій
│   ├── database/seeders/      # Сідер з початковими даними
│   ├── routes/api.php          # REST API маршрути
│   └── config/                 # CORS, Sanctum, Translatable, Permission
├── frontend/              # Vue 3 SPA
│   ├── src/
│   │   ├── views/         # 18 сторінок (включно з адмінкою)
│   │   ├── stores/        # Pinia stores (auth, child, exercise, progress)
│   │   ├── router/        # Vue Router з guard'ами
│   │   ├── api/           # Axios HTTP клієнт
│   │   ├── locales/       # UI переклади (uk, en, ru)
│   │   └── plugins/       # Vuetify конфігурація
│   └── vite.config.js     # Vite + PWA конфігурація
├── docker/                # Docker-конфігурація
│   ├── nginx/default.conf
│   ├── php/Dockerfile
│   └── frontend/Dockerfile
└── docker-compose.yml     # nginx + php + postgres + redis + frontend
```

## Локальний запуск (без Docker)

### Бекенд

```bash
cd backend
cp .env.example .env
php artisan key:generate

# Для SQLite (локальна розробка):
# Встановіть DB_CONNECTION=sqlite в .env
touch database/database.sqlite

# Для PostgreSQL:
# Встановіть DB_CONNECTION=pgsql та налаштуйте підключення

php artisan migrate
php artisan db:seed

# Запуск сервера
php artisan serve --port=8000
```

### Фронтенд

```bash
cd frontend
npm install
npm run dev
```

Фронтенд: http://localhost:5173
API: http://localhost:8000/api

## Запуск через Docker

```bash
docker-compose up -d
```

- Додаток: http://localhost:8080
- API: http://localhost:8080/api
- PostgreSQL: localhost:5432
- Redis: localhost:6379

## Тестові акаунти

| Роль  | Email                    | Пароль    |
|-------|--------------------------|-----------|
| Admin | admin@kidstrainer.com    | password  |
| User  | user@kidstrainer.com     | password  |

## API ендпоінти

### Автентифікація
- `POST /api/auth/register` — реєстрація
- `POST /api/auth/login` — логін
- `POST /api/auth/logout` — вихід
- `GET /api/auth/me` — поточний користувач

### Профіль та дитина
- `PUT /api/profile` — оновлення профілю
- `GET /api/child` — профіль дитини
- `POST /api/child` — створення профілю
- `PUT /api/child` — оновлення

### Програми та вправи
- `GET /api/programs` — список програм
- `GET /api/programs/{id}` — детальна програма
- `GET /api/exercises` — список вправ (фільтри: category, age_group, difficulty)
- `GET /api/exercises/{id}` — детальна вправа
- `POST /api/exercises/{id}/log` — запис виконання

### Прогрес
- `GET /api/progress` — статистика прогресу
- `GET /api/progress/calendar` — календар активності (heatmap)

### Чек-листи
- `GET /api/checklists` — чек-листи за віковою групою
- `POST /api/checklists/{itemId}/toggle` — відмітити навичку

### Статті
- `GET /api/articles` — список статей (фільтри: category, age_group, q)
- `GET /api/articles/{id}` — детальна стаття

### Геймифікація
- `GET /api/badges` — бейджі
- `GET /api/stickers` — стікери

### Нагадування
- `GET /api/reminders` — налаштування
- `PUT /api/reminders` — оновлення

### Адмін (роль: admin)
- `CRUD /api/admin/exercises`
- `CRUD /api/admin/programs`
- `CRUD /api/admin/articles`
- `CRUD /api/admin/checklists`
- `CRUD /api/admin/badges`
- `GET /api/admin/users`
- `POST /api/admin/users/{id}/toggle-admin`

## Категорії навичок

1. **Моторика** (motor) — дрібна та велика моторика
2. **Координація та баланс** (coordination)
3. **Нейрогімнастика** (neuro) — міжпівкульна взаємодія
4. **Сенсорний розвиток** (sensory)

## Вікові групи

- 0-6 місяців (0-6m)
- 6-12 місяців (6-12m)
- 1-2 роки (1-2y)
- 2-3 роки (2-3y)
- 3-4 роки (3-4y)
- 4-5 років (4-5y)

## Початковий контент

- 13 вправ з текстовими описами та кроками (по 2-3 на вікову групу)
- 6 програм (по одній на вікову групу)
- 20 пунктів чек-листів етапів розвитку
- 4 статті для батьків
- 8 бейджів та стікерів
