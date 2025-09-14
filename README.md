# Laravel + React Full-Stack Application

A modern full-stack web application built with Laravel API backend and React frontend, fully containerized with Docker.

## 🚀 Features

- **Laravel 12** - Modern PHP framework with API endpoints
- **React 18** - Frontend with hooks and modern JavaScript
- **PostgreSQL 15** - Reliable database with full CRUD operations
- **Redis** - Caching and session storage
- **Nginx** - Web server and reverse proxy
- **Docker** - Fully containerized application stack
- **pgAdmin** - Web-based database administration
- **Live Reload** - Hot reloading for both Laravel and React

## 🏗️ Architecture

```
┌─────────────────┐    ┌─────────────────┐
│   React App     │    │   Laravel API   │
│   (Port 3000)   │◄──►│   (Port 8080)   │
└─────────────────┘    └─────────────────┘
                              │
                              ▼
                      ┌─────────────────┐
                      │   PostgreSQL    │
                      │   (Port 5432)   │
                      └─────────────────┘
```

## 🐳 Docker Hub Images

This application is available on Docker Hub:

- **Laravel API**: `princeas100/laravel-react-api:latest`
- **React Frontend**: `princeas100/laravel-react-frontend:latest`

## 🚀 Quick Start

### Option 1: Using Docker Hub Images (Recommended)

```bash
# Clone or download the docker-compose.prod.yml file
curl -o docker-compose.yml https://raw.githubusercontent.com/your-repo/docker-compose.prod.yml

# Start the application stack
docker-compose up -d

# Run database migrations
docker-compose exec laravel-api php artisan migrate --seed
```

### Option 2: Build from Source

```bash
# Clone the repository
git clone <repository-url>
cd laravel-react-app

# Start development environment
docker-compose up -d

# Run migrations
docker-compose exec app php artisan migrate --seed
```

## 🌐 Access Points

After starting the containers, access the application at:

- **React Frontend**: http://localhost:3000
- **Laravel API**: http://localhost:8080
- **pgAdmin**: http://localhost:8081 (admin@example.com / admin123)
- **Database**: localhost:5432 (laravel / secret)

## 🎯 API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/health` | Health check |
| GET | `/api/posts` | List all posts |
| POST | `/api/posts` | Create new post |
| GET | `/api/posts/{id}` | Get specific post |
| PUT | `/api/posts/{id}` | Update post |
| DELETE | `/api/posts/{id}` | Delete post |

## 🔧 Environment Variables

### Laravel API
```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:your-app-key-here
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret
```

### React Frontend
```env
REACT_APP_API_URL=http://localhost:8080/api
```

## 📝 Development

### Laravel Development
```bash
# Access Laravel container
docker-compose exec app bash

# Run Artisan commands
php artisan migrate
php artisan make:controller YourController
php artisan tinker
```

### React Development
```bash
# Access React container
docker-compose exec react sh

# Install new packages
npm install package-name

# Run tests
npm test
```

## 🛠️ Production Deployment

The application includes production-ready Dockerfiles:

- `Dockerfile.prod` - Optimized Laravel image
- `Dockerfile.react` - Multi-stage React build with Nginx
- `docker-compose.prod.yml` - Production configuration

## 📊 Database Management

### Using pgAdmin Web Interface
1. Visit http://localhost:8081
2. Login: admin@example.com / admin123
3. Add server with connection:
   - Host: `postgres`
   - Port: `5432`
   - Database: `laravel`
   - Username: `laravel`
   - Password: `secret`

### Using Command Line
```bash
# Access database directly
docker-compose exec postgres psql -U laravel -d laravel

# View tables
\dt

# Run queries
SELECT * FROM posts;
```

## 🔐 Security Features

- CORS configured for React frontend
- Input validation on all API endpoints
- Secure headers in Nginx configuration
- Environment variable configuration
- Production-optimized builds

## 📦 Included Services

| Service | Container | Port | Description |
|---------|-----------|------|-------------|
| Laravel API | `laravel-api` | 8080 | PHP-FPM application |
| React Frontend | `react-frontend` | 3000 | React development server |
| PostgreSQL | `postgres` | 5432 | Primary database |
| Redis | `redis` | 6379 | Cache and sessions |
| pgAdmin | `pgadmin` | 8081 | Database administration |
| Nginx | `nginx` | 80 | Reverse proxy |

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 🆘 Support

If you encounter any issues:

1. Check the container logs: `docker-compose logs [service-name]`
2. Verify all containers are running: `docker-compose ps`
3. Test API health: `curl http://localhost:8080/api/health`
4. Open an issue on GitHub

## 🎉 Demo

Try the live demo: [Your deployed application URL]

---

Built with ❤️ using Laravel, React, and Docker

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
