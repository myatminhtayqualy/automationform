<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class JobApplicationController extends Controller
{
    /**
     * Display the job application form.
     */
    public function index(): View
    {
        return view('job-application.form');
    }

    /**
     * Submit the job application form.
     */
    public function submit(Request $request): RedirectResponse
    {
        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'position' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'cv' => 'required|file|mimes:pdf,docx|max:2048', // 2MB max
        ], [
            'cv.mimes' => 'The CV must be a PDF or DOCX file.',
            'cv.max' => 'The CV file must not exceed 2MB.',
            'cv.required' => 'Please upload a CV file.',
        ]);

        try {
            // Store CV file
            $cvPath = $request->file('cv')->store('applications/cv', 'public');

            // Create application record
            $application = Application::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'position' => $validated['position'],
                'address' => $validated['address'],
                'cv_path' => $cvPath,
                'status' => 'pending',
            ]);

            // Send to n8n webhook
            $this->sendToN8nWebhook($application, $request->file('cv'));

            return redirect()->route('job-application.form')
                ->with('success', 'Your application has been submitted successfully. We will review it shortly.');
        } catch (\Exception $e) {
            \Log::error('Job Application Error: ' . $e->getMessage());

            return redirect()->route('job-application.form')
                ->with('error', 'An error occurred while submitting your application. Please try again.');
        }
    }

    /**
     * Send application data to n8n webhook.
     */
    private function sendToN8nWebhook(Application $application, $cvFile): void
    {
        $webhookUrl = config('services.n8n.webhook_url', 'https://n8n.allisfree.online/webhook-test/laravel-cv-submit');

        try {
            $filePath = Storage::disk('public')->path($application->cv_path);
            
            if (!file_exists($filePath)) {
                \Log::error('CV file not found at: ' . $filePath);
                return;
            }

            $response = Http::timeout(30)
                ->attach(
                    'cv',
                    file_get_contents($filePath),
                    basename($application->cv_path)
                )
                ->post($webhookUrl, [
                    'name' => $application->name,
                    'email' => $application->email,
                    'position' => $application->position,
                    'address' => $application->address,
                    'cv_filename' => basename($application->cv_path),
                    'submitted_at' => $application->created_at->toIso8601String(),
                ]);

            if (!$response->successful()) {
                \Log::warning('n8n webhook returned status: ' . $response->status());
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send to n8n webhook: ' . $e->getMessage());
            // Don't throw - allow application to be saved even if webhook fails
        }
    }
}
