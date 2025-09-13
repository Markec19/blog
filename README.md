# Blog Application

A Laravel blog application with user authentication, posts, and comments.

## Quick Start with Docker

# 1. Start containers
docker compose up -d --build

# 2. Install dependencies and set up application
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate:fresh --seed

# 3. Access the application
# Visit: http://localhost:8000