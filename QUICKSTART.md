# Job Application Form - Quick Start Guide

A production-ready Laravel application for managing job applications with n8n webhook integration, admin authentication, and Bootstrap 5 UI.

## 🚀 Quick Start (5 minutes)

### Prerequisites
- PHP 8.1+
- Composer
- MySQL/MariaDB
- Basic Laravel knowledge

### 1. Install Dependencies
```bash
composer install
```

### 2. Setup Database
```bash
# Create database (or run migrations with existing DB)
php artisan migrate
```

### 3. Create Admin User
```bash
php artisan tinker

# In tinker:
User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'email_verified_at' => now(),
]);

# Press Ctrl+D to exit
```

### 4. Configure Environment
Update `.env` file:

```env
# n8n Webhook (required for form submissions to be sent to n8n)
N8N_WEBHOOK_URL=https://your-n8n-instance.com/webhook/your-webhook-id

# Gmail SMTP (optional, for email sending)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password  # Use App Password, not regular password
MAIL_FROM_ADDRESS=your-email@gmail.com
```

### 5. Start Development Server
```bash
php artisan serve
```

Visit: http://localhost:8000

## 📍 URLs

| Route | URL | Purpose |
|-------|-----|---------|
| Public Form | `/application` | Job application form |
| Admin Login | `/login` | Admin authentication |
| Admin Dashboard | `/admin/dashboard` | View applications |
| Application Details | `/admin/application/{id}` | View specific application |

## 🔧 Configuration Reference

### Environment Variables (.env)

**Database**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=automationform
DB_USERNAME=root
DB_PASSWORD=
```

**n8n Webhook**
```env
N8N_WEBHOOK_URL=https://your-n8n-instance.com/webhook/webhook-id
```

**Gmail SMTP** (for Laravel Mail)
```env
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME=Job Application System
```

**Gmail SMTP Configuration** (for PHPMailer)
```env
GMAIL_SMTP_HOST=smtp.gmail.com
GMAIL_SMTP_PORT=587
GMAIL_SMTP_USERNAME=your-email@gmail.com
GMAIL_SMTP_PASSWORD=your-app-password
GMAIL_SMTP_ENCRYPTION=tls
```

### Getting Gmail App Password

1. Enable 2-Factor Authentication: https://myaccount.google.com/security
2. Go to App Passwords: https://myaccount.google.com/apppasswords
3. Select "Mail" and "Windows Computer"
4. Copy the generated password (16 characters)
5. Use this in `.env` `MAIL_PASSWORD` and `GMAIL_SMTP_PASSWORD`

## 📁 Project Structure

```
app/
├── Http/Controllers/
│   ├── JobApplicationController.php       # Form handling
│   └── AdminController.php                # Admin dashboard
├── Models/
│   └── Application.php                    # Application model
├── Helpers/
│   └── PHPMailerHelper.php                # Gmail SMTP helper
database/
├── migrations/
│   └── 2025_01_15_create_applications_table.php
config/
├── services.php                            # Service credentials
resources/views/
├── job-application/
│   └── form.blade.php                     # Public form
├── admin/
│   ├── dashboard.blade.php                # Dashboard
│   └── application-detail.blade.php       # Details page
routes/
└── web.php                                 # Routes
```

## ✨ Features

✅ **Public Application Form**
- Clean Bootstrap 5 UI
- File upload (PDF/DOCX, max 2MB)
- Real-time validation
- Success/error messages

✅ **n8n Integration**
- Automatic webhook POST on submission
- Sends form data + CV file
- Error handling & logging

✅ **Admin Dashboard**
- Protected with authentication
- Paginated application list
- Search by name/email/position
- Filter by status
- View detailed application

✅ **Email Capabilities**
- Laravel Mail with Gmail SMTP
- PHPMailer helper for direct SMTP
- Easily send confirmations

## 🔐 Authentication

- Uses Laravel's built-in authentication
- Login at `/login`
- Admin routes protected with `auth` middleware
- User table auto-created by migration

### Default Login Credentials
```
Email: admin@example.com
Password: password
```

## 📊 Admin Dashboard Features

- **Statistics**: Quick count by status
- **Search**: By name, email, or position
- **Filter**: By application status
- **Pagination**: 15 items per page
- **View Details**: Full applicant information
- **Download CV**: Direct file download
- **Update Status**: Change application status
- **Timeline**: Submission and update history

## 🔄 Application Workflow

1. **User submits form** → `/application` POST
2. **CV file stored** → `storage/app/public/applications/cv/`
3. **Data saved to DB** → `applications` table
4. **n8n webhook called** → Form data + CV file sent
5. **Admin reviews** → `/admin/dashboard`
6. **Status updated** → pending → reviewed → accepted/rejected

## 📧 n8n Webhook Format

The webhook receives:

```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "position": "Developer",
    "address": "123 Main St",
    "cv_filename": "cv-john-doe.pdf",
    "submitted_at": "2025-01-15T14:30:00Z"
}
```

Plus the CV file as multipart attachment named `cv`.

## 🛠️ Common Tasks

### Send Email to Applicant
```php
use Illuminate\Support\Facades\Mail;

