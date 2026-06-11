# Code Examples & Integration Patterns

## Table of Contents
1. [Form Submission Examples](#form-submission)
2. [Admin Dashboard Examples](#admin-dashboard)
3. [Email Sending Examples](#email-sending)
4. [n8n Webhook Examples](#n8n-webhook)
5. [Database Query Examples](#database-queries)
6. [Error Handling Examples](#error-handling)

---

## Form Submission Examples

### Example 1: Standard Form Submission
```php
// In JobApplicationController@submit
public function submit(Request $request): RedirectResponse
{
    // Validate
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'position' => 'required|string',
        'address' => 'required|string',
        'cv' => 'required|file|mimes:pdf,docx|max:2048',
    ]);

    // Store CV
    $cvPath = $request->file('cv')->store('applications/cv', 'public');

    // Save application
    $application = Application::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'position' => $validated['position'],
        'address' => $validated['address'],
        'cv_path' => $cvPath,
        'status' => 'pending',
    ]);

    return redirect()->route('job-application.form')
        ->with('success', 'Application submitted successfully!');
}
```

### Example 2: Handle Multiple File Uploads
```php
// Extension: Allow multiple files
$request->validate([
    'cv' => 'required|file|mimes:pdf,docx',
    'cover_letter' => 'nullable|file|mimes:pdf,docx',
    'portfolio' => 'nullable|file|mimes:pdf,zip',
]);

$cvPath = $request->file('cv')->store('applications/cv', 'public');
$letterPath = $request->file('cover_letter')?->store('applications/letters', 'public');
$portfolioPath = $request->file('portfolio')?->store('applications/portfolio', 'public');

$application = Application::create([
    'name' => $request->name,
    'email' => $request->email,
    'position' => $request->position,
    'address' => $request->address,
    'cv_path' => $cvPath,
    'cover_letter_path' => $letterPath,
    'portfolio_path' => $portfolioPath,
]);
```

### Example 3: Form Validation with Custom Messages
```php
$validated = $request->validate(
    [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:applications',
        'position' => 'required|in:Developer,Designer,Manager',
        'cv' => 'required|file|mimes:pdf,docx|max:2048',
    ],
    [
        'name.required' => 'Your full name is required.',
        'email.unique' => 'An application from this email already exists.',
        'position.in' => 'Please select a valid position.',
        'cv.mimes' => 'CV must be PDF or Word document.',
        'cv.max' => 'CV file must be smaller than 2MB.',
    ]
);
```

---

## Admin Dashboard Examples

### Example 1: Dashboard with Statistics
```php
// In AdminController@dashboard
public function dashboard(): View
{
    return view('admin.dashboard', [
        'applications' => Application::paginate(15),
        'totalApplications' => Application::count(),
        'pendingCount' => Application::where('status', 'pending')->count(),
        'reviewedCount' => Application::where('status', 'reviewed')->count(),
        'acceptedCount' => Application::where('status', 'accepted')->count(),
        'rejectedCount' => Application::where('status', 'rejected')->count(),
    ]);
}
```

### Example 2: Advanced Filtering & Search
```php
public function dashboard(Request $request): View
{
    $query = Application::query();

    // Search filter
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('position', 'like', "%{$search}%");
        });
    }

    // Status filter
    if ($request->filled('status') && $request->status !== 'all') {
        $query->where('status', $request->status);
    }

    // Date range filter
    if ($request->filled('from_date')) {
        $query->whereDate('created_at', '>=', $request->from_date);
    }
    if ($request->filled('to_date')) {
        $query->whereDate('created_at', '<=', $request->to_date);
    }

    $applications = $query->orderByDesc('created_at')->paginate(20);

    return view('admin.dashboard', compact('applications'));
}
```

### Example 3: Bulk Status Update
```php
// In AdminController
public function bulkUpdateStatus(Request $request)
{
    $validated = $request->validate([
        'application_ids' => 'required|array|min:1',
        'status' => 'required|in:pending,reviewed,accepted,rejected',
    ]);

    Application::whereIn('id', $validated['application_ids'])
        ->update(['status' => $validated['status']]);

    return redirect()->back()
        ->with('success', count($validated['application_ids']) . ' applications updated!');
}
```

---

## Email Sending Examples

### Example 1: Send Confirmation Email (Laravel Mail)
```php
// Create mail class
php artisan make:mail ApplicationConfirmation

// In app/Mail/ApplicationConfirmation.php
<?php
namespace App\Mail;

use App\Models\Application;
use Illuminate\Mail\Mailable;

class ApplicationConfirmation extends Mailable
{
    public function __construct(public Application $application) {}

    public function envelope()
    {
        return new Envelope(
            subject: 'Application Received - ' . $this->application->position,
        );
    }

    public function content()
    {
        return new Content(
            view: 'emails.application-confirmation',
        );
    }
}

// In controller
Mail::to($application->email)->send(new ApplicationConfirmation($application));
```

### Example 2: Send Email with PHPMailer
```php
use App\Helpers\PHPMailerHelper;

$mailer = new PHPMailerHelper();

try {
    $mailer->configureGmailSmtp()
        ->setFrom('noreply@yourcompany.com', 'Job Applications')
        ->addTo($application->email, $application->name)
        ->setSubject('Your Application Received')
        ->setHtmlBody('<h2>Thank You!</h2><p>We received your application for ' . $application->position . '.</p>')
        ->setPlainBody('Thank you for applying!')
        ->send();
        
    \Log::info('Confirmation email sent to ' . $application->email);
} catch (Exception $e) {
    \Log::error('Failed to send email: ' . $e->getMessage());
}
```

### Example 3: Send to Multiple Recipients
```php
use App\Helpers\PHPMailerHelper;

$mailer = new PHPMailerHelper();
$mailer->configureGmailSmtp()
    ->setFrom('noreply@company.com', 'HR Department')
    ->addTo($application->email)                      // Applicant
    ->addCC('hr@company.com')                        // HR Team
    ->addCC('manager@company.com')                   // Manager
    ->addBCC('archive@company.com')                  // Archive
    ->setSubject('Application Confirmation')
    ->setHtmlBody($this->getEmailTemplate($application))
    ->addAttachment(storage_path('app/public/' . $application->cv_path))
    ->send();
```

### Example 4: Send Rejection Email
```php
// Add to AdminController
public function sendRejectionEmail(Application $application)
{
    $templatePath = resource_path('views/emails/rejection-template.html');
    $template = file_get_contents($templatePath);
    
    $html = str_replace([
        '{{name}}',
        '{{position}}',
    ], [
        $application->name,
        $application->position,
    ], $template);

    Mail::to($application->email)
        ->send(new GenericEmail($html, 'Application Status Update'));

    $application->update(['status' => 'rejected']);
    
    return redirect()->back()->with('success', 'Rejection email sent.');
}
```

---

## n8n Webhook Examples

### Example 1: Basic n8n Workflow
```
Webhook Trigger
    ↓
    Extract Body (JSON)
    ↓
    Set (Process Data)
    ↓
    IF: Status check
    ├─ Send Email (Confirmation)
    ├─ Create Google Sheet Row
    └─ Send Slack Message
```

### Example 2: n8n Webhook with File Processing
```
Webhook Trigger (multipart/form-data)
    ↓
    Extract CV File
    ↓
    Binary to Text (Extract text from PDF)
    ↓
    Send to Claude AI (Analyze CV)
    ↓
    Score and Save Results
    ↓
    Send to Admin Dashboard
```

### Example 3: Multi-Destination n8n Workflow
```
Webhook Trigger (Application Data + CV)
    ↓
    Parse Form Data
    ├─ Branch 1: Save to Database
    ├─ Branch 2: Send Email Confirmation
    ├─ Branch 3: Create CRM Record (Salesforce/HubSpot)
    ├─ Branch 4: Add to Google Sheets
    └─ Branch 5: Post to Slack #hiring
    ↓
    Return Success Response (200 OK)
```

### Example 4: Error Handling in n8n
```
Webhook Trigger
    ↓
    Try Block:
        ├─ Process Data
        └─ Send to CRM
    ↓
    Catch Block:
        ├─ Log Error
        ├─ Send Alert to Slack
        └─ Notify Admin Email
    ↓
    Finally Block:
        └─ Return Response (success/error)
```

---

## Database Query Examples

### Example 1: Advanced Search
```php
use App\Models\Application;

$applications = Application::query()
    ->where('status', 'pending')
    ->where(function ($query) {
        $query->where('name', 'like', '%john%')
              ->orWhere('email', 'like', '%john%');
    })
    ->whereIn('position', ['Developer', 'Designer'])
    ->whereBetween('created_at', [now()->startOfMonth(), now()])
    ->orderByDesc('created_at')
    ->paginate(15);
```

### Example 2: Statistics & Reporting
```php
// Count by status
$by_status = Application::groupBy('status')
    ->selectRaw('status, count(*) as count')
    ->pluck('count', 'status');

// Count by position
$by_position = Application::groupBy('position')
    ->selectRaw('position, count(*) as count')
    ->orderByRaw('count desc')
    ->pluck('count', 'position');

// Average processing time
$avg_time = Application::where('status', 'accepted')
    ->selectRaw('AVG(UNIX_TIMESTAMP(updated_at) - UNIX_TIMESTAMP(created_at)) / 3600 as hours')
    ->value('hours');

// Recent applications
$recent = Application::orderByDesc('created_at')->limit(5)->get();
```

### Example 3: Batch Operations
```php
// Bulk update old pending applications
Application::where('status', 'pending')
    ->where('created_at', '<', now()->subDays(30))
    ->update(['status' => 'rejected']);

// Bulk delete old rejected applications
Application::where('status', 'rejected')
    ->where('created_at', '<', now()->subMonths(3))
    ->delete();

// Bulk email pending applicants
$pending = Application::where('status', 'pending')->get();
foreach ($pending as $app) {
    Mail::to($app->email)->send(new PendingReviewReminder($app));
}
```

### Example 4: Export Data
```php
// Export to CSV
$applications = Application::all();

$csv = "Name,Email,Position,Status,Submitted\n";
foreach ($applications as $app) {
    $csv .= "{$app->name},{$app->email},{$app->position},{$app->status},{$app->created_at}\n";
}

return response($csv, 200, [
    'Content-Type' => 'text/csv',
    'Content-Disposition' => 'attachment; filename="applications.csv"',
]);
```

---

## Error Handling Examples

### Example 1: Try-Catch in Controller
```php
public function submit(Request $request): RedirectResponse
{
    try {
        $validated = $request->validate([...]);
        $cvPath = $request->file('cv')->store('applications/cv', 'public');
        
        $application = Application::create([...]);
        
        $this->sendToN8nWebhook($application, $request->file('cv'));
        
        return redirect()->route('job-application.form')
            ->with('success', 'Application submitted!');
            
    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->errors());
        
    } catch (\Exception $e) {
        \Log::error('Application submission failed: ' . $e->getMessage());
        return redirect()->back()
            ->with('error', 'Something went wrong. Please try again.');
    }
}
```

### Example 2: Validation Error Display
```blade
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>Validation Errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
```

### Example 3: File Upload Error Handling
```php
$request->validate([
    'cv' => 'required|file|mimes:pdf,docx|max:2048',
], [
    'cv.required' => 'CV file is required',
    'cv.file' => 'Please upload a valid file',
    'cv.mimes' => 'File must be PDF or Word document',
    'cv.max' => 'File size cannot exceed 2MB',
]);
```

### Example 4: API Error Response
```php
// In routes/api.php or API controller
Route::post('/submit', function (Request $request) {
    try {
        // Process...
        return response()->json(['success' => true, 'message' => 'Submitted'], 200);
        
    } catch (\ValidationException $e) {
        return response()->json(['errors' => $e->errors()], 422);
        
    } catch (\Exception $e) {
        return response()->json(['error' => 'Server error'], 500);
    }
});
```

---

## Practical Integration Scenarios

### Scenario 1: Automatic Status Update Based on CV Analysis
```php
// In n8n workflow:
// 1. Receive application
// 2. Extract CV text
// 3. Use AI to analyze
// 4. Call Laravel endpoint to update status

// Create API endpoint:
Route::post('/api/applications/{id}/analyze', function ($id, Request $request) {
    $app = Application::findOrFail($id);
    $score = $request->score; // From AI analysis
    
    if ($score > 80) {
        $app->status = 'accepted';
    } elseif ($score > 60) {
        $app->status = 'reviewed';
    } else {
        $app->status = 'rejected';
    }
    
    $app->analysis_score = $score;
    $app->save();
    
    return response()->json(['success' => true]);
})->middleware('api');
```

### Scenario 2: Send Auto-Reply Email on Submission
```php
// After application is created:
Mail::to($application->email)
    ->queue(new ApplicationReceivedConfirmation($application));

// View: resources/views/emails/application-received.blade.php
<html>
    <body>
        <h1>Dear {{ $application->name }},</h1>
        <p>Thank you for applying for the position of <strong>{{ $application->position }}</strong>.</p>
        <p>We have received your application and will review it shortly.</p>
        <p>Application ID: <code>{{ $application->id }}</code></p>
        <p>Best regards,<br>HR Team</p>
    </body>
</html>
```

### Scenario 3: Export to External CRM
```php
// Webhook handler that pushes to Salesforce/HubSpot:

$application = Application::find($id);

$crm_service = new SalesforceService(env('SALESFORCE_API_KEY'));

$crm_service->createLead([
    'FirstName' => explode(' ', $application->name)[0],
    'LastName' => explode(' ', $application->name)[1] ?? '',
    'Email' => $application->email,
    'Phone' => $application->phone ?? '',
    'Description' => "Applied for: {$application->position}",
    'LeadSource' => 'Website',
    'Company' => 'Job Application',
]);

$application->update(['crm_id' => $lead->id]);
```

---

For more detailed examples, check:
- [API_REFERENCE.md](API_REFERENCE.md) - Controller methods
- [SETUP_GUIDE.md](SETUP_GUIDE.md) - Configuration & setup
- [QUICKSTART.md](QUICKSTART.md) - Getting started
