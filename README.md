# Hospital Management System - Laravel Backend

A comprehensive hospital management system with a Laravel 11 backend API and frontend integration.

## Project Structure

```
hospital/                  # Frontend application
hospital-backend/         # Laravel 11 backend API
```

## Database Schema

### Tables

#### 1. Departments

- `id` - Primary key
- `name` - Department name
- `slug` - URL-friendly slug
- `description` - Department description
- `icon` - Icon class name
- `is_active` - Active status
- `created_at`, `updated_at` - Timestamps

**Seeded Departments:**

- Pediatrics Department
- Neurology Department
- Haematology Department
- X-Ray Diagnostic Department
- Cardiology Department
- MRI Department
- Laboratory Services

#### 2. Doctors

- `id` - Primary key
- `name` - Doctor's name
- `title` - Professional title (D.M., MD, etc.)
- `specialization` - Medical specialization
- `department_id` - Foreign key to departments
- `bio` - Biography
- `email` - Contact email
- `phone` - Contact phone
- `photo` - Photo path
- `work_days` - JSON array of working days
- `languages` - JSON array of spoken languages
- `degrees` - JSON array of degrees
- `is_active` - Active status
- `created_at`, `updated_at` - Timestamps

**Relationships:**

- Belongs to Department
- Has many Appointments
- Has many Schedules

**Seeded Doctors:**

- Jonathan Barnes D.M. (Chief Medical Officer)
- Hannah Harper D.M. (Anesthesiologist)
- Matthew Anderson D.M. (Cardiology)
- Megan Coleman D.M. (Neurosurgeon)
- Joshua Elledge D.M. (General Physician)

#### 3. Appointments

- `id` - Primary key
- `department_id` - Foreign key to departments (nullable)
- `doctor_id` - Foreign key to doctors (nullable)
- `patient_name` - Patient's name
- `patient_email` - Patient's email
- `patient_phone` - Patient's phone
- `patient_type` - Enum: 'New Patient', 'Returning Patient', 'Other'
- `appointment_date` - Datetime of appointment
- `message` - Additional message/notes
- `status` - Enum: 'pending', 'confirmed', 'cancelled', 'completed'
- `created_at`, `updated_at` - Timestamps

**Relationships:**

- Belongs to Department
- Belongs to Doctor

#### 4. Contact Messages

- `id` - Primary key
- `name` - Sender's name
- `email` - Sender's email
- `phone` - Sender's phone
- `patient_type` - Enum: 'New Patient', 'Returning Patient', 'Other' (nullable)
- `subject` - Message subject
- `message` - Message content
- `status` - Enum: 'unread', 'read', 'replied'
- `created_at`, `updated_at` - Timestamps

#### 5. Schedules

- `id` - Primary key
- `doctor_id` - Foreign key to doctors
- `department_id` - Foreign key to departments (nullable)
- `day_of_week` - Enum: 'Monday' through 'Sunday'
- `start_time` - Time (HH:mm)
- `end_time` - Time (HH:mm)
- `service_name` - Service name (nullable)
- `room_number` - Room number (nullable)
- `is_active` - Active status
- `created_at`, `updated_at` - Timestamps

**Relationships:**

- Belongs to Doctor
- Belongs to Department

## API Endpoints

Base URL: `http://127.0.0.1:8000/api`

### Departments

```
GET    /api/departments       - List all departments
POST   /api/departments       - Create new department
GET    /api/departments/{id}  - Get department details
PUT    /api/departments/{id}  - Update department
DELETE /api/departments/{id}  - Delete department
```

### Doctors

```
GET    /api/doctors           - List all doctors
                                Query params: ?department_id=1&is_active=1
POST   /api/doctors           - Create new doctor
GET    /api/doctors/{id}      - Get doctor details
PUT    /api/doctors/{id}      - Update doctor
DELETE /api/doctors/{id}      - Delete doctor
```

### Appointments

```
GET    /api/appointments      - List all appointments
                                Query params: ?status=pending&doctor_id=1&department_id=1&date=2026-03-11
POST   /api/appointments      - Create new appointment
GET    /api/appointments/{id} - Get appointment details
PUT    /api/appointments/{id} - Update appointment
DELETE /api/appointments/{id} - Delete appointment
```

