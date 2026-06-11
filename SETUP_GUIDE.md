# Job Application Form - Setup & Usage Guide

This is a complete Laravel application for managing job applications with n8n webhook integration, admin authentication, and Bootstrap 5 UI.

## Features

- ✅ Public job application form with file upload (PDF/DOCX CV)
- ✅ n8n webhook integration for form submissions
- ✅ Admin dashboard with authentication
- ✅ Application status management (Pending, Reviewed, Accepted, Rejected)
- ✅ Bootstrap 5 responsive UI
- ✅ Gmail SMTP email configuration
- ✅ PHPMailer helper for direct SMTP sending
- ✅ Pagination, search, and filtering on admin dashboard

## Project Structure

```
app/
├── Http/Controllers/
│   ├── JobApplicationController.php    # Handles form display & submission
│   └── AdminController.php             # Handles admin dashboard
├── Models/
│   └── Application.php                 # Application model
├── Helpers/
│   └── PHPMailerHelper.php             # Gmail SMTP helper (optional)
database/
├── migrations/
│   └── 2025_01_15_create_applications_table.php
resources/views/
├── job-application/
│   └── form.blade.php                  # Public application form
├── admin/
│   ├── dashboard.blade.php             # Admin dashboard
│   └── application-detail.blade.php    # View application details
config/
└── services.php                        # Service configurations
```

## Installation & Setup

### 1. Prerequisites
- PHP 8.1+
- Composer
- MySQL/MariaDB
- Node.js (for Vite, optional)
- Laravel 11+

### 2. Initial Setup

```bash
# Install dependencies
composer install

# Generate application key
php artisan key:generate

# Create .env file (if not exists)
cp .env.example .env

# Update .env with your configuration (see Configuration section below)

# Run migrations
php artisan migrate

# Create symbolic link for storage (if needed)
php artisan storage:link

# Optional: Seed demo data
php artisan db:seed
```

### 3. Configuration

Update your `.env` file with the following settings:

#### Database Configuration
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=automationform
DB_USERNAME=root
DB_PASSWORD=
```

#### Gmail SMTP Configuration
```env
# Laravel Mail (uses SMTP)
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="Job Application System"

# PHPMailer Helper (optional, for direct SMTP)
GMAIL_SMTP_HOST=smtp.gmail.com
GMAIL_SMTP_PORT=587
GMAIL_SMTP_USERNAME=your-email@gmail.com
GMAIL_SMTP_PASSWORD=your-app-password
GMAIL_SMTP_ENCRYPTION=tls
```

**Important**: For Gmail, use an **App Password**, not your regular password:
1. Enable 2-Factor Authentication on your Gmail account
2. Go to https://myaccount.google.com/apppasswords
3. Generate an app password for "Mail" and "Windows Computer"
4. Use this password in `.env`

#### n8n Webhook Configuration
```env
N8N_WEBHOOK_URL=https://your-n8n-instance.com/webhook/your-webhook-id
```

### 4. Authentication Setup

The application uses Laravel's built-in authentication. To use the admin dashboard:

```bash
# Create an admin user via tinker
php artisan tinker
User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'email_verified_at' => now(),
]);
```

## Routes

### Public Routes
- `GET /` - Welcome page
- `GET /application` - View job application form
- `POST /application/submit` - Submit application (stores CV, saves to DB, sends to n8n)

### Protected Routes (Auth Required)
- `GET /admin/dashboard` - Admin dashboard with application list
- `GET /admin/application/{id}` - View specific application details
- `PUT /admin/application/{id}/status` - Update application status

## Usage

### 1. Public Application Form
Navigate to `/application` to view the job application form. Users can:
- Fill in their details (name, email, position, address)
- Upload a CV file (PDF or DOCX, max 2MB)
- Submit the application

On successful submission:
- The CV file is stored in `storage/app/public/applications/cv/`
- Application data is saved to the database
- A POST request is sent to the n8n webhook with the application data and CV file

### 2. Admin Dashboard
After logging in, navigate to `/admin/dashboard` to:
- View all submitted applications in a paginated table
- Search applications by name, email, or position
- Filter by application status
- View detailed application information
- Update application status (Pending → Reviewed → Accepted/Rejected)
- Download submitted CV files

### 3. n8n Webhook Integration

The webhook URL specified in `.env` receives a POST request with:

```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "position": "Software Developer",
    "address": "123 Main St, City, Country",
    "cv_filename": "cv-john-doe.pdf",
    "submitted_at": "2025-01-15T14:30:00Z"
}
```

Plus the CV file as a multipart file attachment named `cv`.

In n8n, you can:
- Process the application data
- Send confirmation emails
- Save to external database or CRM
- Trigger notifications
- Generate reports

### 4. Using PHPMailer Helper (Optional)

If you prefer direct SMTP sending using PHPMailer:

```php
use App\Helpers\PHPMailerHelper;