Mail::to($application->email)
    ->send(new \App\Mail\ApplicationConfirmation($application));
```

### Use PHPMailer (without Laravel Mail)
```php
use App\Helpers\PHPMailerHelper;

$mailer = new PHPMailerHelper();
$mailer->configureGmailSmtp()
    ->setFrom('noreply@company.com')
    ->addTo($application->email)
    ->setSubject('Application Received')
    ->setHtmlBody('<h1>Thank you!</h1>')
    ->send();
```

### Query Applications
```php
use App\Models\Application;

// All pending
$pending = Application::where('status', 'pending')->get();

// Search
$results = Application::where('name', 'like', '%John%')->get();

// Paginate
$page = Application::paginate(15);

// Count by status
$stats = Application::groupBy('status')->selectRaw('status, count(*) as count')->pluck('count', 'status');
```

### Create Admin User Programmatically
```bash
php artisan tinker

User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => bcrypt('secure_password'),
    'email_verified_at' => now(),
]);
```

## 🐛 Troubleshooting

| Issue | Solution |
|-------|----------|
| **404 on routes** | Run `php artisan route:clear` |
| **File upload fails** | Run `php artisan storage:link` and `chmod -R 775 storage/` |
| **n8n not receiving** | Check `N8N_WEBHOOK_URL` in `.env` and firewall rules |
| **Gmail auth fails** | Use App Password (not regular password) with 2FA enabled |
| **Login doesn't work** | Create user with `php artisan tinker` |
| **403 Forbidden** | Check file permissions: `chmod -R 755 storage/` |

## 📚 Full Documentation

- **Setup Guide**: See [SETUP_GUIDE.md](SETUP_GUIDE.md)
- **API Reference**: See [API_REFERENCE.md](API_REFERENCE.md)
- **Laravel Docs**: https://laravel.com/docs
- **Bootstrap Docs**: https://getbootstrap.com/docs/5.0

## 📋 Deployment Checklist

Before going to production:

- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_ENV=production`
- [ ] Generate new `APP_KEY`: `php artisan key:generate`
- [ ] Run migrations: `php artisan migrate --force`
- [ ] Configure real email service (Gmail, Sendgrid, etc.)
- [ ] Set `N8N_WEBHOOK_URL` to production URL
- [ ] Cache config: `php artisan config:cache`
- [ ] Cache routes: `php artisan route:cache`
- [ ] Set file permissions: `chmod -R 755 storage/ bootstrap/cache/`
- [ ] Enable HTTPS/SSL
- [ ] Set up regular backups
- [ ] Monitor logs: `storage/logs/laravel.log`

## 📞 Support

For issues or questions:
1. Check [SETUP_GUIDE.md](SETUP_GUIDE.md) troubleshooting section
2. Review [API_REFERENCE.md](API_REFERENCE.md) for code examples
3. Check `storage/logs/laravel.log` for errors
4. Verify `.env` configuration

## 📄 License

This project is provided as-is for development and educational purposes.

---

**Ready to start?** Visit http://localhost:8000/application to submit an application!
