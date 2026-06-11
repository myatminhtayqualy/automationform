# API Reference & Code Examples

## Controllers Overview

### JobApplicationController

Handles public job application form submission.

#### Methods

**`index()`**
- Returns the job application form view
- Route: `GET /application`
- Authentication: None required
- Returns: Blade view with form

Example:
```php
public function index(): View
{
    return view('job-application.form');
}
```

**`submit(Request $request)`**
- Processes form submission
- Route: `POST /application/submit`
- Authentication: None required
- Returns: Redirect with success/error message

Validation Rules:
```
name       - required|string|max:255
email      - required|email|max:255
position   - required|string|max:255
address    - required|string|max:500
cv         - required|file|mimes:pdf,docx|max:2048
```

Example:
```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|max:255',
    'position' => 'required|string|max:255',
    'address' => 'required|string|max:500',
    'cv' => 'required|file|mimes:pdf,docx|max:2048',
]);
```

**Private Method: `sendToN8nWebhook(Application $application, $cvFile)`**
- Sends application data to n8n webhook
- Includes file attachment
- Graceful error handling (logs errors but doesn't fail submission)

---

### AdminController

Manages admin dashboard and application details.

#### Methods

**`dashboard(Request $request)`**
- Route: `GET /admin/dashboard`
- Authentication: Required (auth middleware)
- Returns: Dashboard view with filtered/paginated applications

Query Parameters:
```
search  - Search by name, email, or position
status  - Filter by status (all, pending, reviewed, accepted, rejected)
per_page - Items per page (default: 15)
```

Example Usage:
```php
// With filters
GET /admin/dashboard?search=john&status=pending&per_page=20
```

**`show(Application $application)`**
- Route: `GET /admin/application/{application}`
- Authentication: Required
- Returns: Detailed application view

Example:
```php
// Route binding automatically resolves the Application model
GET /admin/application/1
```

**`updateStatus(Request $request, Application $application)`**
- Route: `PUT /admin/application/{application}/status`
- Authentication: Required
- Returns: Redirect with success message

Request Body:
```json
{
    "status": "reviewed"
}
```

Valid Status Values:
- `pending` - Initial submission
- `reviewed` - Under review by admin
- `accepted` - Application accepted
- `rejected` - Application rejected

---

## Application Model

```php
namespace App\Models;

class Application extends Model
{
    protected $fillable = [
        'name',
        'email',
        'position',
        'address',
        'cv_path',
        'status',
    ];
    
    // Get status label
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pending Review',
            'reviewed' => 'Under Review',
            'accepted' => 'Accepted',
            'rejected' => 'Rejected',
        };
    }
}
```

### Usage Examples

```php
use App\Models\Application;

// Create
$app = Application::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'position' => 'Developer',
    'address' => '123 Main St',
    'cv_path' => 'applications/cv/file.pdf',
    'status' => 'pending',
]);

// Read
$app = Application::find(1);
$apps = Application::where('status', 'pending')->get();
$count = Application::count();

// Update
$app->update(['status' => 'reviewed']);

// Delete
$app->delete();

// Get status label
echo $app->statusLabel; // "Pending Review"
```

---

## PHPMailer Helper

Located at: `App\Helpers\PHPMailerHelper`

### Configuration

First, install PHPMailer:
```bash
composer require phpmailer/phpmailer
```

Add to `.env`:
```env
GMAIL_SMTP_HOST=smtp.gmail.com
GMAIL_SMTP_PORT=587
GMAIL_SMTP_USERNAME=your-email@gmail.com
GMAIL_SMTP_PASSWORD=your-app-password
GMAIL_SMTP_ENCRYPTION=tls
```

### Methods

**`configureGmailSmtp(): self`**
- Configures SMTP with Gmail settings
- Returns self for method chaining
- Throws exception on configuration error

**`setFrom(string $email, string $name = ''): self`**
- Sets sender email and name
- Chainable

**`addTo(string $email, string $name = ''): self`**
- Adds recipient
- Chainable

**`addCC(string $email, string $name = ''): self`**
- Adds CC recipient
- Chainable

**`addBCC(string $email, string $name = ''): self`**
- Adds BCC recipient
- Chainable

**`setSubject(string $subject): self`**
- Sets email subject
- Chainable

**`setHtmlBody(string $html): self`**
- Sets HTML body
- Chainable

**`setPlainBody(string $text): self`**
- Sets alternative plain text body
- Chainable

**`addAttachment(string $path, string $name = ''): self`**
- Adds file attachment
- Chainable

**`addStringAttachment(string $content, string $filename): self`**
- Adds attachment from string content
- Chainable

**`send(): bool`**
- Sends the email
- Returns true on success
- Throws exception on failure

### Usage Example

```php
use App\Helpers\PHPMailerHelper;

try {
    $mailer = new PHPMailerHelper();
    
    $mailer->configureGmailSmtp()
        ->setFrom('noreply@yourcompany.com', 'Job Applications')
        ->addTo('candidate@example.com', 'John Doe')
        ->addCC('admin@yourcompany.com')
        ->setSubject('Application Received')
        ->setHtmlBody('
            <h2>Application Confirmation</h2>
            <p>Thank you for submitting your application!</p>
            <p>We will review it shortly and get back to you.</p>
        ')
        ->setPlainBody('Thank you for submitting your application! We will review it shortly.')
        ->send();
        
    echo "Email sent successfully!";
} catch (Exception $e) {
    echo "Failed to send email: " . $e->getMessage();
}
```

---

## n8n Webhook Integration

The application sends application data to your n8n webhook when a form is submitted.

### Webhook Request Format

**URL**: Configured in `.env` as `N8N_WEBHOOK_URL`

**Method**: POST

**Content-Type**: multipart/form-data

### Request Body

**Form Fields:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "position": "Software Developer",
    "address": "123 Main Street, City, State 12345",
    "cv_filename": "cv-john-doe.pdf",
    "submitted_at": "2025-01-15T14:30:00Z"
}
```

**File Attachment:**
- Field name: `cv`
- Type: Binary PDF or DOCX file
- Maximum size: 2MB

### Example n8n Workflow

1. **Webhook Trigger**
   - Listen for POST requests on your webhook URL
   - Extract form fields and file

2. **Process Application**
   - Save to database/CRM
   - Send confirmation email
   - Generate notification

3. **Send Email**
   ```
   To: ${body.email}
   Subject: Your Application Received
   Body: Thank you for applying for {{position}}!
   ```

4. **Save to External Service**
   - Send data to Google Sheets
   - Create record in Airtable
   - Add to Salesforce/HubSpot

5. **Notify Admin**
   - Send Slack message with applicant details
   - Create Todoist task for review

---

## Database Queries

### Common Queries

```php
use App\Models\Application;

