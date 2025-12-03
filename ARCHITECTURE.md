# ARCHITECTURE.md - Wavenet Care System Architecture

## 🏗️ System Architecture Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                    WAVENET CARE - FULL STACK                    │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│                   FRONTEND - Next.js 15 Admin                    │
│  (React 19 + TypeScript + Tailwind CSS + React Query)           │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Pages:                 Components:          Context:           │
│  ├─ Dashboard          ├─ Tables             ├─ Auth            │
│  ├─ Patients           ├─ Forms              ├─ Patient         │
│  ├─ Doctors            ├─ Charts             ├─ Theme           │
│  ├─ Departments        ├─ Modals             └─ Sidebar         │
│  ├─ Appointments       ├─ Cards                                 │
│  └─ Login              └─ Layouts                               │
│                                                                  │
│  Hooks: useAuth, usePatients, useModal, usePagination          │
│  State: Zustand + React Context                                │
│  Data Fetching: React Query (TanStack)                         │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘
                              ↕
                         HTTP/REST API
                         CORS Enabled
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                    BACKEND - Laravel 12 API                      │
│  (PHP 8.2+ + REST + Eloquent ORM + MySQL/SQLite)               │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Routes:               Controllers:         Models:             │
│  ├─ /api/patients      ├─ PatientCtrl      ├─ Patient          │
│  ├─ /api/doctors       ├─ DoctorCtrl       ├─ Doctor           │
│  ├─ /api/departments   ├─ DepartmentCtrl   ├─ Department       │
│  └─ /api/users         ├─ AuthCtrl         └─ User             │
│                        └─ ...                                   │
│                                                                  │
│  Middleware: Auth, CORS, API Throttling                        │
│  Validation: Request validation, Rules                         │
│  Authentication: Laravel Sanctum / JWT                         │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘
                              ↕
                         ORM (Eloquent)
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                      DATABASE LAYER                              │
│              MySQL 8.0+ / SQLite (Development)                 │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Tables:                                                         │
│  ├─ users                 (Authentication)                      │
│  ├─ patients             (Patient Records)                      │
│  ├─ doctors              (Doctor Profiles)                      │
│  ├─ departments          (Hospital Departments)                 │
│  ├─ appointments         (Appointment Records)                  │
│  └─ medical_records      (Medical Documentation)                │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘
```

## 📊 Data Model Relationships

```
┌──────────────┐
│    Users     │
├──────────────┤
│ id (PK)      │
│ email        │
│ password     │
│ name         │
│ role         │
└──────────────┘
      ↑
      │
      └─── has_many ──→ Patients

┌──────────────────────────────────┐
│          Patients                │
├──────────────────────────────────┤
│ id (PK)                          │
│ name, email, phone               │
│ dob, gender, address             │
│ doctor_id (FK) ─────────────┐   │
│ department_id (FK) ─────┐   │   │
│ medical_history (JSON)   │   │   │
│ allergies (JSON)         │   │   │
│ medications (JSON)       │   │   │
│ blood_type, height, weight       │
│ insurance_info (JSON)    │   │   │
│ created_at, updated_at   │   │   │
└──────────────────────────┼───┼───┘
                           │   │
                    ┌──────┴─┐ │
                    │        ↓ │
              ┌──────────┐  ┌─────────────┐
              │ Doctors  │  │ Departments │
              ├──────────┤  ├─────────────┤
              │ id (PK)  │  │ id (PK)     │
              │ name     │  │ name        │
              │ email    │  │ description │
              │ phone    │  │ head_id     │
              │ dept_id  │  │ created_at  │
              │ spzn     │  └─────────────┘
              └──────────┘
                    ↑
                    │
              has_many (Patients)
```

## 🔄 Request/Response Flow

```
CLIENT REQUEST
    ↓
[Browser/Frontend]
    ↓
HTTP GET/POST/PUT/DELETE
    ↓
NEXT.JS FRONTEND
    ├─ Validation (Zod)
    ├─ State Management (Zustand/Context)
    └─ React Query Hook
    ↓
API CALL
    ↓
[AXIOS/FETCH]
    ↓
Laravel Backend Route
    ↓
Middleware
├─ CORS
├─ Authentication
└─ API Rate Limiting
    ↓
Controller Logic
├─ Request Validation
├─ Business Logic
└─ Database Query (Eloquent)
    ↓
Model Query
    ↓
Database Response
    ↓
Controller Returns JSON
    ↓
Frontend Receives Response
├─ Error Handling
├─ Data Transformation
└─ State Update
    ↓
UI Re-render
    ↓
