<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Display admin dashboard with paginated applications.
     */
    public function dashboard(Request $request): View
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $perPage = $request->get('per_page', 15);

        $query = Application::query();

        // Apply search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        // Paginate results
        $applications = $query->orderByDesc('created_at')->paginate($perPage);

        return view('admin.dashboard', [
            'applications' => $applications,
            'search' => $search,
            'status' => $status,
            'totalApplications' => Application::count(),
            'pendingApplications' => Application::where('status', 'pending')->count(),
            'reviewedApplications' => Application::where('status', 'reviewed')->count(),
            'acceptedApplications' => Application::where('status', 'accepted')->count(),
            'rejectedApplications' => Application::where('status', 'rejected')->count(),
        ]);
    }

    /**
     * Display specific application details.
     */
    public function show(Application $application): View
    {
        return view('admin.application-detail', compact('application'));
    }

    /**
     * Update application status.
     */
    public function updateStatus(Request $request, Application $application)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,reviewed,accepted,rejected',
        ]);

        $application->update($validated);

        return redirect()->back()
            ->with('success', 'Application status updated successfully.');
    }

    /**
     * Resend application data to n8n webhook.
     */
    public function resendToN8n(Application $application)
    {
        try {
            $this->sendToN8nWebhook($application);

            return redirect()->back()
                ->with('success', 'Application data resent to n8n successfully.');
        } catch (\Exception $e) {
            \Log::error('Failed to resend to n8n: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to resend application data. Please check the logs.');
        }
    }

    /**
     * Send application data to n8n webhook.
     */
    private function sendToN8nWebhook(Application $application): void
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
            throw $e;
        }
    }
}