// Get pending applications
$pending = Application::where('status', 'pending')
    ->orderByDesc('created_at')
    ->get();

// Get applications by position
$developers = Application::where('position', 'Software Developer')
    ->paginate(15);

// Search applications
$results = Application::where(function ($query) {
        $query->where('name', 'like', '%John%')
              ->orWhere('email', 'like', '%john%');
    })
    ->get();

// Count by status
$stats = [
    'pending' => Application::where('status', 'pending')->count(),
    'reviewed' => Application::where('status', 'reviewed')->count(),
    'accepted' => Application::where('status', 'accepted')->count(),
    'rejected' => Application::where('status', 'rejected')->count(),
];

// Get recently submitted
$recent = Application::orderByDesc('created_at')
    ->limit(10)
    ->get();

// Bulk update
Application::where('status', 'pending')
    ->where('created_at', '<', now()->subMonth())
    ->update(['status' => 'rejected']);
```

---

## Error Handling

### Validation Errors

The form automatically displays validation errors:

```blade
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
```

### File Upload Errors

```
- 'cv.required' => 'Please upload a CV file.'
- 'cv.mimes' => 'The CV must be a PDF or DOCX file.'
- 'cv.max' => 'The CV file must not exceed 2MB.'
```

### n8n Webhook Failures

Webhook failures are logged but don't prevent application submission:

```php
// In storage/logs/laravel.log
[2025-01-15 14:30:00] local.WARNING: n8n webhook returned status: 500
[2025-01-15 14:30:01] local.ERROR: Failed to send to n8n webhook: Connection timeout
```

### Authentication Errors

Protected routes redirect to login:
```
GET /admin/dashboard → Redirects to /login
```

---

## Session Management

The application uses database sessions (`SESSION_DRIVER=database`).

### Session Lifetime
```env
SESSION_LIFETIME=120  # 120 minutes (2 hours)
```

### Database Table
```sql
CREATE TABLE sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    ip_address VARCHAR(45),
    user_agent TEXT,
    payload LONGTEXT,
    last_activity INT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