CLIENT SEES UPDATED DATA
```

## 📂 Project Directory Structure

```
wavenetcare-full-scratch/
│
├── wavenet-care-api/                 [BACKEND - Laravel 12]
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/          [Business Logic]
│   │   │   │   ├── PatientController.php
│   │   │   │   ├── DoctorController.php
│   │   │   │   └── DepartmentController.php
│   │   │   ├── Middleware/           [Request Processing]
│   │   │   └── Requests/             [Form Validation]
│   │   ├── Models/                   [Database Models]
│   │   │   ├── Patient.php
│   │   │   ├── Doctor.php
│   │   │   ├── Department.php
│   │   │   └── User.php
│   │   ├── Services/                 [Business Services]
│   │   └── Traits/                   [Reusable Logic]
│   ├── routes/
│   │   ├── api.php                   [API Routes]
│   │   └── web.php                   [Web Routes]
│   ├── database/
│   │   ├── migrations/               [Schema Changes]
│   │   ├── seeders/                  [Sample Data]
│   │   └── factories/                [Test Data]
│   ├── config/
│   │   ├── app.php
│   │   ├── database.php
│   │   ├── cors.php                  [CORS Settings]
│   │   └── auth.php
│   ├── storage/                      [Logs, Cache, Files]
│   ├── bootstrap/                    [App Initialization]
│   ├── tests/                        [Test Suite]
│   ├── vendor/                       [Dependencies]
│   ├── public/
│   │   └── index.php                 [Entry Point]
│   ├── .env                          [Environment Config]
│   ├── .env.example                  [Env Template]
│   ├── composer.json                 [PHP Dependencies]
│   ├── artisan                       [CLI Tool]
│   └── README.md
│
├── wavenet-care-admin/               [FRONTEND - Next.js 15]
│   ├── src/
│   │   ├── app/
│   │   │   ├── (admin)/
│   │   │   │   ├── patients/         [Patient Pages]
│   │   │   │   │   ├── page.tsx
│   │   │   │   │   ├── [id]/
│   │   │   │   │   └── add/
│   │   │   │   ├── doctors/
│   │   │   │   ├── appointments/
│   │   │   │   ├── dashboard/
│   │   │   │   └── layout.tsx
│   │   │   ├── login/                [Auth Pages]
│   │   │   ├── globals.css
│   │   │   └── layout.tsx
│   │   ├── components/
│   │   │   ├── common/               [Shared Components]
│   │   │   │   ├── Button.tsx
│   │   │   │   ├── Input.tsx
│   │   │   │   └── Modal.tsx
│   │   │   ├── tables/               [Data Tables]
│   │   │   │   └── PatientTable.tsx
│   │   │   ├── forms/                [Form Components]
│   │   │   │   └── PatientForm.tsx
│   │   │   ├── charts/               [Chart Components]
│   │   │   ├── header/               [Layout Parts]
│   │   │   ├── sidebar/
│   │   │   └── providers/            [Context Providers]
│   │   ├── context/                  [Global State]
│   │   │   ├── AuthContext.tsx
│   │   │   ├── PatientContext.tsx
│   │   │   ├── ThemeContext.tsx
│   │   │   └── SidebarContext.tsx
│   │   ├── hooks/                    [Custom Hooks]
│   │   │   ├── useAuth.ts
│   │   │   ├── usePatients.ts
│   │   │   ├── usePagination.ts
│   │   │   └── useModal.ts
│   │   ├── lib/                      [Utilities]
│   │   │   ├── api.ts                [API Client]
│   │   │   ├── domain.ts
│   │   │   └── utils.ts
│   │   ├── types/                    [TypeScript Types]
│   │   │   └── patient.ts
│   │   └── mocks/                    [MSW Mock Data]
│   ├── public/                       [Static Assets]
│   │   ├── images/
│   │   └── mockServiceWorker.js
│   ├── package.json                  [NPM Dependencies]
│   ├── tsconfig.json                 [TypeScript Config]
│   ├── next.config.ts                [Next.js Config]
│   ├── tailwind.config.js            [Tailwind Config]
│   ├── .env.example                  [Env Template]
│   └── README.md
│
├── .gitignore                        [Git Ignore Rules]
├── README.md                         [Project Overview]
├── SETUP.md                          [Setup Guide]
├── DEVELOPMENT.md                    [Dev Guide]
└── ARCHITECTURE.md                   [This File]
```

## 🔐 Authentication Flow

```
1. USER ENTERS CREDENTIALS
   ├─ Email: benjamin@wavenetcare.com
   └─ Password: dental2024
   
2. FRONTEND - Login Page
   ├─ Validates form
   ├─ Sends POST to /api/auth/login
   └─ Stores token in localStorage/cookie
   
3. BACKEND - Auth Controller
   ├─ Verifies credentials
   ├─ Checks database for user
   └─ Returns JWT/Session token
   
4. FRONTEND - Auth Context
   ├─ Updates user state
   ├─ Sets auth headers
   └─ Redirects to dashboard
   
