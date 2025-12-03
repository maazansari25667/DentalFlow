# Development Guide - Wavenet Care

## Quick Start Commands

### Terminal 1 - Backend (API Server)
```bash
cd wavenet-care-api
php artisan serve
# Runs on http://localhost:8000
```

### Terminal 2 - Frontend (Admin Dashboard)
```bash
cd wavenet-care-admin
npm run dev
# Runs on http://localhost:3000
```

## Project Setup Checklist

### Backend Setup
- [ ] Navigate to `wavenet-care-api`
- [ ] Run `composer install`
- [ ] Copy `.env.example` to `.env`
- [ ] Run `php artisan key:generate`
- [ ] Configure database in `.env` (DB_DATABASE, DB_USERNAME, DB_PASSWORD)
- [ ] Run `php artisan migrate`
- [ ] (Optional) Run `php artisan db:seed` for sample data
- [ ] Run `php artisan serve`

### Frontend Setup
- [ ] Navigate to `wavenet-care-admin`
- [ ] Run `npm install`
- [ ] Create `.env.local` with API_URL
- [ ] Run `npm run dev`

## 📐 Architecture Overview

### Backend (Laravel API)
```
Models:
  ├── User (Authentication)
  ├── Patient (Patient Records)
  ├── Doctor (Doctor Profiles)
  └── Department (Hospital Departments)

Controllers:
  ├── PatientController (CRUD operations)
  ├── DoctorController
  └── DepartmentController

Routes:
  ├── /api/patients
  ├── /api/doctors
  └── /api/departments
```

### Frontend (Next.js Admin)
```
Pages:
  ├── /dashboard (Main dashboard)
  ├── /patients (Patient management)
  ├── /doctors (Doctor management)
  ├── /appointments (Appointment scheduling)
  └── /login (Authentication)

Components:
  ├── /common (Reusable UI)
  ├── /tables (Data tables)
  ├── /charts (Analytics)
  └── /forms (Form components)

Context:
  ├── AuthContext (User authentication)
  ├── PatientContext (Patient data)
  ├── ThemeContext (Dark/Light mode)
  └── SidebarContext (Navigation)
```

## 🔌 API Integration

### Example: Fetching Patients

**Backend Route** (`wavenet-care-api/routes/api.php`):
```php
Route::get('/patients', [PatientController::class, 'index']);
```

**Frontend Hook** (`wavenet-care-admin/src/hooks/usePatients.ts`):
```typescript
const { data: patients } = useQuery({
  queryKey: ['patients'],
  queryFn: async () => {
    const res = await fetch(`${API_URL}/patients`);
    return res.json();
  }
});
```

## 🗄️ Database Connection

### Connection String
```
Host: 127.0.0.1
Port: 3306
Database: wavenetcare
User: root
Password: maaz
```

### Create Database
```bash
mysql -u root -p -e "CREATE DATABASE wavenetcare;"
```

## 📝 Adding a New Feature

### 1. Create Database Table (Backend)
```bash
cd wavenet-care-api
php artisan make:migration create_appointments_table
# Edit migration file
php artisan migrate
```

### 2. Create Model & Controller (Backend)
```bash
php artisan make:model Appointment -c
```

### 3. Add API Route (Backend)
```php
// routes/api.php
Route::apiResource('appointments', AppointmentController::class);
```

### 4. Create Frontend Components (Frontend)
```bash
cd wavenet-care-admin
# Create components in src/components/
# Create pages in src/app/
```

### 5. Add React Query Hook (Frontend)
```typescript
// src/hooks/useAppointments.ts
export function useAppointments() {
  return useQuery({
    queryKey: ['appointments'],
    queryFn: fetchAppointments
  });
}
```

## 🧪 Testing

### Backend Tests
```bash
cd wavenet-care-api
php artisan test
php artisan test --filter=TestPatientController
```

### Frontend Tests
```bash
cd wavenet-care-admin
npm test
npm test -- --watch
```

## 🐛 Debugging

### Backend Debugging
- Check Laravel logs: `storage/logs/laravel.log`
- Use `dd()` function for debugging
- Enable debug mode in `.env`: `APP_DEBUG=true`

### Frontend Debugging
- Open browser DevTools (F12)
- Check React DevTools Extension
- Review console for errors

## 📦 Deployment

### Backend Deployment (Example: Heroku)
```bash
cd wavenet-care-api
heroku create wavenetcare-api
heroku addons:create cleardb:ignite
git push heroku main
heroku run php artisan migrate
```

### Frontend Deployment (Example: Vercel)
```bash
cd wavenet-care-admin
npm install -g vercel
vercel
# Follow prompts and set NEXT_PUBLIC_API_URL
```

## 🔐 Environment Variables

### Backend (.env)
```env
APP_NAME=WavenetCare
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_KEY=

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wavenetcare
DB_USERNAME=root
DB_PASSWORD=maaz

LOG_CHANNEL=stack
LOG_LEVEL=debug
```

### Frontend (.env.local)
```env
NEXT_PUBLIC_API_URL=http://localhost:8000/api
NEXT_PUBLIC_APP_NAME=WavenetCare
```

## 🆘 Common Issues & Solutions

### Issue: "Connection refused" on API
**Solution**: Make sure Laravel server is running with `php artisan serve`

### Issue: "Cannot find module" error
**Solution**: Run `npm install` in wavenet-care-admin directory

### Issue: Database migration fails
**Solution**: 
1. Check database connection in `.env`
2. Ensure MySQL is running
3. Run `php artisan migrate:refresh` to reset

### Issue: Port 3000 already in use
**Solution**: Kill process or use: `npm run dev -- -p 3001`

### Issue: CORS errors
**Solution**: Add frontend URL to CORS config in `config/cors.php`

## 📚 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Next.js Documentation](https://nextjs.org/docs)
- [React Query Documentation](https://tanstack.com/query/latest)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [TypeScript Documentation](https://www.typescriptlang.org/docs)

## 🤝 Code Standards

### PHP Code Style
```bash
cd wavenet-care-api
./vendor/bin/pint  # Auto-fix code style
```

### JavaScript/TypeScript Style
```bash
cd wavenet-care-admin
npm run lint
npm run lint -- --fix
```

## 📞 Contact & Support

For questions or issues:
- Check the README.md file
- Review the project documentation
- Contact: support@wavenetcare.com

---

**Happy Coding!** 🚀
