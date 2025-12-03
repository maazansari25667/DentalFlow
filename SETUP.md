# Setup Instructions for Wavenet Care

## 📋 Prerequisites

### System Requirements
- **Windows/Mac/Linux** with package manager
- **PHP 8.2+** (Check: `php -v`)
- **Composer** (Check: `composer -v`)
- **Node.js 18+** (Check: `node -v`)
- **npm 9+** (Check: `npm -v`)
- **MySQL 8.0+** or SQLite (Check: `mysql -v`)

### Installation Links
- [PHP](https://www.php.net/downloads)
- [Composer](https://getcomposer.org/download/)
- [Node.js](https://nodejs.org/)
- [MySQL](https://dev.mysql.com/downloads/mysql/)

## 🚀 Quick Setup

### 1. Backend Setup (Laravel API)

```bash
# Navigate to backend
cd wavenet-care-api

# Install PHP dependencies
composer install

# Create environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database (edit .env file)
# Set: DB_DATABASE=wavenetcare, DB_USERNAME=root, DB_PASSWORD=your_password

# Run database migrations
php artisan migrate

# Start the server
php artisan serve
```

**Backend will be available at**: `http://localhost:8000`

### 2. Frontend Setup (Next.js Admin)

```bash
# Navigate to frontend
cd wavenet-care-admin

# Install Node dependencies
npm install

# Create environment file
cp .env.example .env.local

# Update .env.local with backend URL
# NEXT_PUBLIC_API_URL=http://localhost:8000/api

# Start development server
npm run dev
```

**Frontend will be available at**: `http://localhost:3000`

## 🔐 Login Credentials (Development)

```
Email: benjamin@wavenetcare.com
Password: dental2024

OR

Email: admin@wavenetcare.com
Password: dental2024
```

## 🗄️ Database Setup

### Option 1: MySQL

```bash
# Create database
mysql -u root -p -e "CREATE DATABASE wavenetcare;"

# In .env file, set:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=wavenetcare
# DB_USERNAME=root
# DB_PASSWORD=your_password
```

### Option 2: SQLite (Easier for Development)

```bash
# In .env file, set:
# DB_CONNECTION=sqlite
# DB_DATABASE=database/database.sqlite

# Create the file
touch database/database.sqlite

# Run migrations
php artisan migrate
```

## 📁 Project Structure After Setup

```
wavenetcare-full-scratch/
├── wavenet-care-api/
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   ├── .env              ← Create this
│   ├── composer.json
│   └── artisan
│
├── wavenet-care-admin/
│   ├── src/
│   ├── public/
│   ├── node_modules/     ← Created after npm install
│   ├── .env.local        ← Create this
│   ├── package.json
│   └── next.config.ts
│
├── README.md
├── DEVELOPMENT.md
└── .gitignore
```

## ✅ Verification Checklist

After setup, verify:

- [ ] Backend server running: `http://localhost:8000`
- [ ] Frontend running: `http://localhost:3000`
- [ ] Database tables created (check via MySQL or SQLite)
- [ ] Can login with provided credentials
- [ ] No console errors in browser DevTools
- [ ] No errors in Laravel logs (`storage/logs/laravel.log`)

## 🔧 Configuration Files

### Backend Configuration (.env)

Located in: `wavenet-care-api/.env`

```env
APP_NAME=WavenetCare
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wavenetcare
DB_USERNAME=root
DB_PASSWORD=maaz

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
```

### Frontend Configuration (.env.local)

Located in: `wavenet-care-admin/.env.local`

```env
NEXT_PUBLIC_API_URL=http://localhost:8000/api
NEXT_PUBLIC_APP_NAME=WavenetCare
```

## 📚 Common Commands

### Backend (Laravel)

```bash
cd wavenet-care-api

# Migrations
php artisan migrate              # Run all migrations
php artisan migrate:rollback     # Rollback last batch
php artisan migrate:refresh      # Reset and re-run migrations

# Models & Controllers
php artisan make:model Patient -m  # Create model with migration
php artisan make:controller PatientController -r  # Resource controller

# Database
php artisan db:seed              # Run seeders
php artisan tinker               # Interactive shell

# Cache & Config
php artisan cache:clear
php artisan config:cache
php artisan route:list           # Show all routes

# Server
php artisan serve                # Start development server
php artisan serve --port=8001    # Custom port
```

### Frontend (Next.js)

```bash
cd wavenet-care-admin

# Development
npm run dev                       # Start dev server
npm run dev -- -p 3001          # Custom port

# Build & Production
npm run build                    # Create production build
npm start                        # Start production server

# Linting & Formatting
npm run lint                     # Check code style
npm run lint -- --fix           # Auto-fix style issues

# Package Management
npm install                      # Install dependencies
npm update                       # Update dependencies
npm audit                        # Check for vulnerabilities
```

## 🐛 Troubleshooting

### Backend Issues

**Error: "Connection refused" on port 8000**
```bash
# Make sure server is running
php artisan serve

# Or use different port
php artisan serve --port=8001
```

**Error: "SQLSTATE[HY000]: General error"**
```bash
# Reset database
php artisan migrate:refresh

# Check database credentials in .env
```

**Error: "Class not found"**
```bash
# Regenerate autoloader
composer dump-autoload
```

### Frontend Issues

**Error: "Cannot find module"**
```bash
# Reinstall dependencies
rm -rf node_modules package-lock.json
npm install
```

**Error: "EADDRINUSE: address already in use"**
```bash
# Kill process on port 3000
# Windows:
netstat -ano | findstr :3000
taskkill /PID <PID> /F

# Mac/Linux:
lsof -ti:3000 | xargs kill -9
```

**Error: "API not responding"**
```bash
# Check if backend is running on port 8000
# Verify NEXT_PUBLIC_API_URL in .env.local
# Check CORS configuration in Laravel
```

## 📞 Support

Need help? Check:
1. DEVELOPMENT.md for detailed guides
2. README.md for project overview
3. Laravel logs: `wavenet-care-api/storage/logs/laravel.log`
4. Browser console (F12) for frontend errors

---

**Happy Developing!** 🎉
