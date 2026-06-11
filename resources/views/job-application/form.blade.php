@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h2 class="mb-0 text-white">
                        <i class="bi bi-briefcase me-2"></i>Job Application Form
                    </h2>
                </div>

                <div class="card-body p-5">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Validation Errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('job-application.submit') }}" method="POST" enctype="multipart/form-data" novalidate class="needs-validation">
                        @csrf

                        <!-- Full Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">
                                <i class="bi bi-person me-2"></i>Full Name
                            </label>
                            <input 
                                type="text" 
                                class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                id="name" 
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Enter your full name"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Address -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">
                                <i class="bi bi-envelope me-2"></i>Email Address
                            </label>
                            <input 
                                type="email" 
                                class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                id="email" 
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="your.email@example.com"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Position Applying For -->
                        <div class="mb-4">
                            <label for="position" class="form-label fw-semibold">
                                <i class="bi bi-briefcase-fill me-2"></i>Position Applying For
                            </label>
                            <select 
                                class="form-select form-select-lg @error('position') is-invalid @enderror" 
                                id="position" 
                                name="position"
                                required
                            >
                                <option value="" disabled selected>Select a position</option>
                                <option value="Software Developer" @selected(old('position') === 'Software Developer')>Software Developer</option>
                                <option value="Full Stack Developer" @selected(old('position') === 'Full Stack Developer')>Full Stack Developer</option>
                                <option value="Frontend Engineer" @selected(old('position') === 'Frontend Engineer')>Frontend Engineer</option>
                                <option value="Backend Engineer" @selected(old('position') === 'Backend Engineer')>Backend Engineer</option>
                                <option value="DevOps Engineer" @selected(old('position') === 'DevOps Engineer')>DevOps Engineer</option>
                                <option value="QA Engineer" @selected(old('position') === 'QA Engineer')>QA Engineer</option>
                                <option value="Project Manager" @selected(old('position') === 'Project Manager')>Project Manager</option>
                                <option value="Other" @selected(old('position') === 'Other')>Other</option>
                            </select>
                            @error('position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div class="mb-4">
                            <label for="address" class="form-label fw-semibold">
                                <i class="bi bi-geo-alt me-2"></i>Current Address
                            </label>
                            <textarea 
                                class="form-control form-control-lg @error('address') is-invalid @enderror" 
                                id="address" 
                                name="address"
                                rows="3"
                                placeholder="Enter your current address"
                                required
                            >{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- CV Upload -->
                        <div class="mb-4">
                            <label for="cv" class="form-label fw-semibold">
                                <i class="bi bi-file-pdf me-2"></i>Upload CV
                            </label>
                            <div class="input-group input-group-lg">
                                <input 
                                    type="file" 
                                    class="form-control @error('cv') is-invalid @enderror" 
                                    id="cv" 
                                    name="cv"
                                    accept=".pdf,.docx"
                                    required
                                >
                                <label class="input-group-text" for="cv">Browse</label>
                                @error('cv')
                                    <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="form-text text-muted d-block mt-2">
                                <i class="bi bi-info-circle me-1"></i>Accepted formats: PDF, DOCX. Maximum size: 2MB
                            </small>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" class="btn btn-lg btn-primary fw-semibold" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                                <i class="bi bi-send me-2"></i>Submit Application
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">
                    <p class="text-muted text-center mb-0">
                        <small>Your information is secure and will only be used for recruitment purposes.</small>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }

    .form-control, .form-select {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn {
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    }
</style>
@endsection
