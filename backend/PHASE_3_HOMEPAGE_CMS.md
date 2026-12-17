# 🎯 Phase 3: Dynamic Homepage CMS — Implementation Guide

**Status:** Migrations, Models, Seeder, and API created  
**Next Steps:** Complete Filament resources, update Vue components

---

## What's Been Built

### Database ✅
- `homepage_settings` table — Global website settings
- `homepage_sections` table — Homepage content sections
- Models with proper casting and scopes
- Soft deletes for safety

### Models ✅
- `HomepageSetting` — with `getSetting()` and `setSetting()` helpers
- `HomepageSection` — with `visible()`, `ordered()` scopes

### Seeder ✅
- `HomepageSeeder` — Seeds all homepage sections with:
  - Hero section (heading, image, buttons)
  - About section (bio, collage images, stats)
  - Portfolio categories section
  - Latest stories configuration
  - Instagram gallery
  - Newsletter section
  - Footer content
  - Global settings (email, Instagram, location, etc.)

### API ✅
- `HomepageController` — Single endpoint: `GET /api/v1/homepage`
- Returns all sections ordered by sort_order
- Includes global settings
- **Caches for 1 hour** using Redis
- Provides `clearCache()` method for cache invalidation

### Routes ✅
- `/routes/api.php` created with API v1 prefix
- Homepage endpoint ready

---

## Remaining Work

### 1. Complete Filament Resources

The Filament resources have been generated. You need to customize them for homepage management.

**Files to review/update:**
```
backend/app/Filament/Resources/HomepageSections/
├── HomepageSectionResource.php
├── Schemas/HomepageSectionForm.php
├── Tables/HomepageSectionsTable.php
└── Pages/
    ├── ListHomepageSections.php
    ├── CreateHomepageSection.php
    └── EditHomepageSection.php
```

**Key Filament customizations needed:**
1. Add form fields for editing sections
2. Add table columns for viewing sections
3. Add cache clearing observer to invalidate API cache on save
4. Add reordering functionality (drag-drop in table)
5. Add visibility toggle

### 2. Update Vue Components to Fetch from API

Replace hardcoded data with API calls.

**Example pattern:**
```vue
<template>
  <section v-if="heroSection" class="hero">
    <img :src="heroSection.content.background_image" />
    <h1>{{ heroSection.content.heading }}</h1>
    <p>{{ heroSection.content.description }}</p>
  </section>
  <div v-else class="loading">Loading...</div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const heroSection = ref(null)
const loading = ref(true)
const error = ref(null)

onMounted(async () => {
  try {
    const response = await fetch(`${import.meta.env.VITE_API_URL}/api/v1/homepage`)
    const data = await response.json()
    
    // Find hero section
    heroSection.value = data.sections.find(s => s.key === 'hero')
  } catch (err) {
    error.value = err.message
  } finally {
    loading.value = false
  }
})
</script>
```

### 3. Create Observer to Clear Cache

Create an observer that automatically clears the homepage cache when settings or sections are updated.

**Location:** `backend/app/Observers/HomepageSectionObserver.php`

```php
<?php

namespace App\Observers;

use App\Http\Controllers\Api\HomepageController;
use App\Models\HomepageSection;

class HomepageSectionObserver
{
    public function updated(HomepageSection $section): void
    {
        HomepageController::clearCache();
    }

    public function created(HomepageSection $section): void
    {
        HomepageController::clearCache();
    }

    public function deleted(HomepageSection $section): void
    {
        HomepageController::clearCache();
    }
}
```

Then register in `app/Providers/AppServiceProvider.php`:
```php
HomepageSection::observe(HomepageSectionObserver::class);
```

---

## Running the Migrations & Seeder

```bash
# Run migrations
docker-compose exec backend php artisan migrate

# Run seeder
docker-compose exec backend php artisan db:seed --class=HomepageSeeder

# Or run all seeders
docker-compose exec backend php artisan db:seed
```

---

## Testing the API

After running migrations and seeder:

```bash
# Get homepage content
curl http://localhost:8000/api/v1/homepage

# Should return:
{
  "settings": {
    "website_name": "Bill Natonio Photography",
    "contact_email": "hello@billnatonio.photo",
    ...
  },
  "sections": [
    {
      "id": 1,
      "key": "hero",
      "type": "hero",
      "content": {
        "heading": "Capturing Real Moments.",
        ...
      }
    },
    ...
  ]
}
```

