# Wavenet Care - Dental Hospital Management System

A complete full-stack solution for managing dental hospital operations with a modern admin dashboard and robust backend API.

## 📦 Project Structure

```
wavenetcare-full-scratch/
├── wavenet-care-api/          # Laravel 12 REST API Backend
│   ├── app/                   # Application code (Models, Controllers, Providers)
│   ├── routes/                # API routes
│   ├── database/              # Migrations and seeders
│   ├── config/                # Configuration files
│   ├── tests/                 # Unit and feature tests
│   ├── composer.json          # PHP dependencies
│   └── .env                   # Environment configuration
│
├── wavenet-care-admin/        # Next.js 15 Admin Dashboard Frontend
│   ├── src/
│   │   ├── app/               # Next.js app directory
│   │   ├── components/        # React components
│   │   ├── context/           # React context providers
│   │   ├── hooks/             # Custom React hooks
│   │   └── types/             # TypeScript types
│   ├── public/                # Static assets
│   ├── package.json           # Node dependencies
│   └── tsconfig.json          # TypeScript configuration
│
└── README.md                  # This file
```

## 🚀 Getting Started

### Prerequisites
- **Backend**: PHP 8.2+, Composer, MySQL/SQLite
- **Frontend**: Node.js 18+, npm/yarn

### Backend Setup

```bash
cd wavenet-care-api

# Install PHP dependencies
composer install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate

# Start the server
php artisan serve
```

The API will be available at `http://localhost:8000`

### Frontend Setup

```bash
cd wavenet-care-admin

# Install dependencies
npm install

# Setup environment
cp .env.example .env.local

# Start development server
npm run dev
```

The admin dashboard will be available at `http://localhost:3000`

## 🔧 Key Technologies

### Backend Stack
- **Framework**: Laravel 12
- **Database**: MySQL/SQLite
- **ORM**: Eloquent
- **API**: RESTful
- **Testing**: PHPUnit
- **Authentication**: Laravel Auth

### Frontend Stack
- **Framework**: Next.js 15.2.3
- **UI Library**: React 19
- **Styling**: Tailwind CSS + Bootstrap 5
- **State Management**: Zustand + React Context
- **Forms**: React Hook Form + Zod
- **Data Fetching**: React Query
- **Charts**: ApexCharts
- **Calendar**: FullCalendar

## 📋 Features

### Patient Management
- Complete patient profile management
- Medical history tracking
- Appointment scheduling
- Insurance information management
- Emergency contact details
- Health metrics (blood type, height, weight)
- Allergy and medication tracking

### Doctor Management
- Doctor profiles and specialization
- Department assignment
- Schedule management
- Patient assignments

### Department Management
- Department organization
- Doctor assignments
- Patient categorization

### Dashboard
- Real-time analytics
- Patient statistics
- Appointment overview
- System monitoring
- Multi-language support (optional)

## 🔐 Authentication

**Default Credentials** (Development Only):
```
Email: benjamin@wavenetcare.com
Password: dental2024
```

Or:
```
Email: admin@wavenetcare.com
Password: dental2024
```

## 📁 Database Schema

### Models & Tables
- **users**: System users and admins
- **patients**: Patient information and medical records
- **doctors**: Doctor profiles and specializations
- **departments**: Hospital departments
- **appointments**: Appointment records
- **medical_records**: Detailed medical documentation

### Key Relationships
- Patient → Department (Many to One)
- Patient → Doctor (Many to One)
- Doctor → Department (Many to One)

## 🔌 API Endpoints

### Patients
```
GET    /api/patients              # List all patients
POST   /api/patients              # Create patient
GET    /api/patients/{id}         # Get patient details
PUT    /api/patients/{id}         # Update patient
DELETE /api/patients/{id}         # Delete patient
```

### Doctors
```
GET    /api/doctors               # List all doctors
POST   /api/doctors               # Create doctor
GET    /api/doctors/{id}          # Get doctor details
PUT    /api/doctors/{id}          # Update doctor
DELETE /api/doctors/{id}          # Delete doctor
```

### Departments
```
GET    /api/departments           # List all departments
POST   /api/departments           # Create department
GET    /api/departments/{id}      # Get department details
PUT    /api/departments/{id}      # Update department
DELETE /api/departments/{id}      # Delete department
```

## 🔄 Environment Variables

### Backend (.env)
```
APP_NAME=WavenetCare
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wavenetcare
DB_USERNAME=root
DB_PASSWORD=your_password

MAIL_DRIVER=smtp
REDIS_HOST=127.0.0.1
```

### Frontend (.env.local)
```
NEXT_PUBLIC_API_URL=http://localhost:8000/api
NEXT_PUBLIC_APP_NAME=WavenetCare
```

## 📊 Development Workflow

### Backend Development
```bash
cd wavenet-care-api

# Run migrations
php artisan migrate

# Create model with migration
php artisan make:model ModelName -m

# Run tests
php artisan test

# Check code style
./vendor/bin/pint
```

### Frontend Development
```bash
cd wavenet-care-admin

# Start dev server with hot reload
npm run dev

# Build for production
npm run build

# Run linting
npm run lint
```

## 🧪 Testing

### Backend
```bash
cd wavenet-care-api
php artisan test
```

### Frontend
```bash
cd wavenet-care-admin
npm test
```

## 📦 Deployment

### Backend (Laravel)
1. Set appropriate `.env` values for production
2. Run `php artisan migrate --force`
3. Configure web server (Apache/Nginx)
4. Set up SSL certificates
5. Configure CORS for frontend domain

### Frontend (Next.js)
1. Update `NEXT_PUBLIC_API_URL` to production backend
2. Run `npm run build`
3. Deploy to Vercel, Netlify, or self-hosted server
4. Configure environment variables

## 🤝 Contributing

1. Create a feature branch
2. Make your changes
3. Commit with clear messages
4. Push to the repository
5. Create a pull request

## 📝 License

MIT License - See LICENSE file for details

## 👥 Team

**Wavenet Care** - Dental Hospital Management System
- Lead Developer: Benjamin
- Organization: Wavenet Care

## 📞 Support

For support, email: support@wavenetcare.com

## 🐛 Known Issues & TODOs

- [ ] API routes need to be fully implemented
- [ ] Controllers need business logic implementation
- [ ] Frontend-Backend integration needs completion
- [ ] Payment gateway integration pending
- [ ] SMS notifications feature
- [ ] Email notifications feature
- [ ] Advanced reporting features
- [ ] Mobile app development

---

**Last Updated**: November 21, 2025
**Version**: 1.0.0
