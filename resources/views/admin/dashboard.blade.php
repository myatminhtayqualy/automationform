@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 d-md-block bg-light sidebar" style="min-height: 100vh;">
            <div class="position-sticky pt-3">
                <div class="px-3 mb-4">
                    <h5 class="fw-bold">
                        <i class="bi bi-speedometer2 me-2"></i>Admin Dashboard
                    </h5>
                    <small class="text-muted">{{ auth()->user()->name }}</small>
                </div>

                <hr>

                <!-- Stats Cards -->
                <div class="px-3 mb-4">
                    <h6 class="text-uppercase text-muted fw-semibold mb-3">Statistics</h6>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small">Total Applications</span>
                            <span class="badge bg-primary">{{ $totalApplications }}</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small">Pending</span>
                            <span class="badge bg-warning text-dark">{{ $pendingApplications }}</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small">Reviewed</span>
                            <span class="badge bg-info">{{ $reviewedApplications }}</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small">Accepted</span>
                            <span class="badge bg-success">{{ $acceptedApplications }}</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small">Rejected</span>
                            <span class="badge bg-danger">{{ $rejectedApplications }}</span>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Menu -->
                <ul class="nav flex-column px-3">
                    <li class="nav-item mb-2">
                        <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-layout-text-window-reverse me-2"></i>All Applications
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-10 ms-sm-auto px-md-4 pt-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2">Applications Management</h1>
                    <p class="text-muted">Manage and review job applications</p>
                </div>
                <div>
                    <a href="{{ route('job-application.form') }}" class="btn btn-outline-secondary" target="_blank">
                        <i class="bi bi-plus-circle me-2"></i>View Form
                    </a>
                </div>
            </div>

            <!-- Filters Section -->
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-3">
                        <div class="col-md-5">
                            <input 
                                type="text" 
                                name="search" 
                                class="form-control" 
                                placeholder="Search by name, email, or position..."
                                value="{{ $search }}"
                            >
                        </div>

                        <div class="col-md-4">
                            <select name="status" class="form-select">
                                <option value="all" @selected(!$status || $status === 'all')>All Statuses</option>
                                <option value="pending" @selected($status === 'pending')>Pending</option>
                                <option value="reviewed" @selected($status === 'reviewed')>Reviewed</option>
                                <option value="accepted" @selected($status === 'accepted')>Accepted</option>
                                <option value="rejected" @selected($status === 'rejected')>Rejected</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search me-2"></i>Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Applications Table -->
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Position</th>
                                <th scope="col">Status</th>
                                <th scope="col">Submitted</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($applications as $application)
                                <tr>
                                    <td><strong>#{{ $application->id }}</strong></td>
                                    <td>
                                        <i class="bi bi-person-circle me-2"></i>{{ $application->name }}
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $application->email }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ $application->position }}</span>
                                    </td>
                                    <td>
                                        @switch($application->status)
                                            @case('pending')
                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-hourglass-split me-1"></i>Pending
                                                </span>
                                                @break
                                            @case('reviewed')
                                                <span class="badge bg-info">
                                                    <i class="bi bi-eye me-1"></i>Under Review
                                                </span>
                                                @break
                                            @case('accepted')
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>Accepted
                                                </span>
                                                @break
                                            @case('rejected')
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-x-circle me-1"></i>Rejected
                                                </span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $application->created_at->format('M d, Y') }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.application.show', $application) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye me-1"></i>View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                        <p class="mt-3">No applications found.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted">
                    Showing {{ $applications->firstItem() ?? 0 }} to {{ $applications->lastItem() ?? 0 }} 
                    of {{ $applications->total() }} results
                </div>
                <nav>
                    {{ $applications->appends(request()->query())->links('pagination::bootstrap-5') }}
                </nav>
            </div>
        </main>
    </div>
</div>

<style>
    .sidebar {
        border-right: 1px solid #dee2e6;
        background-color: #f8f9fa;
    }

    .nav-link {
        color: #6c757d;
        transition: all 0.3s ease;
        border-radius: 8px;
    }

    .nav-link:hover {
        color: #667eea;
        background-color: rgba(102, 126, 234, 0.1);
    }

    .nav-link.active {
        color: #667eea;
        background-color: rgba(102, 126, 234, 0.1);
        font-weight: 600;
    }

    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }

    .badge {
        font-weight: 500;
    }
</style>
@endsection
