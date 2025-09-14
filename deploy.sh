#!/bin/bash

# Laravel + React Full-Stack Deployment Script
# This script deploys the application using Docker Hub images

set -e

echo "🚀 Laravel + React Full-Stack Application Deployment"
echo "=================================================="

# Color codes for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_header() {
    echo -e "${BLUE}$1${NC}"
}

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    print_error "Docker is not installed. Please install Docker first."
    exit 1
fi

# Check if Docker Compose is installed
if ! command -v docker-compose &> /dev/null; then
    print_error "Docker Compose is not installed. Please install Docker Compose first."
    exit 1
fi

print_header "📋 Pre-deployment Checklist"
print_status "✅ Docker is installed"
print_status "✅ Docker Compose is available"

# Ask user for deployment type
print_header "🔧 Deployment Options"
echo "1) Development deployment (with live reload)"
echo "2) Production deployment (optimized images from Docker Hub)"
echo ""
read -p "Select deployment type (1 or 2): " DEPLOYMENT_TYPE

if [ "$DEPLOYMENT_TYPE" = "1" ]; then
    COMPOSE_FILE="docker-compose.yml"
    print_status "Selected: Development deployment"
elif [ "$DEPLOYMENT_TYPE" = "2" ]; then
    COMPOSE_FILE="docker-compose.prod.yml"
    print_status "Selected: Production deployment"
else
    print_error "Invalid selection. Please run the script again."
    exit 1
fi

# Check if compose file exists
if [ ! -f "$COMPOSE_FILE" ]; then
    print_error "Compose file $COMPOSE_FILE not found!"
    exit 1
fi

print_header "🐳 Pulling Latest Images"
docker-compose -f "$COMPOSE_FILE" pull

print_header "🏗️  Starting Application Stack"
docker-compose -f "$COMPOSE_FILE" up -d

print_status "Waiting for services to start..."
sleep 10

print_header "🗄️  Database Setup"
if [ "$DEPLOYMENT_TYPE" = "1" ]; then
    print_status "Running database migrations..."
    docker-compose -f "$COMPOSE_FILE" exec app php artisan migrate --force
    
    print_status "Seeding database with sample data..."
    docker-compose -f "$COMPOSE_FILE" exec app php artisan db:seed --force
else
    print_status "Running database migrations..."
    docker-compose -f "$COMPOSE_FILE" exec laravel-api php artisan migrate --force
    
    print_status "Seeding database with sample data..."
    docker-compose -f "$COMPOSE_FILE" exec laravel-api php artisan db:seed --force
fi

print_header "🔍 Deployment Verification"
print_status "Checking container status..."
docker-compose -f "$COMPOSE_FILE" ps

echo ""
print_header "🎉 Deployment Complete!"
echo ""
print_status "Your application is now running at:"
echo ""
echo "📱 React Frontend:    http://localhost:3000"
echo "🔗 Laravel API:       http://localhost:8080"
echo "🔗 API Health Check:  http://localhost:8080/api/health"
echo "🗄️  pgAdmin:          http://localhost:8081"
echo "   Login: admin@example.com"
echo "   Password: admin123"
echo ""

print_header "📊 Service Status"
docker-compose -f "$COMPOSE_FILE" ps

print_header "🛠️  Useful Commands"
echo ""
echo "View logs:           docker-compose -f $COMPOSE_FILE logs [service]"
echo "Stop application:    docker-compose -f $COMPOSE_FILE down"
echo "Restart service:     docker-compose -f $COMPOSE_FILE restart [service]"
echo "Access Laravel:      docker-compose -f $COMPOSE_FILE exec app bash"
echo "Access Database:     docker-compose -f $COMPOSE_FILE exec postgres psql -U laravel -d laravel"
echo ""

# Test API health
print_status "Testing API connectivity..."
sleep 5
if curl -f http://localhost:8080/api/health > /dev/null 2>&1; then
    print_status "✅ API is responding correctly"
else
    print_warning "⚠️  API might still be starting up. Please wait a moment and test manually."
fi

print_header "🎊 Setup Complete!"
print_status "Your Laravel + React application is ready to use!"
echo ""
