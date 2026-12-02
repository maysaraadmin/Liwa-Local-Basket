# Makefile for Liwa Local Basket - Local Development Tasks
# Open source, works on Linux/macOS/WSL

.PHONY: help install test lint security build clean migrate seed serve queue dev

# Default target
help:
	@echo "Liwa Local Basket - Development Commands"
	@echo ""
	@echo "Setup:"
	@echo "  install       - Install all dependencies (Composer + npm)"
	@echo "  setup         - Full project setup (install + env + migrate + seed + build)"
	@echo ""
	@echo "Development:"
	@echo "  dev           - Start all dev servers (Laravel + Vite)"
	@echo "  serve         - Start Laravel server only"
	@echo "  queue         - Start queue worker"
	@echo "  vite          - Start Vite dev server"
	@echo ""
	@echo "Database:"
	@echo "  migrate       - Run migrations"
	@echo "  migrate:fresh - Fresh migrate with seed"
	@echo "  seed          - Run seeders"
	@echo ""
	@echo "Testing & Quality:"
	@echo "  test          - Run all tests"
	@echo "  test:unit     - Run unit tests only"
	@echo "  test:feature  - Run feature tests only"
	@echo "  lint          - Run Pint + PHPStan"
	@echo "  lint:php      - Run Pint only"
	@echo "  lint:stan     - Run PHPStan only"
	@echo "  security      - Run Composer + npm audit"
	@echo ""
	@echo "Build:"
	@echo "  build         - Build frontend assets for production"
	@echo ""
	@echo "Maintenance:"
	@echo "  clean         - Clear all caches and build artifacts"
	@echo "  cache:clear   - Clear Laravel caches"

# Setup
install:
	composer install --prefer-dist --no-progress --no-interaction
	npm ci

setup: install
	cp -n .env.example .env || true
	php artisan key:generate
	php artisan migrate --force --seed
	npm run build

# Development
dev:
	concurrently "php artisan serve" "npm run dev"

serve:
	php artisan serve

queue:
	php artisan queue:work --tries=3 --backoff=5

vite:
	npm run dev

# Database
migrate:
	php artisan migrate --force

migrate:fresh:
	php artisan migrate:fresh --force --seed

seed:
	php artisan db:seed --force

# Testing
test:
	php artisan test

test:unit:
	php artisan test --testsuite=Unit

test:feature:
	php artisan test --testsuite=Feature

# Linting
lint: lint:php lint:stan

lint:php:
	./vendor/bin/pint --test

lint:stan:
	./vendor/bin/phpstan analyse --memory-limit=256M

lint:fix:
	./vendor/bin/pint

# Security
security:
	composer audit --no-dev --format=plain
	npm audit --audit-level=high

# Build
build:
	npm run build

# Maintenance
clean:
	php artisan cache:clear
	php artisan config:clear
	php artisan route:clear
	php artisan view:clear
	rm -rf public/build
	rm -rf node_modules
	rm -rf vendor

cache:clear:
	php artisan cache:clear
	php artisan config:clear
	php artisan route:clear
	php artisan view:clear
	php artisan optimize:clear