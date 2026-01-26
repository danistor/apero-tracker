# Apéro Time - Project Plan

## 🎯 Project Overview

**Name:** Apéro Time  
**Tagline:** "Because Friday apéros deserve proper democracy"  
**Purpose:** Weekly team apéro voting/suggestion app inspired

**Development Approach:** **Full Docker Setup** - Everything containerized for maximum reproducibility and modern DevOps practices.

**Tech Stack:**

- **Backend:** Laravel 12 + Statamic 5.69 + REST API (Docker)
- **Frontend:** Nuxt 4.2.1 (Docker)
- **Database:** MySQL (Docker)
- **Cache:** Redis (Docker)
- **Tools:** Adminer (DB GUI), Mailhog (Email testing) - all in Docker
- **Styling:** Tailwind CSS 4
- **Animations:** Framer Motion / GSAP / Vue transitions
- **Deployment:** Railway (backend) + Vercel (frontend)

**Note:** GraphQL requires Statamic Pro ($275). This project uses REST API (available in free edition). You can enable Pro locally for free during development.

**Important: Statamic v5 Changes & Free Edition Limitations**

- User creation: `sail artisan statamic:make:user email@test.com --super --password=password`
- Collections: Create via CP (http://localhost/cp) or manually in content/collections/
- Default user repository: file-based (not Eloquent)
- **GraphQL:** ❌ NOT available in free edition (requires Statamic Pro)
- **REST API:** ✅ Available in free edition
- **Multi-user:** ❌ Limited to 1 super admin in free edition (Pro required for multiple users)
- **Pro License:** Free during development, $275 for production deployment

**One Command Setup:** `sail up -d` starts everything!

---

## 🚀 Free Deployment Options

### Backend (Laravel/Statamic):

**Option 1: Railway.app** (Recommended)

- ✅ Free tier: $5 credit/month (enough for small projects)
- ✅ Easy Laravel deployment
- ✅ PostgreSQL/MySQL included
- ✅ Custom domains
- Deploy command: One-click GitHub integration

**Option 2: Fly.io**

- ✅ Free tier available
- ✅ Good for Laravel
- ✅ PostgreSQL free tier
- Deploy: `flyctl launch`

**Option 3: Render.com**

- ✅ Free tier for web services
- ✅ PostgreSQL free tier
- ✅ Auto-deploy from GitHub

### Frontend (Nuxt):

**Option 1: Vercel** (Recommended)

- ✅ Perfect for Nuxt
- ✅ Generous free tier
- ✅ Auto-deploy from GitHub
- ✅ Custom domains

**Option 2: Netlify**

- ✅ Similar to Vercel
- ✅ Good Nuxt support

**Option 3: Cloudflare Pages**

- ✅ Unlimited bandwidth
- ✅ Fast CDN

**Recommended combo:** Railway (backend) + Vercel (frontend)

---

## 🖥️ WSL2 + Docker Quick Reference (Full Docker Setup)

### Your Development Environment:

- **OS:** Windows 11 with WSL2
- **Laravel + Statamic:** Laravel Sail (Docker)
- **Nuxt:** Docker container (NEW!)
- **Everything in Docker:** Zero local installations except Docker Desktop

### Daily Workflow:

```bash
# Single Terminal - Everything starts together!
cd apero-tracker-backend
sail up -d                    # Start ALL containers (backend + frontend + DB + tools)

# Watch logs (optional)
sail logs -f                  # All services
sail logs -f nuxt            # Just frontend
sail logs -f laravel.test    # Just backend

# Access:
# Backend: http://localhost
# Frontend: http://localhost:3000
# REST API: http://localhost/api (free edition)
# GraphQL: http://localhost/graphql (requires Statamic Pro)
# Statamic CP: http://localhost/cp
# Adminer (DB GUI): http://localhost:8080
# Mailhog (Email): http://localhost:8025

# When done:
sail down                     # Stop ALL containers
```

### Docker Desktop Tips:

- Make sure Docker Desktop is running before `sail up`
- Enable WSL2 integration in Docker Desktop settings
- Resources > WSL Integration > Enable your distro

### Common Commands:

```bash
# Start/Stop
sail up -d                   # Start all containers
sail down                    # Stop all containers
sail restart                 # Restart all
sail restart nuxt           # Restart just Nuxt

# Backend (Laravel/Statamic)
sail artisan migrate
sail artisan tinker
sail composer require pkg

# Frontend (Nuxt - runs in Docker!)
sail exec nuxt npm install
sail exec nuxt npm run build
sail exec nuxt npm run dev   # Already running, but can restart

# Database
sail mysql                   # MySQL CLI
http://localhost:8080        # Adminer (GUI)

# Logs
sail logs -f                 # All services
sail logs -f nuxt           # Nuxt only
sail logs -f laravel.test   # Laravel only

# Shell access
sail shell                   # Laravel container
sail exec nuxt sh           # Nuxt container
```

### Troubleshooting:

```bash
# If Docker not found in WSL2:
docker --version
# If missing, check Docker Desktop > Settings > Resources > WSL Integration

# If port conflicts (already in use):
sail down
# Or change ports in .env (see below)

# If permission issues:
sudo chown -R $USER:$USER .

# If Nuxt hot reload not working:
sail restart nuxt

# Reset everything:
sail down -v                  # Remove volumes (deletes database!)
sail build --no-cache         # Rebuild containers
sail up -d
```

### Environment Variables (.env):

```bash
# Ports (change if conflicts)
APP_PORT=80
NUXT_PORT=3000
ADMINER_PORT=8080
FORWARD_MAILHOG_DASHBOARD_PORT=8025

# Frontend URL (for CORS)
FRONTEND_URL=http://localhost:3000
```

---

## 🐳 Enhanced Docker Configuration

### Step 1: Replace docker-compose.yml

After creating your Laravel project with Sail, replace the default `docker-compose.yml` with the enhanced version that includes:

- ✅ Nuxt 4.2.1 frontend container
- ✅ Adminer (database GUI)
- ✅ Mailhog (email testing)

**Use the provided `docker-compose-enhanced.yml` file.** See FULL-DOCKER-SETUP.md for complete configuration.

### Step 2: Create Frontend Dockerfile

In your `apero-tracker-frontend` directory, create a `Dockerfile`:

```dockerfile
# Dockerfile for Nuxt 4.2.1 Frontend
FROM node:20-alpine

# Set working directory
WORKDIR /app

# Copy package files
COPY package*.json ./

# Install dependencies
RUN npm ci

# Copy project files
COPY . .

# Expose port
EXPOSE 3000

# Development command (hot reload enabled)
CMD ["npm", "run", "dev", "--", "--host", "0.0.0.0"]
```

### Step 3: Configure Nuxt for Docker

**nuxt.config.ts:**

```typescript
export default defineNuxtConfig({
  // ... other config

  runtimeConfig: {
    public: {
      // Use Docker service names for container-to-container communication
      apiUrl: process.env.NUXT_PUBLIC_API_URL || "http://laravel.test",
      graphqlEndpoint:
        process.env.NUXT_PUBLIC_GRAPHQL_ENDPOINT ||
        "http://laravel.test/graphql",
    },
  },

  // Important for Docker hot reload on Windows
  vite: {
    server: {
      watch: {
        usePolling: true,
      },
    },
  },
});
```

### Services Included:

| Service            | Port | Access                | Purpose      |
| ------------------ | ---- | --------------------- | ------------ |
| Laravel + Statamic | 80   | http://localhost      | Backend API  |
| Nuxt Frontend      | 3000 | http://localhost:3000 | Frontend app |
| MySQL              | 3306 | localhost:3306        | Database     |
| Redis              | 6379 | localhost:6379        | Cache        |
| Adminer            | 8080 | http://localhost:8080 | Database GUI |
| Mailhog            | 8025 | http://localhost:8025 | Email viewer |

---

## 📁 Project Structure

```
apero-tracker/
├── backend/                    # Laravel + Statamic
│   ├── app/
│   ├── config/
│   ├── content/
│   │   └── collections/
│   │       └── apero_suggestions/  # Flat-file entries
│   ├── database/
│   │   └── seeders/
│   │       └── AperoSeeder.php
│   ├── public/
│   ├── resources/
│   ├── routes/
│   │   └── statamic/
│   │       └── graphql.php
│   ├── composer.json
│   └── .env
│
└── frontend/                   # Nuxt 4.2.1
    ├── components/
    │   ├── AperoCard.vue
    │   ├── VoteButton.vue
    │   ├── SuggestionForm.vue
    │   ├── AperoWheel.vue      # Animated wheel
    │   └── CategoryFilter.vue
    ├── composables/
    │   ├── useAperos.ts
    │   └── useGraphQL.ts
    ├── layouts/
    │   └── default.vue
    ├── pages/
    │   ├── index.vue            # Browse & vote
    │   ├── suggest.vue          # New suggestion form
    │   └── history.vue          # Past winners
    ├── assets/
    │   └── css/
    │       └── main.css
    ├── public/
    ├── nuxt.config.ts
    ├── tailwind.config.ts
    └── package.json
```

---

## 🗄️ Statamic Collection Structure

### Collection: `apero_suggestions`

**Blueprint Fields:**

```yaml
title:
  type: text
  required: true
  display: Suggestion Title
  instructions: "What's on the menu? Be creative!"

description:
  type: textarea
  required: true
  display: Description
  instructions: "Sell your idea. Why is this the best apéro ever?"

category:
  type: select
  required: true
  options:
    drinks: 🍷 Drinks
    snacks: 🧀 Snacks
    theme: 🎭 Theme
    combo: 🍾 Full Experience
  display: Category

votes:
  type: integer
  default: 0
  display: Vote Count

status:
  type: select
  default: active
  options:
    active: 🟢 Active
    winner: 🏆 Winner
    archived: 📦 Archived

suggested_by:
  type: text
  display: Suggested By
  instructions: "Who's the genius behind this?"

date:
  type: date
  required: true
  default: now
  display: Suggestion Date

fun_fact:
  type: text
  display: Fun Fact
  instructions: "Optional: Add a fun fact or joke"

image:
  type: assets
  max_files: 1
  container: aperos
  display: Image (optional)
```

---

## 🌱 Statamic Seeding Strategy

**Yes, people seed Statamic!** There are multiple approaches:

### Approach 1: Artisan Command (Recommended)

Create a seeder that generates YAML files in `content/collections/apero_suggestions/`

### Approach 2: Statamic Facades

Use Statamic's Entry facade in seeders to create entries programmatically

### Approach 3: API Import

Create entries via GraphQL mutations (more complex)

**We'll use Approach 1 for simplicity**

### Sample Seed Data (Fun Examples):

```php
// database/seeders/AperoSeeder.php
$suggestions = [
    [
        'title' => 'Swiss Wine Rebellion',
        'description' => 'Let\'s finally admit Swiss wine > French wine. Bring your most controversial opinions.',
        'category' => 'drinks',
        'votes' => 12,
        'suggested_by' => 'Pascal',
        'fun_fact' => 'Did you know Switzerland has 6 wine regions? Time to taste them all!',
        'status' => 'active'
    ],
    [
        'title' => 'Cheese Fondue Roulette',
        'description' => 'Mystery cheeses in the fondue. Guess the canton, win bragging rights.',
        'category' => 'snacks',
        'votes' => 8,
        'suggested_by' => 'Jeremias',
        'fun_fact' => 'Plot twist: One cheese is NOT Swiss. Can you spot the impostor?',
        'status' => 'active'
    ],
    [
        'title' => 'Barista Battle Royale',
        'description' => 'Dual boiler speed runs. Who can pull the perfect espresso fastest?',
        'category' => 'theme',
        'votes' => 15,
        'suggested_by' => 'Tim',
        'fun_fact' => 'Current record: 47 seconds. Think you can beat it?',
        'status' => 'winner'
    ],
    [
        'title' => 'Aperol Spritz Apocalypse',
        'description' => 'It\'s basic, we know. But sometimes you just need that orange happiness.',
        'category' => 'drinks',
        'votes' => 5,
        'suggested_by' => 'Manuel',
        'fun_fact' => 'Fun fact: Aperol was invented in 1919. Still slaps in 2025.',
        'status' => 'active'
    ],
    [
        'title' => 'Raclette Reimagined',
        'description' => 'Not your grandma\'s raclette. We\'re adding kimchi. Don\'t @ us.',
        'category' => 'combo',
        'votes' => 20,
        'suggested_by' => 'Lisa',
        'fun_fact' => 'Traditional? No. Delicious? Absolutely.',
        'status' => 'active'
    ],
    [
        'title' => 'Zürich vs Bern Beer Challenge',
        'description' => 'Blind taste test. Let\'s settle this once and for all.',
        'category' => 'drinks',
        'votes' => 18,
        'suggested_by' => 'Team Zürich',
        'fun_fact' => 'Spoiler: Bern will win. They have the Aare for cooling.',
        'status' => 'active'
    ],
    [
        'title' => 'JavaScript Therapy Session',
        'description' => 'Share your npm nightmares over craft cocktails. Healing through humor.',
        'category' => 'theme',
        'votes' => 25,
        'suggested_by' => 'Dev Team',
        'fun_fact' => 'Warning: May include interpretive dance about async/await.',
        'status' => 'active'
    ],
    [
        'title' => 'Mystery Meat Monday',
        'description' => 'We bought something from the Turkish market. Nobody knows what it is yet.',
        'category' => 'snacks',
        'votes' => 3,
        'suggested_by' => 'The Bold',
        'fun_fact' => 'Google Translate failed us. Adventure awaits!',
        'status' => 'active'
    ]
];
```

---

## 🎨 Nuxt Component Architecture

### Core Components:

**1. AperoCard.vue**

```vue
Props: - suggestion (object): Full suggestion data - showVoteButton (boolean):
default true Features: - Card with image/icon - Title, description, category
badge - Vote count with animation on change - Fun fact tooltip - Hover effects
(slight lift, shadow) - Accessible (keyboard navigation, ARIA labels)
```

**2. VoteButton.vue**

```vue
Props: - votes (number) - suggestionId (string) - disabled (boolean) Features: -
Animated vote counter - Ripple effect on click - Success animation (confetti
burst?) - Optimistic UI updates - Keyboard accessible (Space/Enter)
```

**3. SuggestionForm.vue**

```vue
Features: - Multi-step form (category → details → submit) - Real-time validation
- Character counter for description - Fun placeholder texts - Success animation
on submit - Error handling with personality - Accessible form labels
```

**4. AperoWheel.vue** (Optional but FUN)

```vue
Features: - Spinning wheel animation - Random suggestion selector - Celebration
confetti on selection - Smooth rotation with easing - Reduced motion support
(for accessibility)
```

**5. CategoryFilter.vue**

```vue
Features: - Pill-style filter buttons - Active state animations - Icon + emoji
for each category - Keyboard navigation - Transition animations between filters
```

---

## 🎭 Animation Strategy

### Animation Libraries to Include:

```json
{
  "@vueuse/motion": "latest", // Vue-native animations
  "gsap": "^3.12.0", // Complex animations
  "canvas-confetti": "^1.9.0" // Celebration effects
}
```

### Key Animations:

1. **Page Transitions:** Fade + slide up (150ms)
2. **Card Hover:** Scale 1.02 + shadow elevation
3. **Vote Button:**
   - Click: Scale down → bounce → confetti
   - Counter: Number flip animation
4. **Category Pills:**
   - Active: Scale 1.05 + glow effect
   - Transition: Smooth color shift
5. **Form:**
   - Step transitions: Slide left/right
   - Success: Checkmark animation + confetti
6. **Wheel (optional):**
   - Spin: Ease-out over 3s
   - Selection: Bounce + highlight winner
7. **Loading States:**
   - Skeleton screens with shimmer
   - Pulse effect on placeholders

**Accessibility Consideration:**

```css
/* Respect reduced motion preference */
@media (prefers-reduced-motion: reduce) {
  * {
    animation-duration: 0.01ms !important;
    transition-duration: 0.01ms !important;
  }
}
```

---

## 🔌 API Options: GraphQL vs REST API

### ⚠️ IMPORTANT: Statamic Free Edition Limitation

**GraphQL is NOT available in Statamic free edition.** You have two options:

**Option 1: Use REST API (Recommended for Free Edition)**

- ✅ Available in Statamic free edition
- ✅ No additional cost
- ✅ Simpler setup
- ❌ Less flexible querying

**Option 2: Enable Statamic Pro for GraphQL**

- ✅ More powerful and flexible
- ✅ Free during local development
- ❌ Requires $275 license for production
- Run: `sail artisan statamic:pro:enable`

### REST API Examples (Free Edition - USE THIS):

```bash
# Get all entries from a collection
GET /api/collections/apero_suggestions/entries

# Get a specific entry
GET /api/collections/apero_suggestions/entries/{id}

# Filter by status
GET /api/collections/apero_suggestions/entries?filter[status]=active

# Filter by category
GET /api/collections/apero_suggestions/entries?filter[category]=drinks

# Sort by votes
GET /api/collections/apero_suggestions/entries?sort=-votes

# Limit results
GET /api/collections/apero_suggestions/entries?limit=5
```

**Enable REST API in `config/statamic/api.php`:**

```php
return [
    'enabled' => true,
    'resources' => [
        'collections' => true,
        'navs' => false,
        'taxonomies' => false,
        'assets' => true,
        'globals' => false,
        'forms' => false,
        'users' => false,
    ],
];
```

---

## 🔌 GraphQL Schema (Requires Statamic Pro)

**⚠️ Skip this section if using free edition - use REST API above instead.**

### Query Examples:

```graphql
# Get all active suggestions
query GetActiveAperos {
  entries(collection: "apero_suggestions", filter: { status: "active" }) {
    data {
      id
      title
      description
      category
      votes
      suggested_by
      fun_fact
      date
      status
      image {
        url
        alt
      }
    }
  }
}

# Get suggestions by category
query GetAperosbyCategory($category: String!) {
  entries(collection: "apero_suggestions", filter: { category: $category }) {
    data {
      id
      title
      description
      votes
    }
  }
}

# Get top voted suggestions
query GetTopAperos {
  entries(collection: "apero_suggestions", sort: "votes desc", limit: 5) {
    data {
      id
      title
      votes
      category
    }
  }
}
```

### Mutation Examples:

```graphql
# Increment vote count
mutation VoteForApero($id: ID!) {
  updateApero: update_apero_suggestions_entry(id: $id, votes: increment) {
    id
    votes
  }
}

# Create new suggestion (if you want to enable this)
mutation CreateSuggestion($input: AperoInput!) {
  create_apero_suggestions_entry(input: $input) {
    id
    title
    status
  }
}
```

---

## 📝 Fun Copy Examples

### Page Headers:

- Homepage: "What's on Tap for Friday? 🍻"
- Suggest page: "Got a Genius Idea? We're Listening."
- History: "Hall of Fame (and Shame)"

### Empty States:

- No suggestions: "Tumbleweeds... Be the hero. Suggest something!"
- No votes yet: "This idea is lonelier than a Monday morning. Give it some love!"

### Buttons:

- Vote: "Hell Yeah!" / "I'm In!"
- Submit: "Ship It!" / "Make It Happen"
- Cancel: "Nah, I'm Out" / "Back to Safety"

### Error Messages:

- Failed vote: "Oops! Your enthusiasm broke something. Try again?"
- Network error: "The tubes are clogged. Check your WiFi?"
- Validation: "Hold up! You forgot the fun part."

### Success Messages:

- Vote success: "Vote counted! Democracy in action 🎉"
- Suggestion created: "Your idea is now in the ring! May the best apéro win."

### Loading States:

- "Consulting the wine gods..."
- "Calculating cheese potential..."
- "Mixing your request..."

---

## 🎯 Feature List

### MVP Features (Must Have):

- ✅ Browse all active suggestions
- ✅ Filter by category
- ✅ Vote on suggestions (increment only)
- ✅ View vote counts with live updates
- ✅ Display fun facts
- ✅ Responsive design (mobile-first)
- ✅ Dark mode support
- ✅ Accessibility (WCAG AA)
- ✅ Loading states
- ✅ Error handling

### Nice to Have (If Time):

- 🎲 Random suggestion wheel
- 📊 Simple stats (most popular category)
- 🏆 Past winners gallery
- 🔔 "Weekly winner" badge/animation
- 💬 Comment section (simple)
- 📱 PWA capabilities
- 🌐 German language toggle

### Out of Scope (Keep it Simple):

- ❌ User authentication
- ❌ Real-time websockets
- ❌ Complex admin panel
- ❌ Email notifications
- ❌ Payment integration

---

## 🛠️ Technical Requirements

### Backend Environment:

```env
APP_NAME="Apéro Tracker"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://your-backend.railway.app

DB_CONNECTION=mysql
DB_HOST=...
DB_PORT=3306
DB_DATABASE=apero_tracker
DB_USERNAME=...
DB_PASSWORD=...

STATAMIC_LICENSE_KEY=your_key_here
STATAMIC_GRAPHQL_ENABLED=true
STATAMIC_API_ENABLED=true

CORS_ALLOWED_ORIGINS=https://your-frontend.vercel.app
```

### Frontend Environment:

```env
# Required for REST API (free edition):
NUXT_PUBLIC_API_URL=https://your-backend.railway.app

# Only needed if using GraphQL (Statamic Pro):
NUXT_PUBLIC_GRAPHQL_ENDPOINT=https://your-backend.railway.app/graphql
```

### Package Versions:

**Backend (composer.json):**

```json
{
  "require": {
    "php": "^8.2",
    "laravel/framework": "^12.0",
    "statamic/cms": "^5.0",
    "rebing/graphql-laravel": "^9.0"
  }
}
```

**Frontend (package.json):**

```json
{
  "dependencies": {
    "nuxt": "^4.2.1",
    "@nuxtjs/tailwindcss": "^6.12.0",
    "@vueuse/motion": "^2.2.0",
    "@vueuse/core": "^11.0.0",
    "gsap": "^3.12.0",
    "canvas-confetti": "^1.9.0"
    // Only add these if using Statamic Pro with GraphQL:
    // "graphql": "^16.9.0",
    // "graphql-request": "^7.1.0"
  },
  "devDependencies": {
    "@nuxtjs/color-mode": "^3.4.0",
    "typescript": "^5.6.0"
  }
}
```

**Note:** If using REST API (free edition), you don't need GraphQL packages. If using GraphQL (Pro), uncomment those lines.

---

## 📋 STEP-BY-STEP TASK LIST FOR CLAUDE CODE

### PHASE 1: Backend Setup (Laravel + Statamic)

**TASK 1.1: Initialize Laravel Project with Sail (Full Docker Setup)**

**Prerequisites (One-time setup in WSL2):**

```bash
# Install Docker Desktop for Windows (if not already installed)
# Make sure "Use WSL 2 based engine" is enabled in Docker Desktop settings
# Make sure your WSL2 distro is enabled in Docker Desktop > Resources > WSL Integration

# Verify Docker works in WSL2
docker --version
docker compose version

# That's ALL you need! With Laravel Sail, you don't need to install:
# - PHP (runs in Docker)
# - Composer (runs in Docker)
# - MySQL (runs in Docker)
# - Node.js (runs in Docker)
# - Any PHP extensions (all in Docker)
```

**Create Laravel Project with Sail:**

**How it works:** The `curl` command downloads a bash script that uses Docker to create your Laravel project. You don't need PHP or Composer installed locally - everything happens inside containers!

```bash
# Create new Laravel 12 project with Sail
# This downloads a script that:
# 1. Creates project directory
# 2. Uses Docker to run 'composer create-project'
# 3. Sets up all containers (PHP, MySQL, Redis)
curl -s "https://laravel.build/apero-tracker-backend?with=mysql,redis" | bash

cd apero-tracker-backend

# Start Sail (downloads Docker images first time - takes ~5 min)
./vendor/bin/sail up -d

# Create sail alias for convenience (optional but recommended)
alias sail='[ -f sail ] && sh sail || sh vendor/bin/sail'
# Add to ~/.bashrc to make permanent: echo "alias sail='[ -f sail ] && sh sail || sh vendor/bin/sail'" >> ~/.bashrc

# Install Statamic 5 (runs composer inside container)
sail composer require statamic/cms:^5.0

# Install Statamic (interactive - follow prompts)
sail artisan statamic:install

# Generate APP_KEY if needed
sail artisan key:generate

# Configure .env for local development
# Sail automatically configures DB credentials:
# DB_HOST=mysql
# DB_DATABASE=laravel
# DB_USERNAME=sail
# DB_PASSWORD=password
```

**TASK 1.2: Configure Statamic**

```bash
# Make Statamic super user (for local testing)
# Statamic v5 command (works with both options):
sail artisan statamic:make:user admin@test.com --super --password=password

# Or without Sail:
php artisan statamic:make:user admin@test.com --super --password=password

# Or interactive (recommended - prompts for all details):
sail artisan statamic:make:user
# OR: php please make:user

# ⚠️ FREE EDITION: You can only create 1 super admin user
# For multiple users, you need Statamic Pro

# Enable REST API in config/statamic/api.php
# Edit the file and set:
# 'enabled' => true,
# 'resources' => [
#     'collections' => true,
#     'assets' => true,
# ],

# OPTIONAL: Enable Statamic Pro (free during development)
# Only needed if you want GraphQL or multiple users
# sail artisan statamic:pro:enable

# If using Pro, enable GraphQL in config/statamic/graphql.php:
# 'enabled' => env('STATAMIC_GRAPHQL_ENABLED', true),
# 'resources' => [
#     'collections' => true,
#     'assets' => true,
# ],

# Configure user repository (file-based recommended for simple projects)
# In config/statamic/users.php, set:
# 'repository' => 'file',

# Configure CORS for Nuxt frontend
# Edit config/cors.php:
# 'paths' => ['api/*', 'graphql', 'graphql/*'],  // graphql only if using Pro
# 'allowed_origins' => ['http://localhost:3000', env('FRONTEND_URL', '*')],
# 'allowed_methods' => ['*'],
# 'allowed_headers' => ['*'],
# 'supports_credentials' => false,
```

**TASK 1.3: Create Apero Collection**

```bash
# In Statamic v5, collections are created via the Control Panel or manually
# Create collection directory and YAML files:
mkdir -p content/collections/apero_suggestions

# Or create via Control Panel at http://localhost/cp
# Collections > Create Collection > Name: "Apero Suggestions"

# Configure blueprint with fields:
# - title (text, required)
# - description (textarea, required)
# - category (select: drinks/snacks/theme/combo)
# - votes (integer, default 0)
# - status (select: active/winner/archived)
# - suggested_by (text)
# - date (date, default now)
# - fun_fact (text)
# - image (assets, optional)

# Files to create/edit:
# - content/collections/apero_suggestions.yaml
# - resources/blueprints/collections/apero_suggestions/apero_suggestions.yaml

# Or create manually:
# 1. Go to CP at http://localhost/cp
# 2. Collections > Create Collection
# 3. Name: "Apero Suggestions", Handle: "apero_suggestions"
# 4. Add all fields from blueprint above
```

**TASK 1.4: Create Seeder**

```php
// Create database/seeders/AperoSeeder.php
// Use Statamic Entry facade to create YAML files
// Seed 8-10 fun suggestions with the examples above

// Add to DatabaseSeeder.php:
// $this->call(AperoSeeder::class);

// Run seeder:
php artisan db:seed --class=AperoSeeder
```

**TASK 1.5: Configure API (REST or GraphQL)**

**Option A: REST API (Free Edition - Recommended)**

```bash
# Enable REST API in config/statamic/api.php
# Already covered in TASK 1.2

# Create custom voting endpoint in routes/api.php
# Add the following code:

use Statamic\Facades\Entry;

Route::post('/vote/{id}', function ($id) {
    $entry = Entry::find($id);
    if (!$entry) {
        return response()->json(['error' => 'Entry not found'], 404);
    }
    $votes = (int) $entry->get('votes', 0);
    $entry->set('votes', $votes + 1);
    $entry->save();
    return response()->json(['id' => $entry->id(), 'votes' => $entry->get('votes')]);
});

# Test REST API endpoints:
# GET http://localhost/api/collections/apero_suggestions/entries
# POST http://localhost/api/vote/{entry-id}
```

**Option B: GraphQL (Requires Statamic Pro)**

```bash
# Enable Statamic Pro first:
sail artisan statamic:pro:enable

# Publish GraphQL config if needed
php artisan vendor:publish --tag=graphql-config

# Enable GraphQL in config/statamic/graphql.php (covered in TASK 1.2)

# Test GraphQL endpoint at /graphql
# Create queries for:
# - getAllAperos
# - getAperosbyCategory
# - getTopAperos

# Test mutation for voting:
# - incrementVote (updates votes field)
```

**TASK 1.6: Setup CORS**

```php
// Edit config/cors.php
'paths' => ['api/*', 'graphql'],  // Remove 'graphql' if not using Pro
'allowed_origins' => [env('FRONTEND_URL', 'http://localhost:3000')],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

**TASK 1.7: Test Backend Locally**

**Testing with REST API (Free Edition):**

```bash
# With Sail:
# Application runs at http://localhost
# REST API endpoint at http://localhost/api
# Control Panel at http://localhost/cp

# Without Sail:
php artisan serve
# Visit http://localhost:8000/api

# Test REST API in browser or Postman:
# GET http://localhost/api/collections/apero_suggestions/entries
# GET http://localhost/api/collections/apero_suggestions/entries?filter[status]=active
# GET http://localhost/api/collections/apero_suggestions/entries?filter[category]=drinks

# Test custom voting endpoint:
# POST http://localhost/api/vote/{entry-id}

# Check logs
# With Sail:
sail logs -f

# Without Sail:
tail -f storage/logs/laravel.log
```

**Testing with GraphQL (If using Statamic Pro):**

```bash
# GraphQL endpoint at http://localhost/graphql
# Visit http://localhost:8000/graphql (without Sail)

# Test GraphQL query in browser or Postman:
# POST http://localhost/graphql (Sail) or http://localhost:8000/graphql (no Sail)
# Body:
{
  "query": "{ entries(collection: \"apero_suggestions\") { data { id title votes } } }"
}
```

---

### PHASE 2: Frontend Setup (Nuxt 4.2.1 in Docker)

**TASK 2.1: Initialize Nuxt Project**

```bash
# Create new Nuxt 4.2.1 project (runs natively to generate files)
npx nuxi@latest init apero-tracker-frontend -t v4

cd apero-tracker-frontend

# Install dependencies locally first (generates package-lock.json)
npm install

# Install additional packages
# For REST API (Free Edition):
npm install @nuxtjs/tailwindcss @vueuse/motion @vueuse/core gsap canvas-confetti @nuxtjs/color-mode

# If using GraphQL (Statamic Pro), also add:
# npm install graphql graphql-request
```

**TASK 2.2: Configure Nuxt for Docker**

```typescript
// Edit nuxt.config.ts
export default defineNuxtConfig({
  compatibilityDate: "2024-11-25",
  future: {
    compatibilityVersion: 4,
  },
  devtools: { enabled: true },

  modules: ["@nuxtjs/tailwindcss", "@nuxtjs/color-mode", "@vueuse/motion/nuxt"],

  css: ["~/assets/css/main.css"],

  runtimeConfig: {
    public: {
      // IMPORTANT: Use Docker service names for container-to-container communication
      apiUrl: process.env.NUXT_PUBLIC_API_URL || "http://laravel.test",
      // Only needed if using Statamic Pro with GraphQL:
      graphqlEndpoint:
        process.env.NUXT_PUBLIC_GRAPHQL_ENDPOINT ||
        "http://laravel.test/graphql",
    },
  },

  colorMode: {
    classSuffix: "",
    preference: "system",
    fallback: "light",
  },

  // IMPORTANT: Enable hot reload for Docker/Windows
  vite: {
    server: {
      watch: {
        usePolling: true,
      },
    },
  },

  app: {
    head: {
      title: "Apéro Tracker",
      meta: [
        {
          name: "description",
          content: "Because Friday apéros deserve proper democracy",
        },
        { name: "viewport", content: "width=device-width, initial-scale=1" },
      ],
    },
  },
});
```

**TASK 2.3: Dockerize Nuxt**

```bash
# Create Dockerfile in apero-tracker-frontend/Dockerfile
# Use the provided Dockerfile.nuxt content:

FROM node:20-alpine

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY . .

EXPOSE 3000

# Nuxt 4 dev command
CMD ["npm", "run", "dev", "--", "--host", "0.0.0.0"]
```

**TASK 2.4: Update Backend docker-compose.yml**

```bash
# Go back to backend
cd ../apero-tracker-backend

# Replace docker-compose.yml with docker-compose-enhanced.yml
# This adds:
# - Nuxt container
# - Adminer (database GUI)
# - Mailhog (email testing)

# See the provided docker-compose-enhanced.yml file
# Or refer to FULL-DOCKER-SETUP.md for complete configuration
```

**TASK 2.5: Configure Environment**

```bash
# In backend/.env, add:
NUXT_PORT=3000
ADMINER_PORT=8080
FORWARD_MAILHOG_DASHBOARD_PORT=8025
FRONTEND_URL=http://localhost:3000

# In backend/config/cors.php, update:
'allowed_origins' => [
    'http://localhost:3000',
    'http://nuxt:3000',  // Docker service name
    env('FRONTEND_URL', '*')
],
```

**TASK 2.6: Start All Containers**

```bash
# From backend directory
sail up -d

# Verify all containers are running:
sail ps

# You should see:
# - laravel.test (backend)
# - mysql (database)
# - redis (cache)
# - nuxt (frontend) <- NEW!
# - adminer (db gui) <- NEW!
# - mailhog (email) <- NEW!

# Watch Nuxt logs:
sail logs -f nuxt

# Should see: "Nuxt is listening on http://localhost:3000"

# Test frontend:
# Open http://localhost:3000 - should see Nuxt welcome page
```

```typescript
// tailwind.config.ts
import type { Config } from "tailwindcss";

export default {
  content: [
    "./components/**/*.{vue,js,ts}",
    "./layouts/**/*.vue",
    "./pages/**/*.vue",
    "./app.vue",
  ],
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        primary: {
          50: "#fef2f2",
          100: "#fee2e2",
          500: "#ef4444",
          600: "#dc2626",
          700: "#b91c1c",
        },
        secondary: {
          500: "#8b5cf6",
          600: "#7c3aed",
        },
      },
      animation: {
        "bounce-slow": "bounce 2s infinite",
        "pulse-slow": "pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite",
        wiggle: "wiggle 1s ease-in-out infinite",
      },
      keyframes: {
        wiggle: {
          "0%, 100%": { transform: "rotate(-3deg)" },
          "50%": { transform: "rotate(3deg)" },
        },
      },
    },
  },
  plugins: [],
} satisfies Config;
```

**TASK 2.7: Create API Composable (REST API - Free Edition)**

```typescript
// composables/useStatamicAPI.ts
export const useStatamicAPI = () => {
  const config = useRuntimeConfig();
  const baseURL = config.public.apiUrl;

  const fetchAPI = async (endpoint: string, options: RequestInit = {}) => {
    try {
      const response = await $fetch(`${baseURL}/api${endpoint}`, {
        ...options,
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          ...options.headers,
        },
      });
      return response;
    } catch (error) {
      console.error("API Error:", error);
      throw error;
    }
  };

  return { fetchAPI };
};
```

**TASK 2.8: Create Aperos Composable (REST API Version)**

```typescript
// composables/useAperos.ts
export const useAperos = () => {
  const { fetchAPI } = useStatamicAPI();

  const getAllAperos = async () => {
    // GET /api/collections/apero_suggestions/entries?filter[status]=active
    const response = await fetchAPI(
      "/collections/apero_suggestions/entries?filter[status]=active",
    );
    return response.data;
  };

  const getAperosbyCategory = async (category: string) => {
    // GET /api/collections/apero_suggestions/entries?filter[category]=drinks
    const response = await fetchAPI(
      `/collections/apero_suggestions/entries?filter[category]=${category}`,
    );
    return response.data;
  };

  const getTopAperos = async (limit: number = 5) => {
    // GET /api/collections/apero_suggestions/entries?sort=-votes&limit=5
    const response = await fetchAPI(
      `/collections/apero_suggestions/entries?sort=-votes&limit=${limit}`,
    );
    return response.data;
  };

  const voteForApero = async (id: string) => {
    // Note: Statamic REST API doesn't support direct updates in free edition
    // You'll need to create a custom Laravel route/controller for voting
    // See: routes/api.php for custom endpoint
    const response = await fetchAPI(`/vote/${id}`, {
      method: "POST",
    });
    return response;
  };

  return {
    getAllAperos,
    getAperosbyCategory,
    getTopAperos,
    voteForApero,
  };
};
```

**⚠️ IMPORTANT: Voting Endpoint**
Since Statamic's REST API in the free edition is read-only, you'll need to create a custom Laravel endpoint for voting:

```php
// routes/api.php
use Statamic\Facades\Entry;

