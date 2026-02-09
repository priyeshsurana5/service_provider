#!/bin/bash
# Setup script for Service Marketplace

echo "=== Service Marketplace Setup ==="

# Install PHP dependencies
echo "Installing PHP dependencies..."
composer install

# Install JavaScript dependencies
echo "Installing JavaScript dependencies..."
npm install

# Copy environment file
echo "Setting up .env file..."
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Generate app key
echo "Generating app key..."
php artisan key:generate

# Create database and run migrations
echo "Setting up database..."
php artisan migrate --force

# Seed database with test data
echo "Seeding database..."
php artisan db:seed

# Create storage symlink
echo "Creating storage symlink..."
php artisan storage:link

# Build frontend assets
echo "Building frontend assets..."
npm run build

echo ""
echo "=== Setup Complete! ==="
echo ""
echo "Test Credentials:"
echo "Admin:     admin@example.com / password"
echo "Provider:  sarah.plumber@example.com / password"
echo "Customer:  customer@example.com / password"
echo ""
echo "Start the development server:"
echo "php artisan serve"
echo ""
echo "Then visit: http://localhost:8000"
