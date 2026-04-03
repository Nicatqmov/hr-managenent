# NAIC ATS - Applicant Tracking System

A production-ready Applicant Tracking System built with Laravel 12 and Filament 3.

## Features

### For Candidates
- User registration and authentication
- Profile management with CV upload (PDF, DOC, DOCX)
- Browse and search job listings
- Apply to vacancies with cover letter
- Track application status in real-time
- View application history and screening scores

### For Admins/Recruiters
- Full-featured Filament admin panel
- Create, edit, and manage job vacancies
- Configure hiring pipeline stages per vacancy
- View and filter all applications
- Automatic CV screening with keyword matching
- Move applications through pipeline stages
- Visual Kanban board for pipeline management
- Dashboard with statistics and charts
- Bulk actions for applications

### Technical Features
- Clean architecture with service layer pattern
- Role-based access control (RBAC)
- Extensible CV screening interface (ready for AI integration)
- PostgreSQL database
- Secure file storage for CVs
- Soft deletes for data recovery

## Requirements

- PHP 8.2+
- PostgreSQL 14+
- Composer 2.x
- Node.js 18+ (for frontend assets)

## Installation

### 1. Clone and install dependencies

```bash
git clone <repository-url>
cd naic-ats
composer install
npm install
```

### 2. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure database

Edit `.env` file with your PostgreSQL credentials:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=naic_ats
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

### 4. Create database and run migrations

```bash
# Create database (if not exists)
createdb naic_ats

# Run migrations
php artisan migrate

# Seed sample data (optional)
php artisan db:seed
```

### 5. Create storage link

```bash
php artisan storage:link
```

### 6. Build frontend assets

```bash
npm run build
```

### 7. Start the development server

```bash
php artisan serve
```

## Demo Credentials

After running `php artisan db:seed`:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | password |
| Candidate | candidate@example.com | password |

## URLs

| Page | URL |
|------|-----|
| Home | http://localhost:8000 |
| Job Listings | http://localhost:8000/jobs |
| Admin Panel | http://localhost:8000/admin |
| Candidate Dashboard | http://localhost:8000/candidate/dashboard |

## Project Structure

```
app/
├── Contracts/               # Service interfaces
│   ├── CvScreenerInterface.php
│   └── ScreeningResult.php
├── Enums/                   # Application enums
│   ├── ApplicationStatus.php
│   ├── EmploymentType.php
│   ├── UserRole.php
│   └── VacancyStatus.php
├── Filament/Admin/          # Filament admin panel
│   ├── Pages/
│   │   └── Pipeline.php     # Kanban board
│   ├── Resources/
│   │   ├── ApplicationResource.php
│   │   └── VacancyResource.php
│   └── Widgets/
│       ├── ApplicationsByStatusChart.php
│       ├── RecentApplications.php
│       └── StatsOverview.php
├── Http/
│   ├── Controllers/
│   │   ├── Auth/            # Authentication
│   │   ├── Candidate/       # Candidate portal
│   │   └── VacancyController.php
│   ├── Middleware/
│   │   ├── EnsureAdmin.php
│   │   └── EnsureCandidate.php
│   └── Requests/            # Form validation
├── Models/
│   ├── Application.php
│   ├── ApplicationStatusHistory.php
│   ├── User.php
│   └── Vacancy.php
├── Policies/                # Authorization
│   ├── ApplicationPolicy.php
│   └── VacancyPolicy.php
└── Services/
    ├── ApplicationService.php
    └── KeywordCvScreener.php
```

## CV Screening

The system includes automatic CV screening that:

1. Extracts keywords from job requirements
2. Parses uploaded CVs (PDF, DOC, DOCX)
3. Matches candidate skills and CV content against requirements
4. Calculates a screening score (0-100%)

### Extending with AI

The CV screening is built with an interface (`CvScreenerInterface`) that can be easily swapped for AI-powered screening:

```php
// app/Providers/AppServiceProvider.php
$this->app->bind(CvScreenerInterface::class, AiCvScreener::class);
```

## Pipeline Stages

Default pipeline stages (configurable per vacancy):

1. **Applied** - Initial application received
2. **Screening** - CV being reviewed
3. **Interview** - Candidate scheduled for interview
4. **Offer** - Job offer extended
5. **Hired** - Candidate accepted offer
6. **Rejected** - Application rejected

## API Endpoints

The application is API-ready with Filament's built-in API support. All admin actions can be performed via API for integration with external systems.

## Testing

```bash
php artisan test
```

## License

MIT License