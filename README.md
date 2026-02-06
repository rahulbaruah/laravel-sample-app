#

<p style="background-color:#222;color:#fff;font-weight:bold;border-left:6px solid #ffc107;padding:12px;border-radius:4px;">This is just sample code for preview only</p>

# Laravel E-Commerce Backend — Sample Preview

Welcome to the Laravel E-Commerce RESTful API backend! This project provides a scalable, headless e-commerce platform built on Laravel 11, designed for modern web, mobile, and third-party integrations.

📄 **Product Requirements Document (PRD):** [View PRD](docs/prd.md)

---

## 🚀 Quick Start

**Start the Docker environment:**

```bash
docker compose up -d --build php
```

**Access the container shell:**

```bash
docker exec -it laravel_php_main /bin/sh
```

**Stop containers:**

```bash
docker compose down
```

---

## 🛠️ Common Tasks

- **Check .env variables:**
  - `ALLOWED_ORIGINS`, `SANCTUM_STATEFUL_DOMAINS`
- **Run database seeders:**
  - `php artisan db:seed --class="ProductCategoriesSeeder"`
- **Run migrations:**
  - `php artisan migrate`
- **Import/flush/search indexes (Laravel Scout):**
  - `php artisan scout:import "App\Models\Product\Product"`
  - `php artisan scout:flush "App\Models\Product\Product"`
- **Run tests:**
  - `php artisan test`
- **Code quality:**
  - `composer phpstan` (static analysis)
  - `composer pint` (code style)

---

## 📝 Project Highlights

- **API-first:** Headless backend for web, mobile, and admin dashboards
- **Authentication:** Laravel Sanctum with phone OTP and role-based access
- **Product search:** Fast, full-text search with Typesense & Laravel Scout
- **Order management:** Async jobs, real-time notifications, B2B/B2C pricing
- **Admin features:** Role/permission management, bulk import/export, audit logs
- **Modern stack:** PHP 8.3, Laravel 11, Docker, Redis, MySQL, Octane

See the [PRD](docs/prd.md) for detailed requirements, user stories, and architecture.

---

## 🛠️ Troubleshooting & Tips

- **Folder permissions:**
  - `chown -R user:group storage`
  - `sudo chmod -R ugo+rw src/`
- **Windows: 0.0.0.0:5173 permission denied:**
  - Restart Windows NAT Driver: `net stop winnat && net start winnat`
- **Docker endpoint not found:**
  - Delete `.docker` directory (Windows: `C:\Users\your-username\.docker`) and restart Docker
- **Suppress static analysis warnings:**
  - phpstan: `// @phpstan-ignore-next-line`
  - intelephense: `/** @disregard */`

---

## 🔒 Security

- [Roave Security Advisories](https://github.com/Roave/SecurityAdvisories):
  - `composer update --dry-run roave/security-advisories`

---

## 🗃️ Deprecated & Removed Instructions

- **PHP Insights:**
  - `./vendor/bin/phpinsights`
  - `php artisan insights ...`
- **Enlightn:**
  - `php artisan enlightn`
  - [Enlightn Web UI](https://www.laravel-enlightn.com/login)
- **Other code quality tools:**
  - [Laravel code-quality tools](https://www.honeybadger.io/blog/laravel-code-quality-tools/)

---

For more, see the [Product Requirements Document](docs/prd.md).
