#!/bin/bash

echo "🚀 E-commerce Data Generator Setup"
echo "=================================="

# Check if PostgreSQL is running
if ! command -v psql &> /dev/null; then
    echo "❌ PostgreSQL is not installed. Please install PostgreSQL first."
    exit 1
fi

# Install PHP dependencies
echo "📦 Installing PHP dependencies..."
composer install

# Copy environment file
if [ ! -f .env ]; then
    echo "📝 Creating environment file..."
    cp .env.example .env
    php artisan key:generate
fi

# Database setup
echo "🗄️  Setting up database..."
read -p "Enter PostgreSQL username (default: postgres): " DB_USERNAME
DB_USERNAME=${DB_USERNAME:-postgres}

read -s -p "Enter PostgreSQL password: " DB_PASSWORD
echo

read -p "Enter database name (default: ecommerce_data): " DB_NAME
DB_NAME=${DB_NAME:-ecommerce_data}

# Update .env file
sed -i.bak "s/DB_CONNECTION=sqlite/DB_CONNECTION=pgsql/" .env
sed -i.bak "s/# DB_HOST=127.0.0.1/DB_HOST=127.0.0.1/" .env
sed -i.bak "s/# DB_PORT=3306/DB_PORT=5432/" .env
sed -i.bak "s/# DB_DATABASE=laravel/DB_DATABASE=$DB_NAME/" .env
sed -i.bak "s/# DB_USERNAME=root/DB_USERNAME=$DB_USERNAME/" .env
sed -i.bak "s/# DB_PASSWORD=/DB_PASSWORD=$DB_PASSWORD/" .env

# Create database
echo "🏗️  Creating database..."
PGPASSWORD=$DB_PASSWORD createdb -h localhost -U $DB_USERNAME $DB_NAME 2>/dev/null || echo "Database might already exist"

# Run migrations
echo "🔄 Running migrations..."
php artisan migrate

echo "✅ Setup completed successfully!"
echo ""
echo "🎯 Next steps:"
echo "1. Start the development server: php artisan serve"
echo "2. Visit: http://localhost:8000"
echo "3. Generate data using one of these commands:"
echo "   - php artisan ecommerce:generate-data --scale=small"
echo "   - php artisan ecommerce:generate-data --scale=medium"
echo "   - php artisan ecommerce:generate-data --scale=large"
echo "   - php artisan ecommerce:generate-data --scale=massive"
echo ""
echo "📊 Monitor progress at: http://localhost:8000"