$mailer = new PHPMailerHelper();

$mailer->configureGmailSmtp()
    ->setFrom('sender@gmail.com', 'Sender Name')
    ->addTo('recipient@example.com', 'Recipient Name')
    ->addCC('cc@example.com')
    ->setSubject('Application Received')
    ->setHtmlBody('<h1>Thank you for applying!</h1>')
    ->setPlainBody('Thank you for applying!')
    ->addAttachment('/path/to/file.pdf')
    ->send();
```

**Note**: You must install PHPMailer first:
```bash
composer require phpmailer/phpmailer
```

## File Uploads

- Uploaded CVs are stored in: `storage/app/public/applications/cv/`
- To serve files publicly, ensure symbolic link is created:
  ```bash
  php artisan storage:link
  ```
- Files are accessible via: `/storage/applications/cv/{filename}`

## Email Configuration

### Laravel Mail
The application is configured to use Gmail SMTP via Laravel's mail system. Update settings in `.env` and use:

```php
Mail::to($user->email)
    ->send(new ApplicationConfirmation($application));
```

### PHPMailer Helper
For direct SMTP control, use the provided `PHPMailerHelper` class (requires PHPMailer package).

## Admin Features

### Dashboard Statistics
- Total applications submitted
- Count by status (Pending, Reviewed, Accepted, Rejected)
- Quick status badges

### Search & Filter
- Search by applicant name
- Search by email address
- Search by position applied for
- Filter by application status
- Pagination with customizable items per page

### Application Details
- View full applicant information
- Download CV file
- See submission timeline
- Update application status
- Visual status indicators

## Database Schema

### Applications Table
```sql
CREATE TABLE applications (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    position VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    cv_path VARCHAR(255) NOT NULL,
    status ENUM('pending', 'reviewed', 'accepted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    KEY idx_email (email),
    KEY idx_status (status)
);
```

## Security Considerations

1. **File Uploads**: Only PDF and DOCX files are accepted, max 2MB
2. **Authentication**: Admin routes are protected with Laravel's `auth` middleware
3. **Authorization**: Ensure proper user roles/permissions if needed
4. **Validation**: All input is validated server-side
5. **CSRF Protection**: CSRF tokens are included in all forms
6. **Environment Variables**: Sensitive credentials are in `.env` (not committed to git)

## Troubleshooting

### Issue: File upload fails
- Ensure `storage/app/public` directory exists and is writable
- Run: `chmod -R 775 storage/`
- Create symbolic link: `php artisan storage:link`

### Issue: n8n webhook not receiving data
- Check `.env` has correct `N8N_WEBHOOK_URL`
- Verify n8n webhook is active and accepting POST requests
- Check Laravel logs: `storage/logs/laravel.log`
- Ensure firewall allows outgoing HTTPS requests

### Issue: Gmail SMTP authentication fails
- Verify Gmail account has 2FA enabled
- Check App Password is correct (not regular password)
- Ensure MAIL_PORT is 587 (or 465 for SSL)
- Check `MAIL_SCHEME` is 'tls' (or 'ssl' for port 465)

### Issue: 404 on routes
- Ensure routes are properly defined in `routes/web.php`
- Clear route cache: `php artisan route:clear`
- Check middleware is applied correctly

### Issue: Authentication not working
- Ensure users table exists: `php artisan migrate`
- Create test user: `php artisan tinker` → `User::create([...])`
- Check `SESSION_DRIVER=database` in `.env`

## Running the Application

### Development Server
```bash
php artisan serve
```
Application runs at: http://localhost:8000

### Build Frontend Assets (if using Vite)
```bash
npm install
npm run dev      # Development
npm run build    # Production
```

### Running Tests
```bash
php artisan test
```

## Production Deployment

Before deploying to production:

1. Set `APP_DEBUG=false` in `.env`
2. Set `APP_ENV=production`
3. Generate a new APP_KEY if needed: `php artisan key:generate`
4. Run migrations: `php artisan migrate --force`
5. Cache configuration: `php artisan config:cache`
6. Cache routes: `php artisan route:cache`
7. Optimize autoloader: `composer install --optimize-autoloader --no-dev`
8. Set proper file permissions: `chmod -R 755 storage/ bootstrap/cache/`
9. Use a real email service (Gmail, Sendgrid, etc.)
10. Use environment-specific `.env` files

## Support & Documentation

- [Laravel Documentation](https://laravel.com/docs)
- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.0)
- [n8n Documentation](https://docs.n8n.io)
- [PHPMailer Documentation](https://github.com/PHPMailer/PHPMailer)

## License

This project is provided as-is for educational and development purposes.