5. SUBSEQUENT REQUESTS
   ├─ Include auth token in headers
   ├─ Backend middleware verifies token
   └─ Request proceeds if valid
```

## 🌐 API Endpoints Reference

### Authentication
```
POST   /api/auth/login          # User login
POST   /api/auth/logout         # User logout
POST   /api/auth/register       # User registration
GET    /api/auth/me             # Current user info
```

### Patients (CRUD)
```
GET    /api/patients            # List all patients
POST   /api/patients            # Create patient
GET    /api/patients/{id}       # Get patient details
PUT    /api/patients/{id}       # Update patient
DELETE /api/patients/{id}       # Delete patient
GET    /api/patients/{id}/medical-history  # Get history
```

### Doctors
```
GET    /api/doctors             # List all doctors
POST   /api/doctors             # Create doctor
GET    /api/doctors/{id}        # Get doctor details
PUT    /api/doctors/{id}        # Update doctor
DELETE /api/doctors/{id}        # Delete doctor
```

### Departments
```
GET    /api/departments         # List all departments
POST   /api/departments         # Create department
GET    /api/departments/{id}    # Get department details
PUT    /api/departments/{id}    # Update department
DELETE /api/departments/{id}    # Delete department
```

## 🔌 Technology Stack Details

### Backend (Laravel)
| Layer | Technology | Purpose |
|-------|-----------|---------|
| Framework | Laravel 12 | Web application framework |
| Language | PHP 8.2+ | Server-side programming |
| Database | MySQL/SQLite | Data persistence |
| ORM | Eloquent | Object-relational mapping |
| Validation | Laravel Validation | Request validation |
| Authentication | Sanctum/JWT | API authentication |
| Testing | PHPUnit | Unit testing |
| Package Manager | Composer | Dependency management |

### Frontend (Next.js)
| Layer | Technology | Purpose |
|-------|-----------|---------|
| Framework | Next.js 15 | React metaframework |
| UI Library | React 19 | Component library |
| Language | TypeScript | Type-safe JavaScript |
| Styling | Tailwind CSS | Utility-first CSS |
| UI Kit | Bootstrap 5 | CSS components |
| Forms | React Hook Form | Form management |
| Validation | Zod | Schema validation |
| State | Zustand | State management |
| Context | React Context | Global state |
| Data Fetching | React Query | Server state management |
| Charts | ApexCharts | Data visualization |
| Calendar | FullCalendar | Event calendar |

## 📈 Performance Considerations

### Frontend Optimization
- Code splitting with Next.js
- Image optimization
- CSS-in-JS with Tailwind
- React Query caching
- Lazy loading components
- Memoization of expensive renders

### Backend Optimization
- Database indexing on foreign keys
- Query optimization with Eager loading
- API response caching
- Rate limiting
- Compression middleware
- Database connection pooling

## 🔒 Security Measures

### Frontend
- HTTPS only in production
- CSRF token validation
- XSS prevention (React sanitizes)
- Secure localStorage usage
- Input validation with Zod

### Backend
- CORS configuration
- Request validation
- SQL injection prevention (Eloquent ORM)
- Password hashing (bcrypt)
- Rate limiting
- API authentication (Sanctum)
- Environment variable protection

## 📝 Development Workflow

```
1. FEATURE REQUEST
   ↓
2. CREATE BRANCH
   git checkout -b feature/new-feature
   ↓
3. BACKEND DEVELOPMENT
   ├─ Create migration
   ├─ Create model
   ├─ Create controller
   ├─ Define routes
   └─ Write tests
   ↓
4. FRONTEND DEVELOPMENT
   ├─ Create components
   ├─ Create pages
   ├─ Add hooks
   └─ Integrate API
   ↓
5. TESTING
   ├─ Backend: php artisan test
   ├─ Frontend: npm test
   └─ Integration testing
   ↓
6. CODE REVIEW
   ├─ Check code quality
   ├─ Review logic
   └─ Test functionality
   ↓
7. MERGE & DEPLOY
   ├─ Merge to main
   ├─ Deploy backend
   └─ Deploy frontend
```

## 🧪 Testing Strategy

### Backend Testing
- Unit tests for Models
- Feature tests for Controllers
- API endpoint testing
- Database transaction testing

### Frontend Testing
- Component unit tests
- Integration tests
- E2E testing
- User interaction testing

## 🚀 Deployment Pipeline

### Backend Deployment
```
git push → CI/CD Pipeline → Run Tests → Deploy to Server
```

### Frontend Deployment
```
git push → Build Optimization → Deploy to CDN → Live
```

---

**Document Version**: 1.0  
**Last Updated**: November 21, 2025  
**Maintained By**: Wavenet Care Team
