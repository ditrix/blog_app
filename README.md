## Блог-приложение на Laravel 12 + Inertia (Vue 3)

Это учебное веб‑приложение «Блог», реализованное на стеке **Laravel 12**, **Inertia.js v2**, **Vue 3** и **Tailwind CSS v4**.
Задача: сделать простую админку для управления постами и публичный фронтенд со списком и просмотром статей.

> Важно: задача была выполнена в режиме **vibecoding** в Cursor, агент **Auto (GPT‑5.1)**.

---

## Функциональность

- **Админка (`/dashboard`)** (под авторизацией Fortify):
  - Таблица записей блога (пагинация по 10 строк):
    - ID
    - миниатюра (изображение из `storage/app/public`)
    - название
    - флаг «опубликовано»
    - даты создания и обновления
    - операции: «Редактировать», «Удалить»
  - Кнопка **«Добавить запись»** → форма создания.
  - Формы **создания** и **редактирования** поста:
    - название статьи
    - вводный текст (excerpt)
    - изображение (upload на диск `public` → `storage/app/public/blog/*`)
    - основной текст (простое HTML‑поле)
    - флаг «опубликовано» (ставит/сбрасывает `published_at`).

- **Публичный фронтенд (`/blog`)**:
  - Список статей (пагинация по 5 штук):
    - миниатюра
    - заголовок
    - вводный текст
  - Страница статьи (`/blog/{slug}`):
    - заголовок
    - изображение
    - вводный текст
    - основной текст (рендерится как HTML)
    - навигация:
      - кнопка «Список» (возврат к `/blog`)
      - «назад» / «вперед» по опубликованным постам.

---

## Основные технические детали

- **Модель**: `App\Models\BlogPost`
  - поля: `title`, `slug`, `excerpt`, `body`, `image_path`, `is_published`, `published_at`, timestamps.
  - скоупы: `published()`, `ordered()`.
  - аксессор `image_url` (через `Storage::disk('public')`).

- **Миграция**: `create_blog_posts_table`
  - создает таблицу `blog_posts` с перечисленными выше полями.

- **Контроллеры**:
  - `App\Http\Controllers\Dashboard\BlogPostController`
    - `index` — отдаёт список постов в Inertia‑страницу `Dashboard` (админская таблица).
    - `create` / `store` — форма и сохранение нового поста (с загрузкой изображения).
    - `edit` / `update` — редактирование поста, замена изображения, логика `published_at`.
    - `destroy` — удаление поста и файла миниатюры.
  - `App\Http\Controllers\BlogPostController`
    - `index` — публичный список (только опубликованные посты, пагинация по 5).
    - `show` — просмотр статьи + вычисление предыдущей/следующей.

- **Маршруты (backend)**: `routes/web.php`
  - `/dashboard` + CRUD для `dashboard/posts/*` под `auth, verified`.
  - `/blog` и `/blog/{post:slug}` для публичной зоны.

- **Маршруты (frontend, Wayfinder)**:
  - Генерация через `@laravel/vite-plugin-wayfinder`.
  - Используются типобезопасные маршруты:
    - `@/routes` → `dashboard()`
    - `@/routes/dashboard/posts` → `create()`, `store()`, `edit()`, `update()`, `destroy()`
    - `@/routes/blog` → `index()`, `show()`.

- **Inertia + Vue‑страницы**:
  - Админка:
    - `resources/js/pages/Dashboard.vue` — таблица постов, кнопки CRUD.
    - `resources/js/pages/Dashboard/Blog/Create.vue` — создание.
    - `resources/js/pages/Dashboard/Blog/Edit.vue` — редактирование.
  - Публичный блог:
    - `resources/js/pages/Blog/Index.vue` — список.
    - `resources/js/pages/Blog/Show.vue` — страница статьи.

- **Тесты**:
  - `tests/Feature/BlogPostTest.php`:
    - проверка создания поста через админский `store`;
    - проверка, что публичный `index/show` отдают только опубликованные посты.

---

## Как запустить проект локально

### 1. Установка зависимостей

- PHP‑зависимости:

```bash
composer install
```

- JS‑зависимости:

```bash
npm install
```

### 2. Миграции и линк storage

```bash
php artisan migrate
php artisan storage:link
```

### 3. Сборка фронтенда

Для разработки:

```bash
npm run dev
```

Для production‑сборки:

```bash
npm run build
```

### 4. Запуск тестов

```bash
php artisan test --filter=BlogPostTest
```

---

## Доступ в админку

По условию задачи:

- роут: `/dashboard`
- логин: `amin@mail.com`
- пароль: `password`

(убедитесь, что пользователь с такими учётными данными существует в базе.)

---

## Режим разработки

Этот функционал блога был реализован в **Cursor** в режиме **vibecoding**.
Агент: **Auto (GPT‑5.1)**, с автоматическим запуском `artisan` и `npm` команд, чтением логов и правкой кода по результатам. 

