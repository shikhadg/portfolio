# Shikha Singh — Developer Portfolio

![tests](https://github.com/shikhadg/portfolio/actions/workflows/tests.yml/badge.svg)

A **Laravel 12** portfolio application built to showcase backend engineering skills —
clean MVC architecture, Eloquent models, a database-backed contact form, a protected
admin dashboard, a public REST API, a **PHPUnit** test suite and **GitHub Actions CI**.

🔗 **Live (static build):** https://shikhadg.github.io/portfolio
📗 **API docs:** https://shikhadg.github.io/portfolio/api.html
👩‍💻 **Author:** Shikha Singh · Backend Software Engineer (PHP · Laravel · LAMP)

---

## ✨ What's inside

| Area | Highlights |
|------|-----------|
| **Public site** | Server-rendered portfolio (Blade) — projects loaded from the database |
| **Contact form** | Validated submissions persisted to MySQL/SQLite via Eloquent |
| **Admin dashboard** | Session-guarded `/admin` — read / mark / delete contact messages |
| **REST API** | `GET /api/projects`, `GET /api/projects/{slug}`, `GET /api/health` (JSON) |
| **Tests + CI** | 12 PHPUnit feature tests, run on every push via GitHub Actions |
| **Docker** | `Dockerfile` + `docker-compose.yml` — `docker compose up --build` |
| **Architecture** | Controllers · Models · Migrations · Seeders · custom Middleware · config |

## 🧱 Tech stack

`PHP 8.2` · `Laravel 12` · `Blade` · `Eloquent ORM` · `MySQL / SQLite` · `HTML5` · `CSS3` · `Vanilla JS`

---

## 📂 Project structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── PortfolioController.php      # renders the public site
│   │   ├── ContactController.php        # validates + stores messages
│   │   ├── Admin/AuthController.php     # admin login / logout
│   │   ├── Admin/MessageController.php  # message dashboard CRUD
│   │   └── Api/ProjectController.php    # JSON REST API
│   └── Middleware/EnsureAdmin.php       # session guard for /admin
├── Models/
│   ├── Project.php                      # scopes, casts, API shaping
│   └── ContactMessage.php
database/
├── migrations/                         # projects + contact_messages schema
└── seeders/ProjectSeeder.php           # seeds real projects
resources/views/
├── portfolio.blade.php                 # main page
└── admin/                              # login + messages dashboard
routes/
├── web.php                             # site + admin routes
└── api.php                             # REST API routes
docs/                                   # static build served by GitHub Pages
```

---

## 🚀 Run it locally

**Requirements:** PHP 8.2+, Composer. (SQLite works out of the box — no MySQL setup needed.)

```bash
# 1. Install dependencies
composer install

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Database (SQLite by default)
php artisan migrate --seed

# 4. Serve
php artisan serve
```

Now open **http://127.0.0.1:8000**

### Admin dashboard
Visit **http://127.0.0.1:8000/admin/login** and sign in with the password from `.env`
(`ADMIN_PASSWORD`, default `admin123`). Submit the contact form on the homepage and
the message will appear in the dashboard.

### REST API
```bash
curl http://127.0.0.1:8000/api/projects
curl http://127.0.0.1:8000/api/projects/medhiwa
curl http://127.0.0.1:8000/api/health
```

### Running the tests
```bash
php artisan test
```
12 feature tests cover the REST API, the contact form (validation + persistence) and the
admin dashboard (auth guard, login, delete). They run automatically on every push through
`.github/workflows/tests.yml`.

### Docker
```bash
docker compose up --build
```
Then open **http://localhost:8000** (migrations + seed run automatically on start).

### Using MySQL instead of SQLite
Edit `.env`:
```
DB_CONNECTION=mysql
DB_DATABASE=portfolio
DB_USERNAME=root
DB_PASSWORD=
```
Create the `portfolio` database, then `php artisan migrate --seed`.

---

## 🌐 Hosting notes

- **`docs/`** is a self-contained static build (HTML/CSS/JS) — this is what GitHub Pages
  serves, since GitHub Pages cannot run PHP.
- The **full Laravel app** (this repo) is meant to run on any PHP host and adds the live
  contact form, admin dashboard and REST API.

---

## 📬 Contact

- **Email:** shikhadg432@gmail.com
- **LinkedIn:** https://www.linkedin.com/in/shikha-singh-a9154923a/
- **GitHub:** https://github.com/shikhadg