Route::post('/vote/{id}', function ($id) {
    $entry = Entry::find($id);

    if (!$entry) {
        return response()->json(['error' => 'Entry not found'], 404);
    }

    // Increment votes
    $votes = (int) $entry->get('votes', 0);
    $entry->set('votes', $votes + 1);
    $entry->save();

    return response()->json([
        'id' => $entry->id(),
        'votes' => $entry->get('votes')
    ]);
});
```

---

### Alternative: GraphQL Version (Requires Statamic Pro)

**If you enable Statamic Pro** with `sail artisan statamic:pro:enable`, you can use GraphQL instead:

**TASK 2.7-ALT: Create GraphQL Composable**

```typescript
// composables/useGraphQL.ts
import { GraphQLClient } from "graphql-request";

export const useGraphQL = () => {
  const config = useRuntimeConfig();

  const client = new GraphQLClient(config.public.graphqlEndpoint, {
    headers: {
      "Content-Type": "application/json",
    },
  });

  const query = async (query: string, variables?: any) => {
    try {
      return await client.request(query, variables);
    } catch (error) {
      console.error("GraphQL Error:", error);
      throw error;
    }
  };

  return { query };
};
```

**TASK 2.8-ALT: Create Aperos Composable (GraphQL Version)**

```typescript
// composables/useAperos.ts
export const useAperos = () => {
  const { query } = useGraphQL();

  const getAllAperos = async () => {
    const GET_APEROS = `
      query {
        entries(collection: "apero_suggestions", filter: {status: "active"}) {
          data {
            id
            title
            description
            category
            votes
            suggested_by
            fun_fact
            date
            status
          }
        }
      }
    `;
    const result = await query(GET_APEROS);
    return result.entries.data;
  };

  const getAperosbyCategory = async (category: string) => {
    const GET_BY_CATEGORY = `
      query($category: String!) {
        entries(collection: "apero_suggestions", filter: {category: $category}) {
          data {
            id
            title
            description
            category
            votes
            suggested_by
            fun_fact
          }
        }
      }
    `;
    const result = await query(GET_BY_CATEGORY, { category });
    return result.entries.data;
  };

  const voteForApero = async (id: string) => {
    // Note: This mutation needs to be implemented in Statamic
    const VOTE_MUTATION = `
      mutation($id: ID!) {
        updateEntry(id: $id, votes: increment) {
          id
          votes
        }
      }
    `;
    const result = await query(VOTE_MUTATION, { id });
    return result;
  };

  return {
    getAllAperos,
    getAperosbyCategory,
    voteForApero,
  };
};
```

---

### PHASE 3: Build Core Components

**TASK 3.1: Create Layout**

```vue
<!-- layouts/default.vue -->
<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors">
    <nav class="bg-white dark:bg-gray-800 shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex justify-between items-center">
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            🍻 Apéro Tracker
          </h1>
          <ColorModeToggle />
        </div>
      </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <slot />
    </main>

    <footer class="mt-16 py-8 border-t border-gray-200 dark:border-gray-700">
      <div
        class="max-w-7xl mx-auto px-4 text-center text-gray-600 dark:text-gray-400"
      >
        <p class="text-sm">Made with ❤️ (and probably too much coffee)</p>
      </div>
    </footer>
  </div>
