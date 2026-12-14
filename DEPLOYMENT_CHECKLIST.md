# Vercel Deployment Checklist

## Architecture

- [ ] Create a Vercel project with `frontend/` as its root directory.
- [ ] Create a separate Vercel project with `backend/` as its root directory.
- [ ] Confirm the backend project detects `backend/vercel.json` and uses the
      Container Service runtime.
- [ ] Do not use the root directory or `docker-compose.yml` as a Vercel project.

## Frontend Vercel Environment

```env
VITE_API_URL=https://api.billnatonio.photo
VITE_SITE_URL=https://billnatonio.photo
VITE_RECAPTCHA_SITE_KEY=<Google reCAPTCHA v3 public site key>
VITE_ANALYTICS_ENABLED=true
```

- [ ] The API URL uses HTTPS and matches the deployed backend origin.
- [ ] The site URL is the final canonical frontend domain.
- [ ] The production build is run with the actual site key; the build intentionally
      fails when required values are absent.

## Backend Vercel Environment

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
DB_URL=<pooled Supabase PostgreSQL URL>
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
REDIS_URL=<rediss://default:<password>@<Upstash-endpoint>:6379>
REDIS_PORT=6379
REDIS_USERNAME=default
REDIS_PASSWORD=<Upstash password if REDIS_URL is not used>
REDIS_DB=0
REDIS_CACHE_DB=1

GALLERY_DISK=supabase
LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK=supabase
SUPABASE_STORAGE_KEY=<Supabase S3 access key>
SUPABASE_STORAGE_SECRET=<Supabase S3 secret>
SUPABASE_STORAGE_REGION=auto
SUPABASE_STORAGE_BUCKET=bill-natonio
SUPABASE_STORAGE_URL=<public bucket URL>
SUPABASE_STORAGE_ENDPOINT=<Supabase S3 endpoint>

RECAPTCHA_SECRET_KEY=<Google reCAPTCHA v3 secret>
RECAPTCHA_MINIMUM_SCORE=0.5
RECAPTCHA_ACTION=contact

MAIL_MAILER=<real provider, such as smtp, resend, or postmark>
MAIL_HOST=<provider host when using SMTP>
MAIL_PORT=<provider port>
MAIL_USERNAME=<provider username>
MAIL_PASSWORD=<provider password>
MAIL_TIMEOUT=10
MAIL_FROM_ADDRESS=<verified sender address>
MAIL_FROM_NAME="Bill Natonio Creatives"
MAIL_ADMIN_ADDRESS=<admin notification address>

LOG_CHANNEL=stderr
LOG_LEVEL=warning
CRON_SECRET=<private Vercel Cron bearer token>
READINESS_TOKEN=<private readiness token>
ANALYTICS_RETENTION_DAYS=90

INITIAL_ADMIN_NAME="Bill Natonio"
INITIAL_ADMIN_EMAIL=<production admin email>
INITIAL_ADMIN_PASSWORD=<unique initial password>
```

- [ ] `APP_KEY` is stable across deployments and differs between Production and
      Preview unless Preview intentionally shares encrypted state.
- [ ] `CRON_SECRET` is configured for Vercel Cron to authorize
      `/api/cron/analytics-prune`.
- [ ] `TRUSTED_PROXIES=*` is used only because the backend is behind Vercel's
      trusted ingress. If a different proxy arrangement is used, set explicit
      trusted addresses instead.
- [ ] Supabase Storage bucket is public for portfolio/homepage images.
- [ ] Supabase Storage CORS permits the backend origin for uploads; public URLs
      remain readable by the frontend.
- [ ] Create an Upstash Redis database and copy its `rediss://` connection URL.
- [ ] Set `CACHE_STORE=redis`. Laravel cache and login/contact throttling use
      Upstash; sessions remain in Supabase PostgreSQL.
- [ ] Verify a real 20 MB image upload after deployment; the application limit is
      20 MB and PHP accepts 24 MB with a 28 MB POST request ceiling.

