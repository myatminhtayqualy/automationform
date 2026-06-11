@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Back Button -->
        <div class="col-12 mb-4">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>

        <!-- Application Details Card -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-white">
                            <h4 class="mb-1">
                                <i class="bi bi-briefcase me-2"></i>Application Details
                            </h4>
                            <small>ID: #{{ $application->id }}</small>
                        </div>
                        @switch($application->status)
                            @case('pending')
                                <span class="badge bg-warning text-dark fs-6">
                                    <i class="bi bi-hourglass-split me-1"></i>Pending
                                </span>
                                @break
                            @case('reviewed')
                                <span class="badge bg-info fs-6">
                                    <i class="bi bi-eye me-1"></i>Under Review
                                </span>
                                @break
                            @case('accepted')
                                <span class="badge bg-success fs-6">
                                    <i class="bi bi-check-circle me-1"></i>Accepted
                                </span>
                                @break
                            @case('rejected')
                                <span class="badge bg-danger fs-6">
                                    <i class="bi bi-x-circle me-1"></i>Rejected
                                </span>
                                @break
                        @endswitch
                    </div>
                </div>

                <div class="card-body p-4">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Personal Information Section -->
                    <div class="mb-5">
                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-person-badge me-2" style="color: #667eea;"></i>Personal Information
                        </h5>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="text-muted small fw-semibold">Full Name</label>
                                <p class="fs-5 fw-semibold">{{ $application->name }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-semibold">Email Address</label>
                                <p class="fs-5">
                                    <a href="mailto:{{ $application->email }}" class="text-decoration-none">
                                        {{ $application->email }}
                                    </a>
                                </p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="text-muted small fw-semibold">Position Applied For</label>
                                <p class="fs-5 fw-semibold">
                                    <span class="badge bg-light text-dark">{{ $application->position }}</span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small fw-semibold">Application Date</label>
                                <p class="fs-5">{{ $application->created_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="text-muted small fw-semibold">Current Address</label>
                            <p class="fs-5">{{ $application->address }}</p>
                        </div>
                    </div>

                    <hr>

                    <!-- CV Section -->
                    <div class="mb-5">
                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-file-pdf me-2" style="color: #667eea;"></i>CV Document
                        </h5>

                        <div class="alert alert-info mb-3">
                            <small>
                                <strong>File:</strong> {{ basename($application->cv_path) }}<br>
                                <strong>Uploaded:</strong> {{ $application->created_at->format('M d, Y') }}
                            </small>
                        </div>

                        <a href="{{ Storage::url($application->cv_path) }}" class="btn btn-primary" target="_blank">
                            <i class="bi bi-download me-2"></i>Download CV
                        </a>

                        <form action="{{ route('admin.application.resend-n8n', $application) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-info ms-2" onclick="return confirm('Resend this application data to n8n?')">
                                <i class="bi bi-arrow-repeat me-2"></i>Resend to n8n
                            </button>
                        </form>
                    </div>

                    <hr>

                    <!-- Status Update Section -->
                    <div class="mb-4">
                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-gear me-2" style="color: #667eea;"></i>Update Status
                        </h5>

                        <form action="{{ route('admin.application.update-status', $application) }}" method="POST" class="row g-3">
                            @csrf
                            @method('PUT')

                            <div class="col-md-6">
                                <label for="status" class="form-label fw-semibold">Select New Status</label>
                                <select name="status" id="status" class="form-select form-select-lg" required>
                                    <option value="pending" @selected($application->status === 'pending')>Pending Review</option>
                                    <option value="reviewed" @selected($application->status === 'reviewed')>Under Review</option>
                                    <option value="accepted" @selected($application->status === 'accepted')>Accepted</option>
                                    <option value="rejected" @selected($application->status === 'rejected')>Rejected</option>
                                </select>
                            </div>

                            <div class="col-md-6 d-flex align-items-end">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle me-2"></i>Update Status
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <!-- Quick Stats -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-graph-up me-2"></i>Application Timeline
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline-item mb-4">
                        <div class="d-flex">
                            <div class="timeline-marker bg-success"></div>
                            <div class="ms-3">
                                <p class="mb-1 fw-semibold">Application Submitted</p>
                                <small class="text-muted">{{ $application->created_at->format('M d, Y g:i A') }}</small>
                            </div>
                        </div>
                    </div>

                    @if ($application->updated_at->ne($application->created_at))
                        <div class="timeline-item">
                            <div class="d-flex">
                                <div class="timeline-marker bg-info"></div>
                                <div class="ms-3">
                                    <p class="mb-1 fw-semibold">Last Updated</p>
                                    <small class="text-muted">{{ $application->updated_at->format('M d, Y g:i A') }}</small>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Status Badge Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-flag me-2"></i>Current Status
                    </h6>
                </div>
                <div class="card-body text-center py-4">
                    @switch($application->status)
                        @case('pending')
                            <div style="font-size: 3rem; color: #ffc107;">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <h5 class="mt-3">Pending Review</h5>
                            <p class="text-muted">Waiting for admin review</p>
                            @break
                        @case('reviewed')
                            <div style="font-size: 3rem; color: #17a2b8;">
                                <i class="bi bi-eye"></i>
                            </div>
                            <h5 class="mt-3">Under Review</h5>
                            <p class="text-muted">Application is being reviewed</p>
                            @break
                        @case('accepted')
                            <div style="font-size: 3rem; color: #28a745;">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <h5 class="mt-3">Accepted</h5>
                            <p class="text-muted">Application has been accepted</p>
                            @break
                        @case('rejected')
                            <div style="font-size: 3rem; color: #dc3545;">
                                <i class="bi bi-x-circle"></i>
                            </div>
                            <h5 class="mt-3">Rejected</h5>
                            <p class="text-muted">Application has been rejected</p>
                            @break
                    @endswitch
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .timeline-marker {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .timeline-item:not(:last-child) .timeline-marker::after {
        content: '';
        display: block;
        position: absolute;
        width: 2px;
        height: 40px;
        background: #dee2e6;
        left: 9px;
        top: 20px;
    }

    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    .card-header {
        border-bottom: 1px solid #e9ecef;
    }

    .btn {
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover, .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }
</style>
@endsection