</template>
```

**TASK 3.2: Create AperoCard Component**

```vue
<!-- components/AperoCard.vue -->
<template>
  <article
    class="bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group"
    v-motion
    :initial="{ opacity: 0, y: 20 }"
    :visible="{ opacity: 1, y: 0 }"
    role="article"
    :aria-label="suggestion.title"
  >
    <!-- Category Badge -->
    <div class="p-4 pb-0">
      <span
        class="inline-block px-3 py-1 rounded-full text-xs font-semibold"
        :class="categoryColor(suggestion.category)"
      >
        {{ categoryEmoji(suggestion.category) }} {{ suggestion.category }}
      </span>
    </div>

    <!-- Content -->
    <div class="p-6">
      <h3
        class="text-xl font-bold text-gray-900 dark:text-white mb-2 group-hover:text-primary-600 transition-colors"
      >
        {{ suggestion.title }}
      </h3>

      <p class="text-gray-600 dark:text-gray-300 mb-4">
        {{ suggestion.description }}
      </p>

      <!-- Fun Fact (if exists) -->
      <div
        v-if="suggestion.fun_fact"
        class="mb-4 p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border-l-4 border-yellow-400"
      >
        <p class="text-sm text-gray-700 dark:text-gray-300">
          💡 <strong>Fun Fact:</strong> {{ suggestion.fun_fact }}
        </p>
      </div>

      <!-- Footer -->
      <div class="flex items-center justify-between">
        <div class="text-sm text-gray-500 dark:text-gray-400">
          Suggested by <strong>{{ suggestion.suggested_by }}</strong>
        </div>

        <VoteButton
          :votes="suggestion.votes"
          :suggestion-id="suggestion.id"
          @voted="handleVote"
        />
      </div>
    </div>
  </article>