**Create Appointment Request:**

```json
{
    "department_id": 1,
    "doctor_id": 1,
    "patient_name": "John Doe",
    "patient_email": "john@example.com",
    "patient_phone": "1234567890",
    "patient_type": "New Patient",
    "appointment_date": "2026-03-15 10:00:00",
    "message": "Need consultation"
}
```

### Contact Messages

```
GET    /api/contact-messages       - List all messages
                                      Query params: ?status=unread
POST   /api/contact-messages       - Create new message
GET    /api/contact-messages/{id}  - Get message details
PUT    /api/contact-messages/{id}  - Update message status
DELETE /api/contact-messages/{id}  - Delete message
```

**Create Contact Message Request:**

```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "1234567890",
    "patient_type": "New Patient",
    "subject": "Inquiry",
    "message": "I would like to know more about your services"
}
```

### Schedules

```
GET    /api/schedules       - List all schedules
                              Query params: ?doctor_id=1&department_id=1&day_of_week=Monday&is_active=1
POST   /api/schedules       - Create new schedule
GET    /api/schedules/{id}  - Get schedule details
PUT    /api/schedules/{id}  - Update schedule
DELETE /api/schedules/{id}  - Delete schedule
```

### Health Check

```
GET    /api/health          - API health check
```

**Response:**

```json
{
    "success": true,
    "message": "Hospital API is running",
    "timestamp": "2026-03-11T13:45:30.000000Z"
}
```

## Setup Instructions

### Backend Setup

1. **Navigate to backend folder:**

    ```bash
    cd c:\xampp\htdocs\hospital-backend
    ```

2. **Install dependencies:**

    ```bash
    composer install
    ```

3. **Configure environment:**
    - Copy `.env.example` to `.env` (already done)
    - Update database credentials in `.env`:
        ```
        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=hospital_db
        DB_USERNAME=root
        DB_PASSWORD=
        ```

4. **Create database:**

    ```bash
    mysql -u root -e "CREATE DATABASE IF NOT EXISTS hospital_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    ```

    Or use XAMPP MySQL:

    ```bash
    c:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS hospital_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    ```

5. **Run migrations and seeders:**

    ```bash
    php artisan migrate:fresh --seed
    ```

6. **Start Laravel server:**
    ```bash
    php artisan serve --host=127.0.0.1 --port=8000
    ```

### Frontend Setup

The frontend is already configured and located in `c:\xampp\htdocs\hospital`.

1. **Ensure XAMPP Apache is running**

2. **Access the frontend:**
    - URL: `http://localhost/hospital/`

3. **Frontend forms automatically connect to the backend API:**
    - Hero appointment form (index.php)
    - Full appointment form (appointment.php)
    - Contact form (contact.php)

## Frontend Integration Details

### Modified Files

1. **assets/js/appointment-form.js**
    - Updated to POST to `/api/appointments`
    - Sends proper JSON data structure

2. **assets/js/hero-form.js**
    - Updated to POST to `/api/appointments`
    - Sends simplified appointment data

3. **assets/js/contact-form.js**
    - Updated to POST to `/api/contact-messages`
    - Sends contact form data

4. **assets/js/dynamic-data.js** (NEW)
    - Dynamically loads departments from API
    - Dynamically loads doctors from API
    - Filters doctors by department selection

5. **includes/footer.php**
    - Added dynamic-data.js script

## Laravel Project Structure

```
hospital-backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AppointmentController.php
│   │   │       ├── ContactMessageController.php
│   │   │       ├── DepartmentController.php
│   │   │       ├── DoctorController.php
│   │   │       └── ScheduleController.php
│   │   └── Middleware/
│   │       └── Cors.php
│   └── Models/
│       ├── Appointment.php
│       ├── ContactMessage.php
│       ├── Department.php
│       ├── Doctor.php
│       └── Schedule.php
├── bootstrap/
│   └── app.php (configured for API routes)
├── config/
├── database/
│   ├── migrations/
│   │   ├── 2026_03_11_161609_create_departments_table.php
│   │   ├── 2026_03_11_161621_create_doctors_table.php
│   │   ├── 2026_03_11_161622_create_contact_messages_table.php
│   │   ├── 2026_03_11_161622_create_schedules_table.php
│   │   └── 2026_03_11_161623_create_appointments_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── DepartmentSeeder.php
│       └── DoctorSeeder.php
├── routes/
│   ├── api.php (API routes)
│   └── web.php
└── .env (database configuration)
```

