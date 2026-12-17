# Deployment Checklist

## Architecture

- Frontend: Vercel, using `frontend/` as the project root.
- Backend: Laravel Cloud, using `backend/` as the application root directory.
- Database: Supabase PostgreSQL initially, with Laravel Cloud-managed Postgres as
  a future migration option.
- Cache: Upstash Redis initially.
- Uploads: Supabase Storage.

Do not deploy the backend Docker image to Vercel; Laravel Cloud uses its native
PHP runtime and the backend Vercel configuration has been removed.

## Laravel Cloud Application

- [ ] Create a Laravel Cloud application from the Git repository.
- [ ] Select `backend/` as the monorepo root directory.
- [ ] Select PHP 8.4 to match the production image used during local validation.
- [ ] Enable the Scheduler on the App cluster after the first deploy.
- [ ] Configure `/up` as the startup/readiness health check path.
- [ ] Add `api.billnatonio.photo` as the production custom domain.

Build command:

```sh
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader
npm ci --audit false
npm run build
php artisan optimize
```

Deploy command:

```sh
php artisan migrate --force --isolated
php artisan deploy:validate
```

The deploy command runs after the build and before the new release receives
traffic. The app's migrations are safe to repeat and `--isolated` prevents
concurrent migration processes.

## Backend Environment

Use [backend/.env.production.example](backend/.env.production.example) as the
operator checklist. Laravel Cloud should have:

```env
APP_NAME="Bill Natonio Creatives"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://api.billnatonio.photo
APP_KEY=<stable Laravel production key>

FRONTEND_URL=https://billnatonio.photo
FRONTEND_PRODUCTION_URL=https://billnatonio.photo
TRUSTED_PROXIES=*

DB_CONNECTION=pgsql
DB_URL=<Supabase pooled PostgreSQL URL>
DB_SSLMODE=require

CACHE_STORE=redis
SESSION_DRIVER=database
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
SESSION_EXPIRE_ON_CLOSE=true
QUEUE_CONNECTION=sync

REDIS_CLIENT=phpredis
REDIS_URL=<Upstash rediss URL>

GALLERY_DISK=supabase
LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK=supabase
SUPABASE_STORAGE_KEY=<Supabase S3 access key>
SUPABASE_STORAGE_SECRET=<Supabase S3 secret>
SUPABASE_STORAGE_REGION=auto
SUPABASE_STORAGE_BUCKET=bill-natonio
SUPABASE_STORAGE_URL=<public bucket URL>
SUPABASE_STORAGE_ENDPOINT=<Supabase S3 endpoint>

RECAPTCHA_SECRET_KEY=<Google reCAPTCHA v3 secret>
MAIL_MAILER=<real provider>
MAIL_FROM_ADDRESS=<verified sender address>
MAIL_FROM_NAME="Bill Natonio Creatives"
MAIL_ADMIN_ADDRESS=<notification address>

LOG_CHANNEL=stderr
LOG_LEVEL=warning
READINESS_TOKEN=<private readiness token>
ANALYTICS_RETENTION_DAYS=90
```

- [ ] Keep `APP_KEY` stable across deployments. If user imports include
      password hashes, use the same key as the source environment.
- [ ] Confirm Supabase permits connections from Laravel Cloud and that the
      pooled connection URL is used.
- [ ] Confirm Upstash permits TLS connections through `REDIS_URL`.
- [ ] Keep the public frontend origin in `FRONTEND_PRODUCTION_URL`.
- [ ] Keep secrets in Laravel Cloud's environment settings, never in Git.

If a Laravel Cloud Postgres database or Valkey cache is attached later, Cloud
injects its connection variables. Remove the corresponding `DB_URL` or
`REDIS_URL` override so the injected `DB_*` or `REDIS_*` values can be used.

## Native Scheduler and Queues

- [ ] Verify `php artisan schedule:list` reports `analytics:prune` at 03:30 UTC.
- [ ] Enable the Laravel Cloud scheduler; it runs Laravel's scheduler once per
      minute and replaces the old Vercel HTTP cron endpoint.
- [ ] Keep `QUEUE_CONNECTION=sync` while the app has no asynchronous jobs.
- [ ] If queued jobs are introduced, set up a Laravel Cloud managed queue or a
      database queue worker and configure `HAS_QUEUE_WORKER=true`.

## Frontend Vercel Environment

Keep the existing Vercel frontend project rooted at `frontend/`:

```env
VITE_API_URL=https://api.billnatonio.photo
VITE_SITE_URL=https://billnatonio.photo
VITE_RECAPTCHA_SITE_KEY=<Google reCAPTCHA v3 public site key>
VITE_ANALYTICS_ENABLED=true
```

- [ ] Update `VITE_API_URL` before the frontend production build if the Laravel
      Cloud temporary URL is used for smoke testing.
- [ ] Redeploy the frontend after pointing `api.billnatonio.photo` to Laravel
      Cloud.

## Database and First Admin

- [ ] Let the Laravel Cloud deploy command run migrations once.
- [ ] Set `INITIAL_ADMIN_EMAIL` and `INITIAL_ADMIN_PASSWORD` temporarily.
- [ ] Run `php artisan db:seed --class=DatabaseSeeder --force` from Laravel
      Cloud's command console.
- [ ] Remove `INITIAL_ADMIN_PASSWORD` after the seed succeeds.
- [ ] Do not use SQLite in production.
- [ ] Do not run seeding on every deployment.

## Domains and DNS

- [ ] Keep `billnatonio.photo` on Vercel.
- [ ] Point `api.billnatonio.photo` to Laravel Cloud using the origin records
      shown in Laravel Cloud's domain settings.
- [ ] Verify the Laravel Cloud SSL certificate and HTTPS redirects.
- [ ] Add both production origins to reCAPTCHA's allowed domains.
- [ ] Confirm CORS accepts the Vercel frontend but rejects unrelated origins.

## Release Verification

- [ ] Frontend: `npm test` passes.
- [ ] Frontend: production `npm run build` passes with production variables.
- [ ] Backend: `php artisan test` passes.
- [ ] Laravel Cloud build and deploy commands complete successfully.
- [ ] `GET /up` returns 200.
- [ ] Private `GET /api/ready` returns 200 with the readiness token.
- [ ] The Laravel Cloud scheduler lists and runs `analytics:prune`.
- [ ] Admin login succeeds and failed attempts are throttled.
- [ ] Homepage, galleries, Filament upload, contact submission, and both emails
      work.
- [ ] A real 20 MB upload succeeds.
- [ ] API and admin response times improve from the Vercel container baseline.
- [ ] `/services`, `/faq`, `/privacy-policy`, and `/terms` retain correct SEO
      metadata.
- [ ] Unknown frontend routes still return Vercel's 404 response.

## Cutover

- [ ] Deploy and validate the Laravel Cloud backend on its temporary domain.
- [ ] Attach `api.billnatonio.photo` in Laravel Cloud and complete DNS/SSL checks.
- [ ] Update and deploy the Vercel frontend.
- [ ] Smoke test API and admin traffic.
- [ ] Only after verification, disable or remove the old Vercel backend project.

## Current Performance Baseline

- JavaScript: approximately 96 KB uncompressed, 35 KB gzip.
- CSS: approximately 12.5 KB uncompressed, 3.5 KB gzip.
- Full frontend `dist`: approximately 340 KB.
- Homepage API payload: approximately 8.6 KB with shared caching.
- Gallery/homepage uploads: resized to a maximum 2400 px; cover images to 1600 px.
- Homepage API response: 60-second browser cache, 300-second shared cache, and
  900-second stale-while-revalidate.
