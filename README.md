# Bill Natonio Photography — Premium Website

A full-stack photography portfolio platform built with Laravel, Vue 3, and Filament, designed for professional photographers.

## 🎯 Project Overview

This is a premium, modern, responsive photography portfolio website for Bill Natonio Photography based in Auckland, New Zealand. The website showcases photography work professionally, attracts potential clients, and provides a complete content management system.

**Tech Stack:**
- **Backend:** Laravel 13, PHP 8.3+, Filament 5
- **Frontend:** Vue 3, Vite, Tailwind CSS
- **Database:** PostgreSQL (via Supabase or Docker)
- **Image Storage:** Supabase Storage
- **Caching:** Redis (via Upstash or Docker)
- **Dev Environment:** Docker Compose

## 🚀 Quick Start

### Prerequisites

- Docker & Docker Compose
- Node.js 20+ (for frontend development)
- PHP 8.3+ & Composer (optional, for local PHP development)
- Git

### Local Development Setup

1. **Clone the repository**
   ```bash
   cd /path/to/bill-natonio
   git init
   git add .
   git commit -m "Initial commit: Bill Natonio Photography website"
   ```

2. **Configure environment**
   ```bash
   cp .env.example .env
   # Edit .env with your settings (or use defaults for local dev)
   ```

3. **Build and start containers**
   ```bash
   docker-compose up -d
   ```

4. **Initialize backend**
   ```bash
   docker-compose exec backend php artisan migrate
   docker-compose exec backend php artisan db:seed
   ```

5. **Access the application**
   - **Frontend:** http://localhost:5173
   - **Backend API:** http://localhost:8000
   - **Admin Dashboard:** http://localhost:8000/admin
   - **Database:** localhost:5432 (PostgreSQL)

### Local Development Commands

```bash
# Backend commands
docker-compose exec backend php artisan make:model Post -m
docker-compose exec backend php artisan migrate
docker-compose exec backend php artisan tinker

# Frontend commands
docker-compose exec frontend npm run build
docker-compose exec frontend npm run lint

# View logs
docker-compose logs -f backend
docker-compose logs -f frontend

# Stop containers
docker-compose down
```

## 📋 Project Structure

```
bill-natonio/
├── backend/                    # Laravel API
│   ├── app/
│   │   ├── Models/            # Eloquent models
│   │   ├── Http/Controllers/  # API controllers
│   │   ├── Filament/          # Admin panel resources
│   │   └── Services/          # Business logic
│   ├── routes/
│   │   ├── api.php           # API routes
│   │   └── web.php           # Admin routes
│   ├── database/
│   │   ├── migrations/       # Database migrations
│   │   └── seeders/          # Database seeders
│   └── composer.json
│
├── frontend/                   # Vue 3 Application
│   ├── src/
│   │   ├── components/        # Vue components
│   │   ├── pages/            # Page components
│   │   ├── stores/           # Pinia state management
│   │   ├── services/         # API services
│   │   ├── App.vue           # Root component
│   │   └── main.js           # Entry point
│   ├── public/               # Static assets
│   ├── index.html
│   └── package.json
│
├── docker-compose.yml        # Docker configuration
├── .env.example              # Environment template
└── README.md
```

## 🏗️ Database Schema

**Key Tables:**
- `users` — Administrator accounts
- `portfolio_categories` — Photography categories (Weddings, Portraits, etc.)
- `portfolio_projects` — Individual photography projects
- `portfolio_images` — Project gallery images
- `services` — Service offerings
- `blog_posts` — Blog articles
- `blog_categories` & `blog_tags` — Content organization
- `inquiries` — Contact form submissions
- `newsletter_subscribers` — Email subscribers
- `visitor_sessions` & `page_views` — Analytics
- `website_settings` — Global configuration

## 🎨 Design System

The website follows a premium, editorial aesthetic inspired by the Bill Natonio Photography template:

- **Typography:** DM Sans (sans-serif), Playfair Display (serif)
- **Colors:**
  - Ink: `#20211f` (dark text)
  - Muted: `#777970` (secondary text)
  - Cream: `#f5f3ee` (backgrounds)
  - Accent: `#d9b52e` (buttons, highlights)
  - Line: `#e9e7e1` (borders)
- **Spacing:** Generous whitespace with 8px base unit
- **Responsive:** Mobile-first design for all screen sizes

## 📄 Pages & Components

### Homepage (`/`)
- Cinematic hero section with photographer introduction
- Portfolio category cards (Weddings, Portraits, Events, Family, Couples)
- About the photographer section with photo collage
- Latest blog stories grid
- Instagram gallery strip
- Newsletter subscription form
- Sticky navigation with mobile menu

### Portfolio
- Category listing pages (`/portfolio/weddings`, etc.)
- Project detail pages with full gallery
- Lightbox image viewer
- Lazy loading and responsive images

