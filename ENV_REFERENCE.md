# 🔧 Environment Variables Reference

Complete reference for all environment variables used in the Job Application Form system.

## Table of Contents
1. [Application Settings](#application-settings)
2. [Database Configuration](#database-configuration)
3. [Email Configuration](#email-configuration)
4. [n8n Integration](#n8n-integration)
5. [Session Configuration](#session-configuration)
6. [Cache & Storage](#cache--storage)
7. [Logging](#logging)
8. [Example Configurations](#example-configurations)

---

## Application Settings

### APP_NAME
**Description**: Application name (used in emails, UI, etc.)

```env
APP_NAME=JobApplicationForm
```

### APP_ENV
**Description**: Application environment

```env
# local - Development
# production - Production
# testing - Testing
APP_ENV=local
```

### APP_DEBUG
**Description**: Enable debug mode (shows detailed errors)

```env
# true - Show detailed errors (dev only!)
# false - Hide errors (production)
APP_DEBUG=true
```

**⚠️ WARNING**: Never set to `true` in production!

### APP_KEY
**Description**: Application encryption key (auto-generated)

```env
APP_KEY=base64:YOUR_KEY_HERE
```

Generate with: `php artisan key:generate`

### APP_URL
**Description**: Application base URL

```env
APP_URL=http://localhost:8000
# or for production
APP_URL=https://yourdomain.com
```

### APP_LOCALE & APP_FALLBACK_LOCALE
**Description**: Application language settings

```env
APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US
```

---

## Database Configuration

### DB_CONNECTION
**Description**: Database driver

```env
# mysql, sqlite, pgsql, sqlserver
DB_CONNECTION=mysql
```

### DB_HOST
**Description**: Database server hostname

```env
DB_HOST=127.0.0.1
# or for remote server
DB_HOST=db.example.com
```

### DB_PORT
**Description**: Database server port

```env
DB_PORT=3306        # MySQL default
# or
DB_PORT=5432        # PostgreSQL
# or
DB_PORT=1433        # SQL Server
```

### DB_DATABASE
**Description**: Database name

```env
DB_DATABASE=automationform
```

### DB_USERNAME
**Description**: Database username

```env
DB_USERNAME=root
# or
DB_USERNAME=db_user
```

### DB_PASSWORD
**Description**: Database password

```env
DB_PASSWORD=
# Leave blank if no password, or set password
DB_PASSWORD=secure_password_here
```

---

## Email Configuration

### MAIL_MAILER
**Description**: Mail driver/mailer

```env
# log - Log to file (dev only)
# smtp - SMTP server (Gmail, Sendgrid, etc.)
# mailgun - Mailgun service
# postmark - Postmark service
# ses - AWS SES
# resend - Resend service
MAIL_MAILER=smtp
```

### MAIL_SCHEME
**Description**: Mail encryption scheme

```env
# tls - TLS encryption
# ssl - SSL encryption
# null - No encryption
MAIL_SCHEME=tls
```

### MAIL_HOST
**Description**: SMTP server hostname

```env
# Gmail
MAIL_HOST=smtp.gmail.com

# Outlook
MAIL_HOST=smtp-mail.outlook.com

# Custom server
MAIL_HOST=mail.yourdomain.com
```

### MAIL_PORT
**Description**: SMTP server port

```env
MAIL_PORT=587        # TLS default
# or
MAIL_PORT=465        # SSL default
# or
MAIL_PORT=25         # Unencrypted (not recommended)
```

### MAIL_USERNAME
**Description**: SMTP authentication username

```env
MAIL_USERNAME=your-email@gmail.com
```

### MAIL_PASSWORD
**Description**: SMTP authentication password

```env
# For Gmail: Use App Password (not your regular password)
MAIL_PASSWORD=abcd efgh ijkl mnop

# For other services: Use service password
MAIL_PASSWORD=your-service-password
```

**Gmail Setup**:
1. Enable 2-Factor Authentication
2. Go to https://myaccount.google.com/apppasswords
3. Select Mail and Windows Computer
4. Copy the generated 16-character password

### MAIL_FROM_ADDRESS
**Description**: Default "from" email address

```env
MAIL_FROM_ADDRESS=noreply@yourcompany.com
# or
MAIL_FROM_ADDRESS=hr@yourcompany.com
```

### MAIL_FROM_NAME
**Description**: Default "from" email name

```env
MAIL_FROM_NAME="Job Application System"
# or
MAIL_FROM_NAME="HR Department"
```

---

## n8n Integration

### N8N_WEBHOOK_URL
**Description**: n8n webhook endpoint for form submissions

```env
# Full webhook URL from n8n
N8N_WEBHOOK_URL=https://n8n-instance.com/webhook/abc123def456

# or with custom domain
N8N_WEBHOOK_URL=https://automation.yourcompany.com/webhook/job-applications
```

**How to get webhook URL in n8n**:
1. Create a workflow
2. Add Webhook trigger
3. Copy the webhook URL
4. Paste into this environment variable

---

## Gmail SMTP Configuration (PHPMailer)

These are used specifically for the PHPMailer helper class if you choose to use direct SMTP instead of Laravel Mail.

### GMAIL_SMTP_HOST
**Description**: Gmail SMTP hostname

```env
GMAIL_SMTP_HOST=smtp.gmail.com
```

### GMAIL_SMTP_PORT
**Description**: Gmail SMTP port

```env
GMAIL_SMTP_PORT=587        # TLS
# or
GMAIL_SMTP_PORT=465        # SSL
```

### GMAIL_SMTP_USERNAME
**Description**: Gmail email address

```env
GMAIL_SMTP_USERNAME=your-email@gmail.com
```

### GMAIL_SMTP_PASSWORD
**Description**: Gmail App Password

```env
# Use App Password from https://myaccount.google.com/apppasswords
GMAIL_SMTP_PASSWORD=abcd efgh ijkl mnop
```

### GMAIL_SMTP_ENCRYPTION
**Description**: Gmail SMTP encryption

```env
GMAIL_SMTP_ENCRYPTION=tls
# or
GMAIL_SMTP_ENCRYPTION=ssl
```

---

## Session Configuration

### SESSION_DRIVER
**Description**: Session storage driver

```env
# file - Store in files
# database - Store in database
# cache - Store in cache
# cookie - Store in cookie
SESSION_DRIVER=database
```

### SESSION_LIFETIME
**Description**: Session lifetime in minutes

```env
SESSION_LIFETIME=120        # 2 hours
# or
SESSION_LIFETIME=1440       # 24 hours
```

### SESSION_ENCRYPT
**Description**: Encrypt session data

```env
SESSION_ENCRYPT=false
# or
SESSION_ENCRYPT=true        # Production recommended
```

---

## Cache & Storage

### CACHE_STORE
**Description**: Cache driver

```env
# file, database, redis, memcached, array, dynamodb
CACHE_STORE=database
```

### FILESYSTEM_DISK
**Description**: Default filesystem disk

```env
FILESYSTEM_DISK=local
# or
FILESYSTEM_DISK=s3          # For AWS S3
```

### BROADCAST_CONNECTION
**Description**: Broadcasting driver

```env
BROADCAST_CONNECTION=log
```

### QUEUE_CONNECTION
**Description**: Queue driver

```env
# sync - Immediate execution
# database - Store in database
# redis - Use Redis
# sqs - AWS SQS
QUEUE_CONNECTION=database
```

---

## Logging

### LOG_CHANNEL
**Description**: Logging channel

```env
LOG_CHANNEL=stack
```

### LOG_STACK
**Description**: Log file stack

```env
LOG_STACK=single
# or
LOG_STACK=daily          # Daily rotation
```

### LOG_LEVEL
**Description**: Logging level

```env
# emergency, alert, critical, error, warning, notice, info, debug
LOG_LEVEL=debug
# or for production
LOG_LEVEL=error
```

---

## Example Configurations

### Local Development
```env
APP_NAME=JobApplicationForm
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=automationform
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120

MAIL_MAILER=log

N8N_WEBHOOK_URL=http://localhost:5678/webhook/job-applications

CACHE_STORE=database
LOG_LEVEL=debug
```

### Production with Gmail SMTP
```env
APP_NAME=Job Application System
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=db.yourdomain.com
DB_PORT=3306
DB_DATABASE=prod_automationform
DB_USERNAME=app_user
DB_PASSWORD=strong_password_here

SESSION_DRIVER=database
SESSION_LIFETIME=1440
SESSION_ENCRYPT=true

MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=noreply@yourdomain.com
MAIL_PASSWORD=your-app-password-from-google
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="Job Applications"

N8N_WEBHOOK_URL=https://n8n.yourdomain.com/webhook/applications

CACHE_STORE=redis
LOG_LEVEL=error
```

### Local Development with n8n Docker
```env
APP_NAME=JobApplicationForm
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=automationform
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=log

N8N_WEBHOOK_URL=http://n8n:5678/webhook/job-applications

LOG_LEVEL=debug
```

### Testing
```env
APP_ENV=testing
APP_DEBUG=false
APP_KEY=base64:test-key-here

DB_CONNECTION=sqlite
DB_DATABASE=:memory:

SESSION_DRIVER=array
CACHE_STORE=array
QUEUE_CONNECTION=sync

MAIL_MAILER=log
```

---

## Environment Variable Rules

### Required Variables
Must always be set:
- `APP_KEY`
- `APP_ENV`
- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`
- `N8N_WEBHOOK_URL`

### Conditional Variables
Set based on your configuration:
- `MAIL_*` - Only if using email
- `GMAIL_SMTP_*` - Only if using PHPMailer
- `SESSION_*` - Configure based on session driver

### Optional Variables
Can be left at defaults:
- `APP_LOCALE`
- `LOG_LEVEL`
- `CACHE_STORE`

---

## Validation

To check if your `.env` is properly configured:

```bash
# Check app key is set
php artisan key:generate --force

# Test database connection
php artisan migrate --dry-run

# Verify configuration
php artisan config:show
```

---

## Security Best Practices

1. **Never commit `.env` to git**
   ```bash
   # In .gitignore (should already be there)
   .env
   .env.*.php
   ```

2. **Use strong database passwords**
   ```env
   # Bad
   DB_PASSWORD=123456
   
   # Good
   DB_PASSWORD=k8@mP#9$xL2&qZ7vN
   ```

3. **Keep APP_DEBUG=false in production**
   ```env
   # Development
   APP_DEBUG=true
   
   # Production
   APP_DEBUG=false
   ```

4. **Use App Passwords for Gmail**
   ```env
   # Never use your actual Gmail password
   # Always use App Password from https://myaccount.google.com/apppasswords
   ```

5. **Rotate secrets regularly**
   ```bash
   # Generate new app key
   php artisan key:generate
   
   # Update credentials every 90 days
   ```

6. **Use HTTPS URLs in production**
   ```env
   # Development
   APP_URL=http://localhost:8000
   
   # Production
   APP_URL=https://yourdomain.com
   ```

---

## Troubleshooting

### Database Connection Failed
Check:
- `DB_HOST` is correct
- `DB_PORT` is correct (3306 for MySQL)
- Database exists: `DB_DATABASE`
- User credentials: `DB_USERNAME`, `DB_PASSWORD`
- MySQL is running

### Email Not Sending
Check:
- `MAIL_MAILER=smtp` is set
- `MAIL_HOST=smtp.gmail.com` for Gmail
- `MAIL_PORT=587` for TLS
- `MAIL_USERNAME` is a valid email
- `MAIL_PASSWORD` is an App Password (not regular password)
- 2FA is enabled on Gmail account

### n8n Webhook Not Receiving
Check:
- `N8N_WEBHOOK_URL` is correct
- Webhook is active in n8n
- n8n server is accessible
- Firewall allows outgoing HTTPS

### Session Issues
Check:
- `SESSION_DRIVER=database` requires sessions table
- Run: `php artisan session:table` then `php artisan migrate`
- Database connection is working

---

For more information, see:
- [SETUP_GUIDE.md](SETUP_GUIDE.md)
- [QUICKSTART.md](QUICKSTART.md)
- [Laravel Configuration](https://laravel.com/docs/configuration)