---

## File Storage

### CV Upload Location
- **Path**: `storage/app/public/applications/cv/`
- **Public URL**: `/storage/applications/cv/{filename}`
- **Access**: Only from admin detail page

### Storage Configuration
```env
FILESYSTEM_DISK=local
```

### Create Symbolic Link
```bash
php artisan storage:link
```

---

## Logging

Application logs all important events:

**Log File**: `storage/logs/laravel.log`

### Logged Events
- Application submissions
- n8n webhook requests and responses
- Validation errors
- SMTP connection issues
- Job application controller errors

### Enable Debug Logging
```env
LOG_LEVEL=debug
```

---

## Testing

### Create Test Application
```bash
php artisan tinker

# Create test user
User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => bcrypt('password'),
]);

# Create test application
Application::create([
    'name' => 'Jane Smith',
    'email' => 'jane@example.com',
    'position' => 'Frontend Developer',
    'address' => '456 Oak Ave',
    'cv_path' => 'applications/cv/test.pdf',
    'status' => 'pending',
]);
```

### Manual Testing Checklist
- [ ] Submit application form with valid data
- [ ] Try invalid file format (should reject)
- [ ] Try file >2MB (should reject)
- [ ] Check CV stored in storage
- [ ] Log in to admin dashboard
- [ ] Search applications
- [ ] Filter by status
- [ ] View application details
- [ ] Update application status
- [ ] Check n8n webhook received data

---

## Performance Optimization

### Database Indexing
```sql
-- Already included in migration
ALTER TABLE applications ADD INDEX idx_email (email);
ALTER TABLE applications ADD INDEX idx_status (status);
```

### Query Optimization
```php
// Use pagination instead of fetching all
$apps = Application::paginate(15);  // ✓ Good

// Avoid N+1 queries
$apps = Application::with('related')->get();  // ✓ Good

// Use select to limit columns
$apps = Application::select('id', 'name', 'email')->get();  // ✓ Good
```

### Caching
```php
// Cache dashboard stats
$stats = Cache::remember('app_stats', 3600, function () {
    return [
        'total' => Application::count(),
        'pending' => Application::where('status', 'pending')->count(),
    ];
});
```

---

## Security Best Practices

1. **Keep sensitive data in `.env`** - Never commit to git
2. **Validate all inputs** - Server-side validation is required
3. **Use prepared statements** - Eloquent ORM does this automatically
4. **Enable HTTPS in production** - Use SSL certificate
5. **Regular security updates** - `composer update`
6. **Limit file upload size** - Max 2MB enforced
7. **Restrict file types** - Only PDF/DOCX allowed
8. **Use authenticated routes** - Admin routes protected with `auth` middleware

---

For more information, refer to the [SETUP_GUIDE.md](SETUP_GUIDE.md) file.
