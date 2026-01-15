# Free Deployment Guide - Apéro Tracker

Complete guide for deploying Apéro Tracker **completely free** for showcase purposes.

---

## Option 1: Render + Vercel (Recommended Free Option)

**Total Cost: $0/month** (100% free forever)

### Limitations:
- Backend spins down after 15 min inactivity (wakes up in ~30 sec on first request)
- 750 free hours/month (enough for showcase)
- Shared resources (slower than paid tiers)

### Accounts Needed:
1. **Render** (https://render.com) - FREE
2. **Vercel** (https://vercel.com) - FREE
3. **GitHub** (https://github.com) - FREE

---

## Step-by-Step: Deploy to Render (Backend)

### Step 1: Prepare Backend for Render

Render doesn't support Docker Compose, so we need to simplify the backend.

**1.1 Create render.yaml:**

Create `apero-tracker-backend/render.yaml`:

```yaml
services:
  # Backend Web Service
  - type: web
    name: apero-tracker-backend
    env: docker
    dockerfilePath: ./Dockerfile
    dockerContext: .
    plan: free
    region: oregon
    healthCheckPath: /api/health
    envVars:
      - key: APP_NAME
        value: Apéro Tracker
      - key: APP_ENV
        value: production
      - key: APP_DEBUG
        value: false
      - key: APP_KEY
        generateValue: true
      - key: APP_URL
        value: https://apero-tracker-backend.onrender.com

      - key: DB_CONNECTION
        value: mysql
      - key: DB_HOST
        fromDatabase:
          name: apero-mysql
          property: host
      - key: DB_PORT
        fromDatabase:
          name: apero-mysql
          property: port
      - key: DB_DATABASE
        fromDatabase:
          name: apero-mysql
          property: database
      - key: DB_USERNAME
        fromDatabase:
          name: apero-mysql
          property: user
      - key: DB_PASSWORD
        fromDatabase:
          name: apero-mysql
          property: password

      - key: CACHE_DRIVER
        value: array
      - key: SESSION_DRIVER
        value: cookie
      - key: QUEUE_CONNECTION
        value: sync

      - key: STATAMIC_EDITION
        value: pro
      - key: STATAMIC_PRO_ENABLED
        value: true
      - key: STATAMIC_GRAPHQL_ENABLED
        value: true
      - key: STATAMIC_LICENSE_KEY
        sync: false

      - key: FRONTEND_URL
        value: https://apero-tracker.vercel.app

databases:
  - name: apero-mysql
    plan: free
    databaseName: apero_tracker
    user: apero_user
```

**1.2 Update Backend Dockerfile for Render:**

Edit `apero-tracker-backend/Dockerfile` to add startup commands:

```dockerfile
FROM php:8.3-fpm

# Install dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    nginx \
    mysql-client

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Get Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy application
COPY . .

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Set permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Create startup script
RUN echo '#!/bin/bash\n\
php artisan config:cache\n\
php artisan route:cache\n\
php artisan view:cache\n\
php artisan migrate --force\n\
php artisan db:seed --class=AperoSeeder --force\n\
php artisan optimize\n\
php artisan serve --host=0.0.0.0 --port=${PORT:-8080}\n\
' > /var/www/html/start.sh && chmod +x /var/www/html/start.sh

EXPOSE 8080

CMD ["/var/www/html/start.sh"]
```

**1.3 Create health check endpoint:**

Verify `routes/api.php` has:

```php
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
    ]);
});
```

### Step 2: Push to GitHub

```bash
cd ~/lab/danistor/showcases/novu-hire

# Initialize git if not already
git init
git add .
git commit -m "Prepare for Render deployment"

# Create GitHub repo and push
# (Create repo at github.com first)
git remote add origin https://github.com/YOUR-USERNAME/apero-tracker.git
git branch -M main
git push -u origin main
```

### Step 3: Deploy Backend to Render

**3.1 Create Render Account:**
1. Go to https://render.com
2. Sign up with GitHub
3. Authorize Render to access your repositories

**3.2 Create Web Service:**
1. Click "New +" → "Web Service"
2. Connect your GitHub repository
3. Configure:
   - **Name:** apero-tracker-backend
   - **Region:** Oregon (US West)
   - **Branch:** main
   - **Root Directory:** `apero-tracker-backend`
   - **Environment:** Docker
   - **Plan:** Free
4. Click "Create Web Service"

**3.3 Add Environment Variables:**
1. Go to "Environment" tab
2. Add these manually:

```
APP_KEY=base64:YOUR_KEY_HERE  # Generate with: php artisan key:generate --show
STATAMIC_LICENSE_KEY=your-license-key-here  # Optional for testing
FRONTEND_URL=https://YOUR-APP.vercel.app  # Update after Vercel deployment
```

**3.4 Create Database:**
1. In Render dashboard, click "New +" → "MySQL"
2. Configure:
   - **Name:** apero-mysql
   - **Database:** apero_tracker
   - **User:** apero_user
   - **Plan:** Free
3. Click "Create Database"
4. Wait for database to provision (~2 minutes)

**3.5 Connect Database to Web Service:**
1. Go back to web service
2. Click "Environment" tab
3. Add database environment variables:
   - Click "Add from Database"
   - Select your apero-mysql database
   - This auto-populates DB_HOST, DB_PORT, etc.

**3.6 Deploy:**
1. Render automatically starts building
2. Wait 5-10 minutes for first build
3. Watch logs for errors
4. Once deployed, you'll get URL: `https://apero-tracker-backend.onrender.com`

**3.7 Test Backend:**
```bash
curl https://apero-tracker-backend.onrender.com/api/health
# Should return: {"status":"ok","timestamp":"..."}

curl https://apero-tracker-backend.onrender.com/graphql \
  -X POST \
  -H "Content-Type: application/json" \
  -d '{"query":"{ entries(collection:\"apero_suggestions\") { data { id title } } }"}'
```

---

## Step 4: Deploy Frontend to Vercel

**4.1 Connect to Vercel:**
1. Go to https://vercel.com
2. Sign up / Log in with GitHub
3. Click "Add New..." → "Project"
4. Import your GitHub repository
5. Vercel detects Nuxt automatically

**4.2 Configure Build Settings:**
```
Framework Preset: Nuxt.js
Root Directory: apero-tracker-frontend
Build Command: npm run build
Output Directory: .output
Install Command: npm install
```

**4.3 Add Environment Variables:**
```
NUXT_PUBLIC_GRAPHQL_ENDPOINT=https://apero-tracker-backend.onrender.com/graphql
```

**4.4 Deploy:**
1. Click "Deploy"
2. Wait 2-3 minutes
3. Vercel provides URL: `https://apero-tracker-XXXX.vercel.app`
4. Visit and test!

**4.5 Update Backend CORS:**
Go back to Render → Environment → Update:
```
FRONTEND_URL=https://apero-tracker-XXXX.vercel.app
```

Then redeploy backend (click "Manual Deploy" → "Deploy latest commit")

---

## Alternative: Fix Railway Deployment

If you want to continue with Railway instead of Render, here's how to fix the error:

### Option A: Use Railway with Dockerfile

**1. Create `railway.toml` in project root:**

```toml
[build]
builder = "DOCKERFILE"
dockerfilePath = "apero-tracker-backend/Dockerfile"

[deploy]
startCommand = "php artisan serve --host=0.0.0.0 --port=$PORT"
healthcheckPath = "/api/health"
healthcheckTimeout = 100
restartPolicyType = "ON_FAILURE"
```

**2. Update backend Dockerfile:**

Add at the end:
```dockerfile
CMD php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
```

**3. Redeploy to Railway:**
```bash
git add railway.toml
git commit -m "Add Railway configuration"
git push
```

### Option B: Use Railway with Nixpacks

**1. Create `nixpacks.toml` in `apero-tracker-backend/`:**

```toml
[phases.setup]
nixPkgs = ['php83', 'php83Packages.composer', 'nodejs_20']

[phases.install]
cmds = ['composer install --no-dev --optimize-autoloader']

[phases.build]
cmds = [
    'php artisan config:cache',
    'php artisan route:cache',
    'php artisan view:cache'
]

[start]
cmd = 'php artisan serve --host=0.0.0.0 --port=$PORT'
```

**2. Push to GitHub:**
```bash
git add apero-tracker-backend/nixpacks.toml
git commit -m "Add nixpacks configuration for Railway"
git push
```

**3. In Railway:**
1. Go to your service settings
2. Click "Service" → "Settings"
3. Set "Root Directory": `apero-tracker-backend`
4. Railway will detect nixpacks.toml and rebuild

### Option C: Deploy Backend Only (Not Docker Compose)

Railway might be trying to deploy the entire monorepo. Fix by:

**1. In Railway:**
1. Delete current service
2. Create "New Service" → "GitHub Repo"
3. **Important:** Set "Root Directory" to `apero-tracker-backend`
4. Railway will detect PHP/Laravel and build correctly

**2. Add environment variables in Railway:**
```
All the same variables from Render guide above
```

---

## Troubleshooting Free Tier Issues

### Issue 1: Render Backend Sleeps
**Problem:** First request takes 30 seconds (cold start)

**Solutions:**
1. Accept it (it's free!)
2. Use UptimeRobot to ping every 14 minutes (keeps it awake)
3. Upgrade to paid plan ($7/month)

### Issue 2: Database Connection Issues
**Problem:** Backend can't connect to database

**Solution:**
```bash
# Check Render logs
# Ensure database is in same region as web service
# Verify all DB_* environment variables are set
```

### Issue 3: Statamic License Required
**Problem:** GraphQL doesn't work without license

**Solutions:**
1. Purchase license ($275) - required for production
2. For testing: Set `STATAMIC_GRAPHQL_ENABLED=false` and use REST API (requires code changes)
3. Show only frontend (hardcode data for demo purposes)

### Issue 4: Railway "Not Found" Error
**Problem:** Railway returns 404 for all routes

**Solution:**
```bash
# Check Railway logs
# Ensure PORT environment variable is used
# Update Dockerfile CMD:
CMD php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
```

---

## Comparison: Render vs Railway (Both Free Tiers)

| Feature | Render Free | Railway Free |
|---------|-------------|--------------|
| **Cost** | $0/month | $5 credit/month (~$0 if under credit) |
| **Sleep Policy** | After 15 min inactivity | No sleep |
| **Build Minutes** | 500 min/month | Unlimited |
| **Free Database** | ✅ MySQL | ❌ ($5/month) |
| **Bandwidth** | 100 GB/month | 100 GB/month |
| **Cold Start** | ~30 seconds | N/A (no sleep) |
| **SSL** | ✅ Automatic | ✅ Automatic |
| **Custom Domain** | ✅ Free | ✅ Free |
| **Docker Support** | ✅ Yes | ✅ Yes |
| **Best For** | Showcase projects | Active testing |

**Recommendation for Showcase:** Use **Render** because:
- Truly free (no credit card required)
- Includes free MySQL database
- Sleep penalty is acceptable for showcase
- Simple, reliable, well-documented

---

## Cost Summary (Free Options)

### Option 1: Render + Vercel (100% Free)
| Service | Cost | Notes |
|---------|------|-------|
| Render (Backend) | $0 | Sleeps after 15 min |
| Render MySQL | $0 | Free tier |
| Vercel (Frontend) | $0 | 100 GB bandwidth |
| Domain | $0 | Use .onrender.com / .vercel.app |
| Statamic | $275 | One-time (required for GraphQL) |
| **Total** | **$0/month** | + $275 one-time |

### Option 2: Railway + Vercel (Free with credit)
| Service | Cost | Notes |
|---------|------|-------|
| Railway (Backend) | $0* | $5 credit/month (if under) |
| Railway MySQL | $5 | Paid only |
| Vercel (Frontend) | $0 | 100 GB bandwidth |
| **Total** | **$5/month** | If database needed |

---

## Statamic License Issue (Important!)

**Problem:** GraphQL requires Statamic Pro ($275)

**Options:**

### A. Buy License (Recommended)
- Cost: $275 one-time
- Full functionality
- Professional showcase
- Purchase: https://statamic.com/pricing

### B. Test Without License (Limited)
- GraphQL won't work
- Can demonstrate frontend only
- Use mock data for demo
- Not recommended for real showcase

### C. Use REST API Instead (Requires Code Changes)
- Remove GraphQL dependency
- Use REST API endpoints (free in Statamic)
- Need to rewrite frontend queries
- About 2-3 hours of work

**Recommendation:**
If this is for job applications / portfolio, **invest in Statamic Pro license** ($275). It shows:
1. Complete, production-ready project
2. Professional approach
3. Understanding of real-world constraints
4. Worth it for career showcase

---

## Quick Start: Deploy in 20 Minutes

```bash
# 1. Push to GitHub (5 min)
cd ~/lab/danistor/showcases/novu-hire
git init && git add . && git commit -m "Initial commit"
# Create repo on GitHub, then:
git remote add origin https://github.com/YOUR-USERNAME/apero-tracker.git
git push -u origin main

# 2. Deploy to Render (10 min)
# - Go to render.com → Sign up with GitHub
# - New Web Service → Select repo → Root: apero-tracker-backend
# - New MySQL → Create database
# - Add environment variables
# - Wait for deploy

# 3. Deploy to Vercel (5 min)
# - Go to vercel.com → Sign up with GitHub
# - Import repo → Root: apero-tracker-frontend
# - Add NUXT_PUBLIC_GRAPHQL_ENDPOINT variable
# - Deploy

# 4. Test
curl https://your-backend.onrender.com/api/health
# Visit https://your-app.vercel.app
```

---

## Next Steps

After deployment:

1. ✅ Test all functionality
2. ✅ Add custom domain (optional)
3. ✅ Set up monitoring (UptimeRobot free)
4. ✅ Update README with live links
5. ✅ Share with employers/clients
6. ✅ Add to portfolio

---

**Last Updated:** 2026-01-15
**Recommended:** Render + Vercel (100% free except Statamic license)