## Laravel Best Practices Implemented

1. **RESTful API Design** - All endpoints follow REST conventions
2. **Request Validation** - All inputs are validated with Laravel validation rules
3. **Eloquent Relationships** - Proper model relationships defined
4. **JSON Responses** - Consistent JSON response format
5. **Database Migrations** - Version-controlled database schema
6. **Database Seeders** - Initial data population
7. **CORS Configuration** - Cross-origin requests enabled
8. **API Resource Controllers** - Standard CRUD operations
9. **Foreign Key Constraints** - Data integrity maintained
10. **Index Optimization** - Indexes on frequently queried columns

## Testing the API

### Using cURL

**Get all departments:**

```bash
curl http://127.0.0.1:8000/api/departments
```

**Get all doctors:**

```bash
curl http://127.0.0.1:8000/api/doctors
```

**Create an appointment:**

```bash
curl -X POST http://127.0.0.1:8000/api/appointments \
  -H "Content-Type: application/json" \
  -d '{
    "patient_name": "John Doe",
    "patient_email": "john@example.com",
    "patient_phone": "1234567890",
    "patient_type": "New Patient",
    "appointment_date": "2026-03-15 10:00:00",
    "doctor_id": 1,
    "department_id": 1,
    "message": "Need consultation"
  }'
```

### Using Browser

1. **Open browser:** `http://localhost/hospital/`
2. **Navigate to appointment form:** Click "Make an Appointment"
3. **Fill the form** - Departments and doctors will load automatically
4. **Submit** - Data will be saved to the database

## Database Connection Verification

To verify the database is properly set up:

```bash
cd c:\xampp\htdocs\hospital-backend
php artisan tinker
```

Then in tinker:

```php
\App\Models\Department::count();  // Should return 7
\App\Models\Doctor::count();      // Should return 5
```

## Common Issues and Solutions

### Issue: Database connection error

**Solution:** Ensure XAMPP MySQL is running and database credentials in `.env` are correct

### Issue: CORS errors in browser console

**Solution:** Ensure Laravel server is running on port 8000 and CORS middleware is enabled

### Issue: 404 on API endpoints

**Solution:** Verify `routes/api.php` is properly configured in `bootstrap/app.php`

### Issue: Foreign key constraint errors

**Solution:** Ensure migrations run in correct order (departments → doctors → appointments)

## Development Credentials

**Database:**

- Host: 127.0.0.1
- Port: 3306
- Database: hospital_db
- Username: root
- Password: (empty)

**API Server:**

- URL: http://127.0.0.1:8000
- API Base: http://127.0.0.1:8000/api

## Production Deployment Checklist

- [ ] Update `.env` with production database credentials
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Configure proper CORS origins (not `*`)
- [ ] Use `php artisan config:cache`
- [ ] Use `php artisan route:cache`
- [ ] Set up SSL certificate
- [ ] Configure web server (Nginx/Apache)
- [ ] Set up database backups
- [ ] Configure queue workers for email notifications
- [ ] Set up logging and monitoring

## Future Enhancements

1. **Authentication System**
    - Admin panel with Laravel Sanctum
    - Patient portal

2. **Email Notifications**
    - Appointment confirmations
    - Appointment reminders
    - Contact form responses

3. **Additional Features**
    - Medical records management
    - Billing system
    - Prescription management
    - Lab results
    - Patient history

4. **Admin Dashboard**
    - Appointment management
    - Doctor schedule management
    - Patient records
    - Reports and analytics

## Support

For issues or questions:

1. Check the API endpoints are accessible
2. Verify database connection
3. Check Laravel logs: `storage/logs/laravel.log`
4. Ensure all services are running (Apache, MySQL, Laravel server)

---

**Project Completed:** March 11, 2026
**Laravel Version:** 11.x
**PHP Version:** 8.1+
**Database:** MySQL 5.7+
