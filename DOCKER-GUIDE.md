# Docker Guide - Apéro Tracker

Complete guide to Docker setup, usage, and management for the Apéro Tracker application.

---

## Table of Contents

1. [Overview](#overview)
2. [What Was Done](#what-was-done)
3. [Why Docker](#why-docker)
4. [Architecture](#architecture)
5. [Essential Commands](#essential-commands)
6. [Developer Commands](#developer-commands)
7. [Power User Commands](#power-user-commands)
8. [Debugging & Troubleshooting](#debugging--troubleshooting)
9. [Alternative Approaches](#alternative-approaches)
10. [Common Scenarios](#common-scenarios)

---

## Overview

This project uses **Laravel Sail**, which is Laravel's official Docker development environment. Sail provides a simple command-line interface for interacting with Docker containers without requiring extensive Docker knowledge.

**Quick Reference:**
- All commands use `./vendor/bin/sail` (aliased as `sail` in examples)
- Backend (Laravel + Statamic): Port 80
- Frontend (Nuxt 4): Port 3000
- Database (MySQL 8.0): Port 3306
- Redis: Port 6379

---

## What Was Done

### 1. Docker Compose Configuration

Created `compose.yml` (formerly `docker-compose.yml`) defining 4 services:

```yaml
services:
  laravel.test:    # Backend (PHP 8.3, Laravel 12, Statamic 5)
  nuxt:            # Frontend (Node 20, Nuxt 4)
  mysql:           # Database (MySQL 8.0)
  redis:           # Cache layer (Redis)
```

### 2. Service Networking

All services communicate on a private Docker network:
- Services can reference each other by service name (e.g., `laravel.test`, `mysql`)
- External access via port mappings (80, 3000, 3306, 6379)

### 3. Dual Endpoint Configuration

**Critical for SSR:** The Nuxt frontend needs different URLs depending on where code runs:

**Browser (client-side):**
```bash
http://localhost/graphql  # Browser can't resolve Docker service names
```

**Server-side (SSR in Nuxt container):**
```bash
http://laravel.test/graphql  # Docker internal networking
```

**Implementation:**
```yaml
# compose.yml
nuxt:
  environment:
    # Public URLs (for browser)
    - NUXT_PUBLIC_API_URL=http://localhost
    - NUXT_PUBLIC_GRAPHQL_ENDPOINT=http://localhost/graphql
    # Server URLs (for SSR - Docker internal)
    - NUXT_SERVER_API_URL=http://laravel.test
    - NUXT_SERVER_GRAPHQL_ENDPOINT=http://laravel.test/graphql
```

### 4. Hot Reload Configuration

Enabled file watching for development:
- **Nuxt:** `CHOKIDAR_USEPOLLING=true` (file system polling for Docker volumes)
- **Backend:** PHP files auto-reload via `artisan serve`

### 5. Volume Mounts

Bind-mounted project directories into containers:
```yaml
laravel.test:
  volumes:
    - './apero-tracker-backend:/var/www/html'  # Backend code

nuxt:
  volumes:
    - './apero-tracker-frontend:/app'  # Frontend code
    - '/app/node_modules'  # Prevent overwriting node_modules
```

---

## Why Docker

### Benefits Realized

1. **Environment Consistency**
   - Every developer gets identical PHP 8.3, Node 20, MySQL 8.0 environment
   - No "works on my machine" issues
   - Eliminates manual installation of PHP, Composer, Node, MySQL

2. **Isolation**
   - Project dependencies don't pollute host system
   - Multiple projects can run different PHP/Node versions simultaneously
   - Easy cleanup (just delete containers)

3. **Quick Onboarding**
   - New developers: `sail up -d` → fully working environment in minutes
   - No lengthy setup guides or version conflicts

4. **Service Integration**
   - Pre-configured MySQL, Redis without manual setup
   - Services automatically networked and communicating

5. **Production Parity**
   - Development environment mirrors production architecture
   - Catch environment-specific bugs early

### Trade-offs Accepted

1. **Performance Overhead**
   - File I/O slower on macOS/Windows (mitigated with polling)
   - Slightly increased memory usage

2. **Learning Curve**
   - Developers need basic Docker concepts
   - Debugging requires understanding container lifecycle

3. **Disk Space**
   - Docker images consume ~2-3GB
   - Multiple projects multiply disk usage

---

## Architecture

### Container Details

#### 1. laravel.test (Backend)

```yaml
Build: Dockerfile in apero-tracker-backend/
Base: sail-8.3/app (Ubuntu 22.04 + PHP 8.3)
Exposed Ports: 80 (HTTP)
Internal Services:
  - PHP 8.3-FPM
  - Nginx web server
  - Composer 2.x
  - Node.js 20 (for asset compilation if needed)
```

**Entry Point:** Runs `php artisan serve --host=0.0.0.0 --port=80`

#### 2. nuxt (Frontend)

```yaml
Build: Dockerfile in apero-tracker-frontend/
Base: node:20-alpine
Exposed Ports: 3000 (HTTP)
Command: npm run dev -- --host
```

**Hot Reload:** File changes trigger automatic rebuild

#### 3. mysql (Database)

```yaml
Image: mysql/mysql-server:8.0
Exposed Ports: 3306
Credentials:
  - User: sail
  - Password: password
  - Database: apero_tracker
```

**Data Persistence:** Named volume `sail-mysql` preserves data across restarts

#### 4. redis (Cache)

```yaml
Image: redis:alpine
Exposed Ports: 6379
Command: redis-server --save 20 1 --loglevel warning
```

**Purpose:** Session storage, cache layer for Statamic

### Network Flow

```
Browser
  ↓
  ├─→ localhost:80 → laravel.test (Backend GraphQL API)
  └─→ localhost:3000 → nuxt (Frontend SSR + Client)

Nuxt Container (SSR)
  ↓
  └─→ laravel.test:80 → Backend (internal Docker network)

laravel.test
  ↓
  ├─→ mysql:3306 (database queries)
  └─→ redis:6379 (cache)
```

---

## Essential Commands

### Starting & Stopping

```bash
# Start all containers (detached mode)
sail up -d

# Stop all containers (keeps data)
sail down

# Stop and remove volumes (deletes database!)
sail down -v

# Restart all containers
sail restart

# Restart specific service
sail restart laravel.test
```

### Checking Status

```bash
# List running containers
sail ps

# View logs (all services)
sail logs

# View logs (specific service, follow mode)
sail logs -f laravel.test
sail logs -f nuxt

# View last 50 lines
sail logs --tail=50
```

### Accessing Services

```bash
# Access backend container shell
sail shell

# Access Nuxt container shell
docker compose exec nuxt sh

# Access MySQL CLI
sail mysql

# Access Redis CLI
sail redis
```

---

## Developer Commands

### Backend Development

```bash
# Run Artisan commands
sail artisan migrate
sail artisan db:seed
sail artisan statamic:stache:clear
sail artisan cache:clear
sail artisan config:clear

# Run Composer commands
sail composer install
sail composer require vendor/package
sail composer update

# Run tests
sail test
sail test --filter TestName

# View backend logs
sail logs -f laravel.test

# Access Laravel Tinker (REPL)
sail tinker
```

### Frontend Development

```bash
# Install npm packages
docker compose exec nuxt npm install

# Add new package
docker compose exec nuxt npm install package-name

# Run npm scripts
docker compose exec nuxt npm run build
docker compose exec nuxt npm run lint

# Access Nuxt container
docker compose exec nuxt sh

# View frontend logs
sail logs -f nuxt

# Restart Nuxt with fresh dependencies
sail down
sail up -d
```

### Database Management

```bash
# Run migrations
sail artisan migrate

# Rollback last migration
sail artisan migrate:rollback

# Fresh database (delete all + re-migrate)
sail artisan migrate:fresh

# Seed database
sail artisan db:seed
sail artisan db:seed --class=AperoSeeder

# Database + seed in one command
sail artisan migrate:fresh --seed

# Access MySQL CLI
sail mysql

# Export database
sail mysql apero_tracker > backup.sql

# Import database
sail mysql apero_tracker < backup.sql
```

### File-Based Content (Statamic)

```bash
# Clear Statamic's file cache
sail artisan statamic:stache:clear

# Delete all apero entries (file-based)
sail shell
rm -f content/collections/apero_suggestions/*.md
exit

# Re-seed after clearing
sail artisan db:seed --class=AperoSeeder
```

---

## Power User Commands

### Container Management

```bash
# View resource usage
docker stats

# Inspect container details
docker compose ps -a
docker inspect <container_id>

# View container processes
docker compose top

# Remove stopped containers
docker compose rm

# Rebuild containers (after Dockerfile changes)
sail build --no-cache
sail up -d

# Rebuild specific service
docker compose build --no-cache laravel.test
sail up -d
```

### Network Debugging

```bash
# Test backend from host
curl http://localhost/graphql -X POST \
  -H "Content-Type: application/json" \
  -d '{"query":"{ entries(collection:\"apero_suggestions\") { data { id title } } }"}'

# Test backend from Nuxt container
docker compose exec nuxt sh
wget -qO- http://laravel.test/graphql

# Check DNS resolution
docker compose exec nuxt nslookup laravel.test

# View network details
docker network inspect apero-tracker-backend_sail
```

### Performance Analysis

```bash
# Backend execution time
sail artisan route:list  # View all routes
sail artisan telescope:install  # Install debugging tool

# Frontend build analysis
docker compose exec nuxt npm run analyze

# Database query performance
sail mysql
SHOW FULL PROCESSLIST;
EXPLAIN SELECT * FROM entries;
```

### Log Management

```bash
# Follow multiple logs simultaneously
sail logs -f laravel.test nuxt

# Export logs to file
sail logs > docker-logs.txt

# Clear Laravel logs
sail shell
> /var/www/html/storage/logs/laravel.log
exit

# View Nginx error logs
sail shell
tail -f /var/log/nginx/error.log
```

### Advanced Debugging

```bash
# Debug backend with Xdebug
sail debug artisan migrate

# Profile Nuxt startup
docker compose exec nuxt node --inspect index.js

# Monitor file changes
docker compose exec nuxt npm run dev -- --debug

# Check environment variables
sail shell
printenv | grep STATAMIC
exit

docker compose exec nuxt sh
printenv | grep NUXT
```

### Volume Management

```bash
# List all volumes
docker volume ls

# Inspect volume
docker volume inspect sail-mysql

# Remove unused volumes
docker volume prune

# Backup MySQL volume
docker run --rm \
  -v sail-mysql:/data \
  -v $(pwd):/backup \
  ubuntu tar czf /backup/mysql-backup.tar.gz -C /data .

# Restore MySQL volume
docker run --rm \
  -v sail-mysql:/data \
  -v $(pwd):/backup \
  ubuntu tar xzf /backup/mysql-backup.tar.gz -C /data
```

---

## Debugging & Troubleshooting

### Common Issues

#### 1. Containers Won't Start

```bash
# Check if ports are already in use
lsof -i :80
lsof -i :3000
lsof -i :3306

# Kill process using port
kill -9 <PID>

# Check Docker daemon
docker info

# View detailed startup logs
sail up  # Without -d to see output
```

#### 2. "Connection Refused" Errors

```bash
# Verify container is running
sail ps

# Check if service is listening
docker compose exec laravel.test netstat -tulpn | grep 80

# Test connectivity from host
curl http://localhost/graphql

# Test connectivity between containers
docker compose exec nuxt wget -O- http://laravel.test/graphql
```

#### 3. File Permissions Issues

```bash
# Fix ownership (Laravel)
sail shell
chown -R sail:sail /var/www/html/storage
chown -R sail:sail /var/www/html/bootstrap/cache
chmod -R 755 /var/www/html/storage
exit

# Fix from host (if sail user matches host user)
sudo chown -R $USER:$USER apero-tracker-backend/storage
```

#### 4. Changes Not Reflecting

```bash
# Clear all caches
sail artisan config:clear
sail artisan cache:clear
sail artisan view:clear
sail artisan statamic:stache:clear

# Restart containers
sail restart

# Rebuild (if Dockerfile changed)
sail build --no-cache
sail up -d
```

#### 5. Database Connection Failed

```bash
# Check MySQL is running
sail ps

# Verify credentials in .env
sail shell
cat .env | grep DB_
exit

# Test connection from backend
sail tinker
DB::connection()->getPdo();

# Check MySQL logs
sail logs mysql
```

#### 6. Frontend SSR Shows Empty Data

```bash
# Check environment variables
docker compose exec nuxt sh
echo $NUXT_SERVER_GRAPHQL_ENDPOINT  # Should be http://laravel.test/graphql
exit

# Test backend from Nuxt container
docker compose exec nuxt wget -O- http://laravel.test/graphql

# Check backend logs during SSR request
sail logs -f laravel.test
# Then refresh frontend page
```

#### 7. GraphQL Mutations Failing

```bash
# Check mutation is registered
sail shell
cat config/statamic/graphql.php | grep mutations
exit

# Test mutation directly
curl http://localhost/graphql -X POST \
  -H "Content-Type: application/json" \
  -d '{"query":"mutation { voteForApero(id: \"some-id\") }"}'

# Check Laravel logs
sail logs laravel.test | grep -i error
```

### Diagnostic Commands

```bash
# Full health check
sail ps                        # Are containers running?
curl http://localhost          # Backend responding?
curl http://localhost:3000     # Frontend responding?
sail mysql -e "SHOW DATABASES" # Database accessible?
sail redis PING                # Redis working?

# System resource check
docker stats                   # CPU/Memory usage
df -h                          # Disk space
docker system df               # Docker disk usage

# Network diagnostics
docker network ls              # List networks
docker network inspect apero-tracker-backend_sail
```

---

## Alternative Approaches

### What Could Have Been Done Differently

#### 1. Custom Docker Compose (No Sail)

**Pros:**
- Full control over configuration
- Smaller image sizes (no Sail overhead)
- Better for production deployment

**Cons:**
- More complex setup
- Need to maintain Dockerfiles manually
- Lose Sail's convenience commands

**When to Consider:**
- Production deployment
- Microservices architecture
- Custom base images needed

#### 2. DDEV or Lando

**Pros:**
- More generic (not Laravel-specific)
- Better cross-platform performance
- Built-in tooling for Statamic

**Cons:**
- Additional abstraction layer
- Less Laravel ecosystem integration
- Steeper learning curve

#### 3. Native Installation

**Pros:**
- Better file system performance
- Simpler debugging
- Lower memory usage

**Cons:**
- Environment inconsistencies
- Difficult onboarding
- Version conflicts
- Manual service management

#### 4. Kubernetes (Overkill)

**Pros:**
- Production-grade orchestration
- Excellent scaling
- High availability

**Cons:**
- Massive complexity for dev environment
- Resource intensive
- Long learning curve
- Overkill for this application

### Recommended Changes for Production

**Current Setup:** Development-optimized with hot reload, debug mode, exposed ports

**Production Recommendations:**

1. **Multi-stage Dockerfiles**
   ```dockerfile
   # Builder stage (dependencies)
   FROM node:20 AS builder
   COPY . /app
   RUN npm ci && npm run build

   # Production stage (minimal runtime)
   FROM node:20-alpine
   COPY --from=builder /app/.output /app/.output
   CMD ["node", "/app/.output/server/index.mjs"]
   ```

2. **Separate compose files**
   - `compose.yml` (development)
   - `compose.prod.yml` (production overrides)

3. **Nginx reverse proxy**
   - Add nginx container
   - Handle SSL termination
   - Route traffic to backend/frontend

4. **Secrets management**
   - Use Docker secrets or environment files
   - Don't commit `.env` to version control

5. **Health checks**
   ```yaml
   healthcheck:
     test: ["CMD", "curl", "-f", "http://localhost/health"]
     interval: 30s
     timeout: 10s
     retries: 3
   ```

6. **Resource limits**
   ```yaml
   deploy:
     resources:
       limits:
         cpus: '1'
         memory: 512M
   ```

---

## Common Scenarios

### Scenario 1: Fresh Start (New Developer)

```bash
# Clone repository
git clone <repo-url>
cd apero-tracker-backend

# Copy environment file
cp .env.example .env

# Start containers
sail up -d

# Install dependencies
sail composer install
cd ../apero-tracker-frontend
docker compose exec nuxt npm install

# Generate app key
sail artisan key:generate

# Enable Statamic Pro
sail artisan statamic:pro:enable

# Run migrations and seed
sail artisan migrate:fresh --seed

# Access application
# Backend: http://localhost
# Frontend: http://localhost:3000
```

### Scenario 2: Adding New Feature

```bash
# Create feature branch
git checkout -b feature/new-feature

# Start containers if not running
sail up -d

# Make changes to code
# (Files auto-reload in containers)

# Test changes
curl http://localhost:3000

# If adding dependencies:
sail composer require vendor/package
docker compose exec nuxt npm install new-package

# If database changes:
sail artisan make:migration create_something
sail artisan migrate

# Clear caches if needed
sail artisan statamic:stache:clear

# Commit and push
git add .
git commit -m "Add new feature"
git push
```

### Scenario 3: Debugging Production Issue Locally

```bash
# Pull latest code
git pull origin main

# Rebuild containers (in case of Dockerfile changes)
sail build --no-cache
sail up -d

# Import production database backup
sail mysql apero_tracker < production-backup.sql

# Clear all caches
sail artisan cache:clear
sail artisan config:clear
sail artisan statamic:stache:clear

# Enable debug mode temporarily
sail shell
echo "APP_DEBUG=true" >> .env
exit

# Reproduce issue while watching logs
sail logs -f laravel.test nuxt

# Check Laravel logs
sail shell
tail -f storage/logs/laravel.log
```

### Scenario 4: Performance Optimization

```bash
# Profile database queries
sail artisan telescope:install
sail artisan migrate

# Visit http://localhost/telescope to see queries

# Optimize Statamic cache
sail artisan statamic:static:clear
sail artisan statamic:stache:warm

# Profile frontend bundle
docker compose exec nuxt npm run build -- --analyze

# Check container resource usage
docker stats
```

### Scenario 5: Cleaning Up

```bash
# Stop containers (keeps data)
sail down

# Stop and remove volumes (fresh start)
sail down -v

# Remove unused Docker resources
docker system prune -a

# Remove specific images
docker images | grep apero
docker rmi <image_id>

# Free up space
docker volume prune
docker builder prune
```

### Scenario 6: Updating Dependencies

```bash
# Update Composer dependencies
sail composer update

# Update npm dependencies
docker compose exec nuxt npm update

# Update Laravel framework
sail composer update laravel/framework

# Update Statamic
sail composer update statamic/cms

# After updates, clear caches
sail artisan optimize:clear
sail artisan statamic:stache:clear

# Restart containers
sail restart
```

---

## Quick Reference Card

```bash
# Start/Stop
sail up -d              # Start all containers
sail down               # Stop containers
sail restart            # Restart all

# Backend
sail artisan <cmd>      # Run Artisan command
sail composer <cmd>     # Run Composer
sail shell              # Access container
sail mysql              # Access MySQL CLI

# Frontend
docker compose exec nuxt npm <cmd>  # Run npm
docker compose exec nuxt sh         # Access container

# Logs
sail logs -f            # Follow all logs
sail logs -f laravel.test  # Backend logs
sail logs -f nuxt       # Frontend logs

# Cache
sail artisan statamic:stache:clear  # Statamic cache
sail artisan cache:clear            # Laravel cache

# Database
sail mysql              # MySQL CLI
sail artisan migrate    # Run migrations
sail artisan db:seed    # Seed data

# Debugging
sail ps                 # Container status
docker stats            # Resource usage
curl http://localhost/graphql  # Test backend
curl http://localhost:3000     # Test frontend
```

---

## Resources

- [Laravel Sail Documentation](https://laravel.com/docs/11.x/sail)
- [Docker Compose Reference](https://docs.docker.com/compose/compose-file/)
- [Statamic + Docker Guide](https://statamic.dev/tips/docker)
- [Nuxt 3 Docker Deployment](https://nuxt.com/docs/getting-started/deployment#docker)

---

## Support

If you encounter issues not covered in this guide:

1. Check container logs: `sail logs -f`
2. Verify environment variables: `sail shell` → `printenv`
3. Test network connectivity: See "Debugging & Troubleshooting" section
4. Review recent commits for configuration changes
5. Check Docker daemon: `docker info`

**Last Updated:** 2026-01-15