## Database and First Admin

- [ ] Run migrations once from a trusted release/CI environment:

```bash
php artisan deploy:validate --skip-connectivity
php artisan migrate --force --isolated
php artisan deploy:validate
```

- [ ] Provision the first production admin with a unique password.
- [ ] Set `INITIAL_ADMIN_EMAIL` and `INITIAL_ADMIN_PASSWORD`, then run the
      idempotent initial seed:

```bash
php artisan db:seed --class=DatabaseSeeder --force
```

- [ ] Remove `INITIAL_ADMIN_PASSWORD` from Vercel after the seed succeeds.
- [ ] The seeder creates/updates homepage settings, homepage sections, galleries,
      sample gallery images, and the explicitly configured initial admin.
- [ ] Re-running the default seed preserves existing IDs and avoids duplicate
      homepage/gallery rows; snapshot import remains the preferred choice when
      copying your exact local content.
- [ ] Remove or rotate any default/local admin credential.
- [ ] Do not run migrations in the container entrypoint.
- [ ] Do not use SQLite in production.

## Domains and DNS

- [ ] Point `billnatonio.photo` to the frontend Vercel project.
- [ ] Point `api.billnatonio.photo` to the backend Vercel container project.
- [ ] Enable HTTPS redirects and verify both domains before changing canonical URLs.
- [ ] Add both production origins to reCAPTCHA's allowed domains.
- [ ] Update `FRONTEND_PRODUCTION_URL` if the final domain differs.

## Release Verification

- [ ] Frontend: `npm test` passes.
- [ ] Frontend: production `npm run build` passes with real variables.
- [ ] Backend: `php artisan test` passes.
- [ ] Backend: `php artisan deploy:validate` passes against production services.
- [ ] Docker image builds successfully in Docker Desktop or Vercel.
- [ ] `GET /up` returns 200.
- [ ] Private `GET /api/ready` returns 200 with the readiness token.
- [ ] Admin login succeeds and failed attempts are throttled.
- [ ] Create a test booking, add a deposit/payment, and verify paid and remaining
      balance values.
- [ ] Verify the Revenue page totals match the payment records.
- [ ] Verify pricing packages render on the homepage and remain independently
      hideable from private bookings.
- [ ] Homepage, galleries, uploads, contact submission, and both emails work.
- [ ] Vercel Cron endpoint executes with the configured bearer token.
- [ ] `/services`, `/faq`, `/privacy-policy`, and `/terms` have correct raw HTML
      titles, canonical URLs, Open Graph metadata, and status 200.
- [ ] An unknown route returns Vercel's real 404 status.
- [ ] `/500` and `/maintenance` are `noindex`.
- [ ] Social previews show `images/og-image.png`.
- [ ] Test a real mobile viewport and keyboard navigation in the gallery.

## Initial Content Migration

- [ ] Back up the production database and Supabase Storage bucket.
- [ ] Follow [PRODUCTION_CONTENT_MIGRATION.md](./PRODUCTION_CONTENT_MIGRATION.md).
- [ ] Export local content and optionally users.
- [ ] Confirm the snapshot includes bookings, payment records, and pricing
      packages when an exact business-data copy is intended.
- [ ] Run `site:sync-media` before importing database paths.
- [ ] Run the production import in one transaction from trusted CI/release tooling.
- [ ] Delete the snapshot file after verification.

## Current Performance Baseline

- JavaScript: approximately 96 KB uncompressed, 35 KB gzip.
- CSS: approximately 12.5 KB uncompressed, 3.5 KB gzip.
- Full frontend `dist`: approximately 340 KB after removing unused assets.
- Homepage API payload: approximately 8.6 KB with shared caching.
- Gallery/homepage uploads: resized to a maximum 2400 px; cover images to 1600 px.
- Homepage API response: 60-second browser cache, 300-second shared cache, and
  900-second stale-while-revalidate.