---

## Frontend Migration: From Hardcoded to API

### Current State (Hardcoded)
```vue
// Hero.vue
const heroImage = ref('https://images.unsplash.com/...')
```

### New State (API-Driven)
```vue
// Hero.vue
<script setup>
const homepage = ref(null)
const loading = ref(true)

onMounted(async () => {
  const res = await fetch(`${import.meta.env.VITE_API_URL}/api/v1/homepage`)
  const data = await res.json()
  homepage.value = data
  loading.value = false
})

const heroSection = computed(() => 
  homepage.value?.sections.find(s => s.key === 'hero')
)
</script>

<template>
  <section v-if="heroSection" class="hero">
    <img :src="heroSection.content.background_image" />
    <h1>{{ heroSection.content.heading }}</h1>
    <!-- ... -->
  </section>
</template>
```

### Environment Variables Needed

**frontend/.env** (or Vercel):
```
VITE_API_URL=http://localhost:8000
```

**frontend/.env.production** (or Vercel production):
```
VITE_API_URL=https://billnatonioapi.laravel.cloud
```

---

## Database Verification

After running migrations:

```bash
# Access database
docker-compose exec postgres psql -U postgres -d bill_natonio

# Check tables
\dt

# Check homepage_sections
SELECT section_key, section_type, sort_order, is_visible FROM homepage_sections;

# Check homepage_settings
SELECT key, value FROM homepage_settings LIMIT 5;
```

---

## Filament Admin Access

After Filament setup:

```
URL: http://localhost:8000/admin
Username: admin@example.com
Password: (use `php artisan tinker` to create user)
```

---

## To Create Admin User for Filament

```bash
docker-compose exec backend php artisan tinker

>>> use App\Models\User;
>>> User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('password')])
>>> exit
```

---

## Cache Management

### Manual Cache Clearing

```bash
# Clear homepage cache
docker-compose exec backend php artisan cache:forget homepage:content

# Clear all cache
docker-compose exec backend php artisan cache:clear
```

### Cache Configuration

**config/cache.php** (already configured for Redis):
```php
'default' => env('CACHE_DRIVER', 'redis'),
'redis' => [
    'client' => 'phpredis',
    'default' => [
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'password' => env('REDIS_PASSWORD', null),
        'port' => env('REDIS_PORT', 6379),
        'database' => env('REDIS_DB', 0),
    ],
],
```

---

## API Response Caching Headers

For production, add cache-control headers:

```php
// In HomepageController::index()
return response()->json($content)
    ->header('Cache-Control', 'public, max-age=3600')
    ->header('ETag', hash('sha256', json_encode($content)));
```

---

## Production Deployment Checklist

- [ ] Update `VITE_API_URL` to production backend
- [ ] Configure Supabase PostgreSQL connection
- [ ] Configure Upstash Redis connection
- [ ] Deploy backend to Laravel hosting
- [ ] Deploy frontend to Vercel
- [ ] Run migrations on production: `php artisan migrate --force`
- [ ] Seed homepage content: `php artisan db:seed --class=HomepageSeeder`
- [ ] Test API endpoint: `GET https://billnatonioapi.laravel.cloud/api/v1/homepage`
- [ ] Test Filament admin: `https://billnatonioapi.laravel.cloud/admin`
- [ ] Verify cache is working
- [ ] Test homepage loads from API in production

---

## Next Steps

1. **Complete Filament Resources** (customize forms and tables)
2. **Update Vue Components** (fetch from API instead of hardcoding)
3. **Add Observer** (auto-clear cache on updates)
4. **Test locally** (run migrations, seeder, verify API, test components)
5. **Document** (Filament usage guide for administrators)
6. **Deploy** (backend then frontend)

---

## Key Files Summary

| File | Purpose |
|------|---------|
| `database/migrations/create_homepage_settings_table.php` | Settings table structure |
| `database/migrations/create_homepage_sections_table.php` | Sections table structure |
| `app/Models/HomepageSetting.php` | Settings model with helpers |
| `app/Models/HomepageSection.php` | Sections model with scopes |
| `database/seeders/HomepageSeeder.php` | Initial content |
| `app/Http/Controllers/Api/HomepageController.php` | API endpoint + caching |
| `routes/api.php` | API routes |
| `app/Filament/Resources/HomepageSections/*` | Admin management |

---

**Everything is ready for the final implementations!**

Next: Complete Filament UI + Update Vue components to use API.