### Services
- Individual service pages for each category
- Service descriptions and offerings
- Related portfolio examples
- Enquiry call-to-action

### Blog
- Article listing with filtering
- Individual article pages
- Related articles
- Category and tag navigation

### Contact & Enquiries
- Contact form with validation
- Service selection dropdown
- Optional event date and location
- Budget range input
- Server-side validation and spam protection
- Confirmation emails

### Admin Dashboard (Filament)
- Portfolio management
- Blog/article management
- Enquiry management with status tracking
- Newsletter subscriber management
- Website settings
- Analytics dashboard
- Export functionality

## 🔐 Security & Authentication

- Laravel Sanctum for API authentication
- Role-based access control (RBAC)
- CSRF protection
- Input validation and sanitization
- Rate limiting on API endpoints
- Secure file uploads
- Environment-based secrets

## 🚀 Deployment Architecture

### Local Development
All services run in Docker Compose:
- PostgreSQL (local database)
- Database-backed cache and sessions, matching production
- PHP 8.4 FPM behind Nginx for Laravel Cloud-style local development
- Vue frontend dev server
- Mailpit SMTP inbox
- Scheduler process for the same Laravel scheduled tasks

The local stack uses PHP 8.4 FPM behind Nginx, matching Laravel Cloud's
managed PHP application model while remaining fully Dockerized.
Production runs the Laravel backend on Laravel Cloud's native PHP runtime.
Local and production still share database-backed sessions, externalized mail,
and object-storage upload URLs.

The Docker runtime allows image uploads up to 20 MB per file. A native `php`
installation may use a lower `upload_max_filesize`; use `./start.sh` for the
production-parity upload configuration.

Start and verify:

```bash
./start.sh
./verify.sh
```

Intentional local-only differences:
- HTTP and non-secure cookies instead of production HTTPS
- Public local storage instead of Supabase Storage
- Docker PostgreSQL instead of Supabase PostgreSQL
- Mailpit instead of the production email provider
- Vite dev server instead of Vercel static hosting

### Production
**Recommended Architecture:**
```
┌──────────────────┐
│   Vercel         │  Frontend (Vue SPA)
│  (Frontend)      │
└────────┬─────────┘
         │ API Calls
         ↓
┌──────────────────────────┐
│  Laravel Cloud          │  Backend API + Filament
│  Managed PHP runtime    │
└────────┬─────────────────┘
         │
         ├─→ Supabase PostgreSQL (Database)
         ├─→ Supabase Storage (Images)
         └─→ Database cache/sessions
```

**Rationale:**
- Vercel hosts the static frontend as a standard Vite project
- Laravel Cloud hosts Laravel/Filament on its native managed PHP runtime
- Cloud replicas use external database/cache/session/object storage
- Separation enables independent scaling and deployment

Create two deployments:

1. Vercel frontend project with `frontend/` as its root.
2. Laravel Cloud backend application with `backend/` as its root directory.

The backend is intentionally stateless. It uses Supabase PostgreSQL for durable
application state and sessions, Upstash Redis for cache/rate limits, and
Supabase Storage for Filament uploads. Laravel Cloud's Scheduler runs
`analytics:prune` through Laravel's native schedule. The project currently uses
the synchronous queue because it has no asynchronous jobs.

Backend Laravel Cloud environment variables must include:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://billnatonioapi.laravel.cloud
APP_KEY=<stable-production-key>
DB_CONNECTION=pgsql
DB_URL=<pooled-supabase-postgres-url>
DB_SSLMODE=require
CACHE_STORE=redis
SESSION_DRIVER=database
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=sync
REDIS_CLIENT=phpredis
REDIS_URL=<rediss://default:<password>@<upstash-endpoint>:6379>
GALLERY_DISK=supabase
LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK=supabase
SUPABASE_STORAGE_KEY=<s3-access-key>
SUPABASE_STORAGE_SECRET=<s3-secret>
SUPABASE_STORAGE_BUCKET=bill-natonio
SUPABASE_STORAGE_URL=<public-bucket-url>
SUPABASE_STORAGE_ENDPOINT=<supabase-s3-endpoint>
RECAPTCHA_SECRET_KEY=<server-secret>
FRONTEND_PRODUCTION_URL=https://billnatonio.photo
MAIL_MAILER=<real-mail-provider>
LOG_CHANNEL=stderr
READINESS_TOKEN=<private-health-token>
INITIAL_ADMIN_EMAIL=<initial-admin-email>
INITIAL_ADMIN_PASSWORD=<one-time-initial-password>
```

Laravel Cloud's Scheduler runs the task defined in `bootstrap/app.php`; no
public cron endpoint or bearer secret is required. The `/api/ready` endpoint
requires `READINESS_TOKEN` in the `X-Readiness-Token` header and intentionally
returns 404 without it.

Before the first release, run migrations and seed/provision the first admin from
a trusted CI/release environment:

```bash
php artisan migrate --force --isolated
php artisan deploy:validate
```

On Laravel Cloud, configure these as deploy commands instead of running them
inside a container entrypoint. Build the application with:

```sh
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader
npm ci --audit false
npm run build
php artisan optimize
cat > /usr/local/etc/php/conf.d/99-uploads.ini <<'EOF'
upload_max_filesize=24M
post_max_size=28M
max_file_uploads=50
EOF
```

After the first successful seed, remove `INITIAL_ADMIN_PASSWORD` from Laravel
Cloud.
`DatabaseSeeder` is idempotent and creates/updates the initial admin only when
`INITIAL_ADMIN_EMAIL` and `INITIAL_ADMIN_PASSWORD` are explicitly configured.
For an exact copy of local edits and uploads, follow
[PRODUCTION_CONTENT_MIGRATION.md](./PRODUCTION_CONTENT_MIGRATION.md).

Do not run migrations from the Docker entrypoint or from every function instance.
Use `backend/.env.production.example` as the required backend variable list.

### Vercel Release Checklist

Configure the Vercel project with the `frontend/` directory as its root and set:

```env
VITE_API_URL=https://billnatonioapi.laravel.cloud
VITE_SITE_URL=https://billnatonio.photo
VITE_RECAPTCHA_SITE_KEY=<public-recaptcha-v3-site-key>
VITE_ANALYTICS_ENABLED=true
```

The build intentionally fails if a required production variable is missing. The
matching backend must have `RECAPTCHA_SECRET_KEY` and allow the deployed origin
through `FRONTEND_PRODUCTION_URL=https://billnatonio.photo`.