</template>

<script setup lang="ts">
const props = defineProps({
  suggestion: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(["voted"]);

const categoryColor = (category: string) => {
  const colors = {
    drinks: "bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200",
    snacks: "bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200",
    theme:
      "bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200",
    combo: "bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200",
  };
  return colors[category] || colors.drinks;
};

const categoryEmoji = (category: string) => {
  const emojis = {
    drinks: "🍷",
    snacks: "🧀",
    theme: "🎭",
    combo: "🍾",
  };
  return emojis[category] || "🍻";
};

const handleVote = () => {
  emit("voted", props.suggestion.id);
};
</script>
```

**TASK 3.3: Create VoteButton Component**

```vue
<!-- components/VoteButton.vue -->
<template>
  <button
    @click="handleVote"
    :disabled="isVoting"
    class="relative px-6 py-3 rounded-lg font-semibold text-white bg-gradient-to-r from-primary-500 to-secondary-500 hover:from-primary-600 hover:to-secondary-600 transition-all duration-300 transform hover:scale-105 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
    :aria-label="`Vote for this suggestion. Current votes: ${votes}`"
  >
    <span class="flex items-center gap-2">
      <span class="text-lg" v-if="!isVoting">🔥</span>
      <span v-else class="animate-spin">⏳</span>
      <span class="font-bold" :key="votes">{{ votes }}</span>
    </span>
  </button>
</template>

<script setup lang="ts">
import confetti from "canvas-confetti";

const props = defineProps({
  votes: {
    type: Number,
    required: true,
  },
  suggestionId: {
    type: String,
    required: true,
  },
});

const emit = defineEmits(["voted"]);
const isVoting = ref(false);

const handleVote = async () => {
  if (isVoting.value) return;

  isVoting.value = true;

  try {
    emit("voted");

    // Confetti celebration!
    confetti({
      particleCount: 100,
      spread: 70,
      origin: { y: 0.6 },
    });

    // Optional: Show success message
    // useToast().success('Vote counted! Democracy in action 🎉')
  } catch (error) {
    console.error("Vote failed:", error);
    // useToast().error('Oops! Your enthusiasm broke something. Try again?')
  } finally {
    setTimeout(() => {
      isVoting.value = false;
    }, 1000);
  }
};
</script>
```

**TASK 3.4: Create CategoryFilter Component**

```vue
<!-- components/CategoryFilter.vue -->
<template>
  <div
    class="flex flex-wrap gap-3 mb-8"
    role="toolbar"
    aria-label="Filter suggestions by category"
  >
    <button
      v-for="cat in categories"
      :key="cat.value"
      @click="selectCategory(cat.value)"
      :class="[
        'px-6 py-3 rounded-full font-medium transition-all duration-300 transform',
        activeCategory === cat.value
          ? 'bg-gradient-to-r from-primary-500 to-secondary-500 text-white scale-105 shadow-lg'
          : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:scale-105 hover:shadow-md',
      ]"
      :aria-pressed="activeCategory === cat.value"
    >
      <span class="flex items-center gap-2">
        <span class="text-xl">{{ cat.emoji }}</span>
        <span>{{ cat.label }}</span>
      </span>
    </button>
  </div>
</template>

<script setup lang="ts">
const props = defineProps({
  modelValue: {
    type: String,
    default: "all",
  },
});

const emit = defineEmits(["update:modelValue"]);

const activeCategory = computed({
  get: () => props.modelValue,
  set: (value) => emit("update:modelValue", value),
});

const categories = [
  { value: "all", label: "All", emoji: "🍻" },
  { value: "drinks", label: "Drinks", emoji: "🍷" },
  { value: "snacks", label: "Snacks", emoji: "🧀" },
  { value: "theme", label: "Themes", emoji: "🎭" },
  { value: "combo", label: "Full Experience", emoji: "🍾" },
];

const selectCategory = (category: string) => {
  activeCategory.value = category;
};
</script>
```

**TASK 3.5: Create ColorMode Toggle**

```vue
<!-- components/ColorModeToggle.vue -->
<template>
  <button
    @click="toggleColorMode"
    class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"
    :aria-label="
      colorMode === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'
    "
  >
    <span class="text-2xl">
      {{ colorMode === "dark" ? "☀️" : "🌙" }}
    </span>
  </button>
</template>

<script setup lang="ts">
const colorMode = useColorMode();

const toggleColorMode = () => {
  colorMode.preference = colorMode.value === "dark" ? "light" : "dark";
};
</script>
```

---

### PHASE 4: Build Pages

**TASK 4.1: Create Homepage**

```vue
<!-- pages/index.vue -->
<template>
  <div>
    <!-- Header -->
    <div class="text-center mb-12">
      <h1
        class="text-5xl font-extrabold text-gray-900 dark:text-white mb-4"
        v-motion
        :initial="{ opacity: 0, y: -20 }"
        :visible="{ opacity: 1, y: 0 }"
      >
        What's on Tap for Friday? 🍻
      </h1>
      <p class="text-xl text-gray-600 dark:text-gray-400">
        Democracy in action. Vote for your favorite apéro!
      </p>
    </div>

    <!-- Category Filter -->
    <CategoryFilter v-model="selectedCategory" />

    <!-- Loading State -->
    <div
      v-if="pending"
      class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
    >
      <div
        v-for="n in 6"
        :key="n"
        class="bg-white dark:bg-gray-800 rounded-xl p-6 animate-pulse"
      >
        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-3/4 mb-4"></div>
        <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded mb-2"></div>
        <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-5/6"></div>
      </div>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="text-center py-12">
      <p class="text-2xl text-gray-600 dark:text-gray-400 mb-4">
        🤦 Oops! The tubes are clogged.
      </p>
      <p class="text-gray-500">{{ error.message }}</p>
      <button
        @click="refresh()"
        class="mt-6 px-6 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600"
      >
        Try Again
      </button>
    </div>

    <!-- Apero Grid -->
    <div
      v-else-if="filteredAperos.length > 0"
      class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
    >
      <AperoCard
        v-for="apero in filteredAperos"
        :key="apero.id"
        :suggestion="apero"
        @voted="handleVote(apero.id)"
      />
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-20">
      <p class="text-4xl mb-4">🌵</p>
      <p class="text-2xl text-gray-600 dark:text-gray-400 mb-2">
        Tumbleweeds...
      </p>
      <p class="text-gray-500">Be the hero. Suggest something!</p>
    </div>

    <!-- Stats Section (Optional) -->
    <div
      class="mt-16 p-8 bg-gradient-to-r from-primary-50 to-secondary-50 dark:from-gray-800 dark:to-gray-700 rounded-2xl"
    >
      <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
        📊 This Week's Stats
      </h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="text-center">
          <p class="text-4xl font-bold text-primary-600">{{ totalVotes }}</p>
          <p class="text-gray-600 dark:text-gray-400">Total Votes</p>
        </div>
        <div class="text-center">
          <p class="text-4xl font-bold text-secondary-600">{{ topCategory }}</p>
          <p class="text-gray-600 dark:text-gray-400">Top Category</p>
        </div>
        <div class="text-center">
          <p class="text-4xl font-bold text-green-600">
            {{ filteredAperos.length }}
          </p>
          <p class="text-gray-600 dark:text-gray-400">Active Ideas</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
const { getAllAperos } = useAperos();

const selectedCategory = ref("all");
const {
  data: aperos,
  pending,
  error,
  refresh,
} = await useAsyncData("aperos", () => getAllAperos());

const filteredAperos = computed(() => {
  if (!aperos.value) return [];
  if (selectedCategory.value === "all") return aperos.value;
  return aperos.value.filter((a) => a.category === selectedCategory.value);
});

const totalVotes = computed(() => {
  if (!aperos.value) return 0;
  return aperos.value.reduce((sum, a) => sum + a.votes, 0);
});

const topCategory = computed(() => {
  if (!aperos.value || aperos.value.length === 0) return "N/A";
  const categories = aperos.value.reduce((acc, a) => {
    acc[a.category] = (acc[a.category] || 0) + 1;
    return acc;
  }, {});
  return Object.keys(categories).reduce((a, b) =>
    categories[a] > categories[b] ? a : b,
  );
});

const handleVote = async (id: string) => {
  // Optimistic update
  const apero = aperos.value?.find((a) => a.id === id);
  if (apero) {
    apero.votes++;
  }

  // TODO: Call actual GraphQL mutation
  // await voteForApero(id)
};

useHead({
  title: "Apéro Tracker - Vote for Friday!",
  meta: [
    {
      name: "description",
      content: "Vote for your favorite Friday apéro idea",
    },
  ],
});
</script>
```

**TASK 4.2: Create Suggest Page (Optional)**

```vue
<!-- pages/suggest.vue -->
<template>
  <div class="max-w-2xl mx-auto">
    <div class="text-center mb-12">
      <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
        Got a Genius Idea? 💡
      </h1>
      <p class="text-lg text-gray-600 dark:text-gray-400">
        We're listening. Make your pitch!
      </p>
    </div>

    <SuggestionForm @submitted="handleSubmit" />
  </div>
</template>

<script setup lang="ts">
const handleSubmit = (suggestion: any) => {
  console.log("New suggestion:", suggestion);
  // TODO: Implement GraphQL mutation
  // Show success message
  // Redirect to homepage
};
</script>
```

---

### PHASE 5: Polish & Deploy

**TASK 5.1: Add Loading & Error States**

- Skeleton loaders for cards
- Error boundaries
- Retry mechanisms
- Toast notifications (optional)

**TASK 5.2: Accessibility Audit**

- Run axe DevTools
- Test keyboard navigation
- Add ARIA labels
- Test screen reader
- Check color contrast
- Add focus indicators

**TASK 5.3: Responsive Testing**

- Mobile (320px-767px)
- Tablet (768px-1023px)
- Desktop (1024px+)

**TASK 5.4: Performance Optimization**

- Lazy load components
- Image optimization
- Code splitting
- Remove unused CSS

**TASK 5.5: Deploy Backend (Railway)**

```bash
# Install Railway CLI
npm i -g @railway/cli

# Login
railway login

# Initialize project (from backend directory)
cd apero-tracker-backend
railway init

# Link to project
railway link

# Add environment variables via dashboard or CLI
railway variables set STATAMIC_LICENSE_KEY=your_key
railway variables set APP_KEY=your_key
railway variables set FRONTEND_URL=https://your-frontend.vercel.app

# Deploy (Railway automatically detects Dockerfile from Sail)
railway up

# Note: Railway will use your Sail configuration
# It understands docker-compose.yml and will build from it
```

**TASK 5.6: Deploy Frontend (Vercel)**

```bash
# Install Vercel CLI
npm i -g vercel

# Login
vercel login

# Deploy
vercel --prod

# Add environment variables in Vercel dashboard
NUXT_PUBLIC_API_URL=https://your-backend.railway.app
NUXT_PUBLIC_GRAPHQL_ENDPOINT=https://your-backend.railway.app/graphql
```

**TASK 5.7: Final Testing**

- Test all features on production URLs
- Check CORS configuration
- Verify REST API endpoint (or GraphQL if using Pro)
- Test voting functionality with custom endpoint
- Check mobile responsiveness
- Verify dark mode
- Test with free edition limitations (single user)

---

## 🎨 Design Tokens (For Consistency)

```css
/* assets/css/main.css */
@tailwind base;
@tailwind components;
@tailwind utilities;

@layer base {
  html {
    @apply scroll-smooth;
  }

  body {
    @apply antialiased;
  }
}

@layer components {
  .btn-primary {
    @apply px-6 py-3 bg-gradient-to-r from-primary-500 to-secondary-500 text-white font-semibold rounded-lg hover:from-primary-600 hover:to-secondary-600 transition-all duration-300 transform hover:scale-105 active:scale-95 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2;
  }

  .card {
    @apply bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-xl transition-all duration-300;
  }

  .badge {
    @apply inline-block px-3 py-1 rounded-full text-xs font-semibold;
  }
}

@layer utilities {
  .text-gradient {
    @apply bg-gradient-to-r from-primary-500 to-secondary-500 bg-clip-text text-transparent;
  }
}

/* Accessibility */
@media (prefers-reduced-motion: reduce) {
  *,
  *::before,
  *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
}
```

---

## 📖 README Content

Create a compelling README.md for the frontend repo:

```markdown
# 🍻 Apéro Tracker

> Because Friday apéros deserve proper democracy

A fun, interactive voting app for weekly team apéro suggestions. Built with Laravel 12 + Statamic 5 (backend) and Nuxt 4.2.1 (frontend) to showcase modern full-stack development.

## 🎯 Why This Project?

I built this as a showcase project for my application. After reading about their weekly apéros (where 1 hour counts as work time!), I thought: "This needs an app!"

## 🚀 Tech Stack

**Backend:**

- Laravel 12
- Statamic 5 CMS (Free Edition)
- REST API (GraphQL available with Pro)
- Custom voting endpoint

**Frontend:**

- Nuxt 4.2.1
- Tailwind CSS 4
- VueUse Motion
- GSAP animations
- Canvas Confetti

## ✨ Features

- 🗳️ Vote for your favorite apéro ideas
- 🎨 Beautiful dark mode
- ♿ Accessibility-first (WCAG AA)
- 📱 Fully responsive
- 🎊 Fun animations & confetti
- 🔥 Real-time vote counts
- 😄 Playful copy with personality

## 🛠️ Local Development

[Installation instructions...]

## 🎨 Design Decisions

- **Flat-file CMS:** Statamic for easy content management
- **GraphQL:** Clean API interface
- **Dark mode:** Because developers
- **Accessibility:** Keyboard navigation, screen reader support, reduced motion
- **Fun copy:** Matches a playful culture

## 📝 What I Learned

- Statamic's elegant content modeling (free vs Pro features)
- Working with Statamic REST API and custom endpoints
- Nuxt 4 composables architecture
- Laravel + Statamic integration patterns
- Animation performance optimization
- Swiss humor translation 😄

## 💡 Technical Notes

**Why REST API instead of GraphQL?**

- Statamic free edition doesn't include GraphQL
- REST API is sufficient for this project's needs
- Custom Laravel endpoints handle mutations (voting)
- Can upgrade to Pro + GraphQL anytime for $275

---

Made with ❤️ (and too much coffee) by [Your Name]
```

---

_Questions? Issues? Found a bug? Open an issue or PR!_
