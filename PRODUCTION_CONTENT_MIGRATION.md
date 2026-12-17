# Migrate Local Content to Production

This process copies the website and booking content you created locally into the production
Supabase database and Storage bucket. It does **not** copy analytics or contact
messages, because they are environment-specific operational records.

## What is migrated

By default, the snapshot includes:

- Homepage settings
- Homepage section content
- Portfolio gallery categories
- Portfolio gallery images and metadata
- Pricing packages
- Bookings and payment records

With `--include-users`, it also includes administrator accounts and password
hashes. If production already has a separate admin, omit this option.

For a new empty production database, you may seed baseline content and the first
admin instead:

```bash
INITIAL_ADMIN_EMAIL=you@example.com \
INITIAL_ADMIN_PASSWORD='a-unique-strong-password' \
php artisan db:seed --class=DatabaseSeeder --force
```

That seeder is repeatable and does not create a hard-coded account. Remove the
password variable after seeding. The snapshot workflow below is the right
option when you want production to exactly match changes and uploads from local.

## 1. Back up both environments

Before replacing any production data:

- Create a Supabase database backup or export.
- Confirm the Supabase `bill-natonio` Storage bucket exists and is public.
- Export the current production database if the project already has live content.

## 2. Prepare production database access

Add production credentials to a temporary local environment. Never commit that
file or paste production secrets into GitHub.

Recommended:

```env
APP_ENV=production
APP_KEY=<same production Laravel key used by Laravel Cloud>
DB_CONNECTION=pgsql
DB_URL=<pooled or direct Supabase PostgreSQL URL>
DB_SSLMODE=require

GALLERY_DISK=public
SUPABASE_STORAGE_KEY=<S3 access key>
SUPABASE_STORAGE_SECRET=<S3 secret>
SUPABASE_STORAGE_REGION=auto
SUPABASE_STORAGE_BUCKET=bill-natonio
SUPABASE_STORAGE_URL=<public bucket URL>
SUPABASE_STORAGE_ENDPOINT=<Supabase S3 endpoint>
```

Use the same `APP_KEY` as the Laravel Cloud backend when user password hashes are
included.

## 3. Run migrations in production

From a trusted CI/release environment with the production variables:

```bash
php artisan deploy:validate --skip-connectivity
php artisan migrate --force --isolated
php artisan deploy:validate
```

On Laravel Cloud, run migrations as a deploy command instead of from an
application container entrypoint.

## 4. Export the local database snapshot

From the local backend:

```bash
cd backend

# Content and galleries only
php artisan site:export-snapshot

# Or include the existing local administrator/password hash
php artisan site:export-snapshot --include-users
```

The file is created at:

```text
backend/storage/app/site-migration/site-snapshot.json
```

`storage/` is ignored by Git. Delete the snapshot after import, especially if it
contains users.

## 5. Copy local files to Supabase Storage

Uploaded files remain at the same object keys, so existing database paths work
unchanged.

Preview first:

```bash
php artisan site:sync-media --dry-run
```

Then upload:

```bash
php artisan site:sync-media
```

To replace objects with the same names:

```bash
php artisan site:sync-media --overwrite
```

The production variables must make the `supabase` disk available. This command
reads from the `public` disk by default and writes to `supabase`.

## 6. Import the snapshot into production

Run this from a trusted local/CI environment configured with the production
`DB_URL` and the same production `APP_KEY`.

Test first on an empty or staging database:

```bash
php artisan site:import-snapshot \
  storage/app/site-migration/site-snapshot.json \
  --force
```

For an exact mirror of the included tables, replace current production rows:

```bash
php artisan site:import-snapshot \
  storage/app/site-migration/site-snapshot.json \
  --replace \
  --force
```

`--replace` only affects tables contained in the snapshot. It does not delete
contact messages or analytics data.

The import runs in one database transaction and rolls back if a row fails.

## 7. Verify production

After deployment:

```bash
curl --fail https://billnatonioapi.laravel.cloud/api/v1/homepage
curl --fail https://billnatonioapi.laravel.cloud/up
```

Also check in Filament:

- Homepage settings
- Homepage section visibility
- Portfolio gallery categories and ordering
- Cover images and every gallery image
- Admin login
- Contact submission and both emails

## 8. Clear the migration file

```bash
rm backend/storage/app/site-migration/site-snapshot.json
```

Never upload the snapshot as a frontend/build asset.

## Re-running the process

Commands are safe to rerun:

- `site:sync-media` skips existing objects unless `--overwrite` is supplied.
- `site:import-snapshot` upserts records by primary key unless `--replace` is used.
- `--replace` is the option to use when an exact local CMS/database mirror is
  required.

## Recommended production workflow

For future content changes, edit directly in the production Filament admin.
Use the snapshot migration only for initial launch or intentional bulk migration.
This prevents overwriting production contacts, analytics, or newer CMS edits.