The Vercel build prerenders SEO metadata for `/services`, `/faq`,
`/privacy-policy`, and `/terms`. Unknown URLs use Vercel's static `404.html`
instead of a catch-all 200 response. Production headers include CSP,
anti-framing, MIME-sniffing, permissions, and referrer policies.

The complete, operator-ready checklist is available at
[DEPLOYMENT_CHECKLIST.md](./DEPLOYMENT_CHECKLIST.md), including the Laravel
Cloud build/deploy commands, scheduler setup, environment variables, domain
setup, cutover order, and smoke tests.

### Bookings and pricing

- Manage client bookings, event dates, locations, packages, deposits, and
  installment payments under **Admin → Bookings**.
- Revenue is calculated from actual recorded payment dates; booking value and
  outstanding balances are calculated separately.
- Public package cards are managed under **Admin → Pricing Packages** and shown
  through the homepage's Pricing section.
- Private booking and payment data is never exposed by the public API.

For copying existing local homepage, gallery, user, and uploaded media content
to Supabase production, follow
[PRODUCTION_CONTENT_MIGRATION.md](./PRODUCTION_CONTENT_MIGRATION.md).

## 📊 Analytics

Privacy-conscious first-party analytics track:
- Total page views and unique visitors
- Landing pages and popular content
- Referral sources
- Anonymous daily visitor identifiers (no raw IPs or user-agent histories)
- Portfolio project popularity

## 🛠️ Development Phases

### ✅ Phase 1: Architecture & Setup (COMPLETE)
- Docker configuration
- Laravel scaffold
- Vue 3 project setup
- Database configuration

### ✅ Phase 2: Homepage & Design (CURRENT)
- Navigation component
- Hero section
- Portfolio categories
- About section
- Blog stories
- Instagram gallery
- Newsletter form
- Footer

### 📅 Phase 3: Portfolio System (NEXT)
- Portfolio categories CRUD
- Project pages
- Gallery and lightbox
- Responsive image grids

### 📅 Phase 4: CMS (Filament)
- Admin resource generation
- Portfolio management
- Settings management

### 📅 Phase 5: Enquiry System
- Contact form
- Enquiry storage and notification
- Email integration

### 📅 Phase 6: Blog
- Article CRUD
- Comments (optional)
- SEO metadata

### 📅 Phase 7: Analytics
- Visitor tracking
- Dashboard reporting

### 📅 Phase 8: Testing & Deployment
- QA and testing
- Performance optimization
- Production deployment

## 🧪 Testing

```bash
# Backend tests
docker-compose exec backend php artisan test

# Frontend tests
docker-compose exec frontend npm run test
```

## 📚 Documentation

- [API Documentation](./docs/api.md) — Coming soon
- [Database Schema](./docs/database.md) — Coming soon
- [Component Library](./docs/components.md) — Coming soon
- [Deployment Guide](./docs/deployment.md) — Coming soon

## 🤝 Contributing

1. Create a feature branch: `git checkout -b feature/my-feature`
2. Commit changes: `git commit -am 'Add my feature'`
3. Push to branch: `git push origin feature/my-feature`
4. Submit a pull request

## 📝 License

Proprietary — Bill Natonio Photography

## 📞 Support

For questions or issues, contact Bill Natonio Photography.

---

**Last Updated:** December 2026  
**Status:** Active Development (Phase 2)
