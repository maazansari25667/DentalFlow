# 📋 DOCUMENTATION INDEX

Welcome to **Wavenet Care - Dental Hospital Management System**! 

This file helps you navigate all the documentation quickly.

---

## 🎯 START HERE

### First Time? Read This First
👉 **[QUICK_START.md](./QUICK_START.md)** 
- 5-minute overview
- Get running in minutes
- Common commands
- Troubleshooting quick fixes

---

## 📚 DOCUMENTATION ROADMAP

```
┌─ NEW USER? ─────────────────────────────────────┐
│                                                 │
│ 1. Read: QUICK_START.md (5 min)                │
│ 2. Read: SETUP.md (10 min)                     │
│ 3. Follow: Backend setup instructions          │
│ 4. Follow: Frontend setup instructions         │
│ 5. Start developing!                           │
│                                                 │
└────────────────────────────────────────────────┘

┌─ EXPERIENCED DEVELOPER? ──────────────────────┐
│                                               │
│ 1. Read: ARCHITECTURE.md (system design)     │
│ 2. Read: DEVELOPMENT.md (workflow)           │
│ 3. Start coding!                             │
│                                               │
└───────────────────────────────────────────────┘
```

---

## 📖 DOCUMENT GUIDE

### **README.md** - Project Overview
- What is Wavenet Care?
- Key features
- Technology stack
- Project structure
- Known issues & TODOs

**Read when**: You want to understand the overall project

---

### **QUICK_START.md** - Quick Reference
- 5-minute quick start
- Common commands
- Troubleshooting
- Important notes
- Next steps

**Read when**: You want to get running fast

---

### **SETUP.md** - Installation Guide
- Prerequisites & system requirements
- Step-by-step backend setup
- Step-by-step frontend setup
- Database configuration
- Environment variables
- Verification checklist

**Read when**: Setting up the project for the first time

---

### **DEVELOPMENT.md** - Development Workflow
- Development environment
- Project architecture overview
- API integration examples
- Database connection info
- Adding new features guide
- Testing procedures
- Deployment instructions
- Environment variables reference
- Common issues & solutions
- Code standards

**Read when**: You're actively developing features

---

### **ARCHITECTURE.md** - System Design
- Complete system architecture
- Data model relationships
- Request/response flow
- Directory structure details
- Authentication flow
- API endpoints reference
- Technology stack details
- Performance considerations
- Security measures
- Development workflow
- Testing strategy
- Deployment pipeline

**Read when**: You need to understand how the system works

---

## 🗂️ PROJECT STRUCTURE

```
wavenetcare-full-scratch/
│
├── wavenet-care-api/              ← Laravel Backend (PHP)
│   ├── app/Models/                  Models (Patient, Doctor, etc.)
│   ├── app/Http/Controllers/        Controllers (Business Logic)
│   ├── routes/api.php               API Routes
│   ├── database/migrations/         Database Schema
│   ├── .env                         Configuration
│   └── composer.json                PHP Dependencies
│
├── wavenet-care-admin/            ← Next.js Frontend (React/TS)
│   ├── src/app/                     Pages (Dashboard, Patients, etc.)
│   ├── src/components/              React Components
│   ├── src/context/                 Global State
│   ├── src/hooks/                   Custom Hooks
│   ├── package.json                 NPM Dependencies
│   └── tsconfig.json                TypeScript Config
│
└── [DOCUMENTATION FILES]
    ├── README.md
    ├── QUICK_START.md
    ├── SETUP.md
    ├── DEVELOPMENT.md
    ├── ARCHITECTURE.md
    ├── .gitignore
    └── INDEX.md (This File)
```

---

## 🚀 QUICK COMMANDS

### Backend (Laravel)
```bash
cd wavenet-care-api
composer install              # Install PHP dependencies
php artisan migrate           # Create database tables
php artisan serve             # Start server (http://localhost:8000)
```

### Frontend (Next.js)
```bash
cd wavenet-care-admin
npm install                   # Install Node dependencies
npm run dev                   # Start dev server (http://localhost:3000)
```

---

## 🔐 LOGIN INFO

```
URL: http://localhost:3000

Email: benjamin@wavenetcare.com
OR
Email: admin@wavenetcare.com

Password: dental2024
```

---

## 📊 KEY INFORMATION

### Backend (Laravel 12)
- **Framework**: Laravel 12
- **Language**: PHP 8.2+
- **Database**: MySQL/SQLite
- **Entry Point**: `wavenet-care-api/routes/api.php`
- **Models**: `wavenet-care-api/app/Models/`
- **Controllers**: `wavenet-care-api/app/Http/Controllers/`

### Frontend (Next.js 15)
- **Framework**: Next.js 15.2.3
- **UI**: React 19 + TypeScript
- **Styling**: Tailwind CSS + Bootstrap 5
- **State**: Zustand + React Context
- **Entry Point**: `wavenet-care-admin/src/app/`

---

## 🔗 NAVIGATION TIPS

### I want to...

**...get the project running**
→ Read [QUICK_START.md](./QUICK_START.md)

**...set up the project from scratch**
→ Read [SETUP.md](./SETUP.md)

**...understand the system architecture**
→ Read [ARCHITECTURE.md](./ARCHITECTURE.md)

**...start developing features**
→ Read [DEVELOPMENT.md](./DEVELOPMENT.md)

**...know what this project is about**
→ Read [README.md](./README.md)

---

## ❓ FAQ

**Q: Which terminal should I run first?**
A: Backend first (`php artisan serve`), then Frontend (`npm run dev`)

**Q: Where is the backend?**
A: `wavenet-care-api` folder

**Q: Where is the frontend?**
A: `wavenet-care-admin` folder

**Q: Can I run both simultaneously?**
A: Yes! Use two different terminal windows

**Q: What's the API URL?**
A: `http://localhost:8000/api` (for development)

**Q: How do I change the database?**
A: Edit `wavenet-care-api/.env` - Look for `DB_*` variables

**Q: Does my frontend need API setup?**
A: Yes - set `NEXT_PUBLIC_API_URL=http://localhost:8000/api` in `wavenet-care-admin/.env.local`

---

## 🆘 NEED HELP?

1. **Check the relevant documentation** (see navigation above)
2. **Look at DEVELOPMENT.md** for common issues section
3. **Check terminal output** for error messages
4. **Look at browser console** (F12) for frontend errors
5. **Check backend logs** at `wavenet-care-api/storage/logs/laravel.log`

---

## 📞 SUPPORT RESOURCES

- **Laravel Docs**: https://laravel.com/docs
- **Next.js Docs**: https://nextjs.org/docs
- **React Docs**: https://react.dev
- **TypeScript Docs**: https://www.typescriptlang.org/docs
- **Tailwind CSS**: https://tailwindcss.com/docs

---

## ✅ CHECKLIST

Before starting development, ensure:

- [ ] Read QUICK_START.md
- [ ] Backend installed (`php artisan serve` works)
- [ ] Frontend installed (`npm run dev` works)
- [ ] Can login with provided credentials
- [ ] No console errors
- [ ] Database migrations completed

---

## 🎉 READY TO START?

1. Open QUICK_START.md
2. Follow the quick start guide
3. Get both servers running
4. Login and explore!

---

**Happy Coding!** 🚀

---

**Document Version**: 1.0  
**Last Updated**: November 21, 2025  
**Status**: ✅ Ready for Development
