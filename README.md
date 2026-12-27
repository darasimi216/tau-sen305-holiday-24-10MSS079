# Campus Folio (TAU-SEN 305 Holiday Practical)

A full-stack multi-user blog platform built with Laravel 13, Blade, Tailwind CSS v4, and a versioned JWT REST API (`/api/v1`).

## Student details

- **Full Name:** Ojo Oluwadarasimi Solomon
- **Matric Number:** 24/10MSS079
- **Department:** Software Engineering (300 Level)
- **Course:** TAU-SEN 305: Advanced Web Application Development
- **Stack:** PHP 8.4, Laravel 13, SQLite (MySQL-ready), `php-open-source-saver/jwt-auth` v2.10, Tailwind CSS v4, Vite 8

## What is included

- **Four relational tables with seeders:** `users`, `categories`, `posts` (with `status` `draft`/`published`, `published_at`, and optional `featured_image`), and `comments` with foreign keys and cascade deletes.
- **Editorial Blade UI:** Warm magazine layout styled with locally bundled `Fraunces`, `Plus Jakarta Sans`, and `JetBrains Mono` fonts. Includes a full-width cover story, asymmetric 2-column journal feed, slide-over search and topic drawer (open with `/`), reading progress bar, reader text-size controls (`A-`/`A`/`A+`), copy-link feedback toast, inline two-step delete confirmations, and a writing desk with live word-count and cover-image preview.
- **RESTful API (`/api/v1`):** Paginated public category and post endpoints with `?category=` and `?search=` filtering, plus JWT-protected CRUD for posts and comments formatted with Laravel API Resources (`JsonResource`).
- **Security and ownership rules:** Shared `PostPolicy` and `CommentPolicy` enforce `403 Forbidden` whenever a user tries to update or delete another user's post or comment, and hide private drafts from everyone except their author.
- **Bonus deliverables:** Featured cover image uploads stored on Laravel's `public` disk, plus 17 PHPUnit Feature Tests covering JWT auth, validation (`422`), unauthorized (`401`), ownership (`403`), and Web CRUD.

## Quick setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan storage:link
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser. To switch to MySQL instead of SQLite, update the `DB_*` lines in `.env` and run `php artisan migrate --seed`.

### Seeded demo accounts

| Name | Email | Password |
| :--- | :--- | :--- |
| Ojo Oluwadarasimi Solomon | `dara.ojo@tau.edu.ng` | `password123` |
| Tomiwa Adeyemi | `tomiwa.adeyemi@tau.edu.ng` | `password123` |
| Kemi Balogun | `kemi.balogun@tau.edu.ng` | `password123` |

## API endpoints (`/api/v1`)

| Method | Endpoint | Auth | Notes |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/v1/auth/register` | Public | Creates account and returns JWT (`201`) |
| `POST` | `/api/v1/auth/login` | Public | Returns Bearer JWT token (`200`) or `401` |
| `GET` | `/api/v1/auth/me` | JWT | Returns authenticated user profile |
| `POST` | `/api/v1/auth/refresh` | JWT | Issues a fresh token |
| `POST` | `/api/v1/auth/logout` | JWT | Invalidates current token |
| `GET` | `/api/v1/categories` | Public | Lists categories with published post counts |
| `GET` | `/api/v1/posts` | Public | Paginated feed; supports `?category=<slug>&search=<term>` |
| `GET` | `/api/v1/posts/{id}` | Public/JWT | Returns post and comments (drafts visible to owner only) |
| `POST` | `/api/v1/posts` | JWT | Creates a post with optional `featured_image` (`201`) |
| `PUT/PATCH` | `/api/v1/posts/{id}` | JWT | Updates own post (`403` for other users) |
| `DELETE` | `/api/v1/posts/{id}` | JWT | Deletes own post and cover image (`403` for other users) |
| `POST` | `/api/v1/posts/{id}/comments` | JWT | Adds comment to a post (`201`) |
| `DELETE` | `/api/v1/comments/{id}` | JWT | Deletes own comment (`403` for other users) |

Import [docs/api_collection.json](docs/api_collection.json) into Postman or Thunder Client. The `Login` and `Register` requests automatically store `access_token` in the `{{token}}` collection variable.

## Running automated tests

```bash
php artisan test
```

## Screenshots

### Desktop home view
![Campus Folio Desktop Home](screenshots/web_home_desktop.png)

### Mobile home view
![Campus Folio Mobile Home](screenshots/web_home_mobile.png)

### Article detail and discussion
![Campus Folio Post Detail](screenshots/web_post_detail.png)

### Live JWT REST API verification
![Campus Folio JWT API Proof](screenshots/api_jwt_proof.png)
