@extends('layouts.app')

@section('title', 'Welcome | ' . config('app.name', 'University Project'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Hero Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-5 text-center">
                <div class="mb-3">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fs-6 rounded-pill">
                        🎓 University Final Year Project
                    </span>
                </div>
                <h1 class="display-5 fw-bold text-dark mb-3">Welcome to your Laravel Application</h1>
                <p class="lead text-muted col-md-9 mx-auto mb-4">
                    Your project template is ready with Blade views, clean layouts, and SQLite database support. No complex frontend build steps required.
                </p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="#quickstart" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-rocket-takeoff me-1"></i> Get Started
                    </a>
                </div>
            </div>
        </div>

        <!-- System & Environment Status Cards -->
        <div class="row g-3 mb-4" id="quickstart">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-filetype-php fs-2 text-primary me-2"></i>
                            <h5 class="card-title mb-0">PHP & Framework</h5>
                        </div>
                        <ul class="list-unstyled text-muted small mb-0">
                            <li><strong>PHP:</strong> v{{ phpversion() }}</li>
                            <li><strong>Laravel:</strong> v{{ Illuminate\Foundation\Application::VERSION }}</li>
                            <li><strong>Status:</strong> <span class="badge bg-success">Active</span></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-database-check fs-2 text-success me-2"></i>
                            <h5 class="card-title mb-0">Database</h5>
                        </div>
                        <ul class="list-unstyled text-muted small mb-0">
                            <li><strong>Driver:</strong> {{ config('database.default') }} (SQLite)</li>
                            <li>
                                <strong>Connection:</strong>
                                @php
                                    try {
                                        DB::connection()->getPdo();
                                        echo '<span class="badge bg-success">Connected</span>';
                                    } catch (\Exception $e) {
                                        echo '<span class="badge bg-danger">Disconnected</span>';
                                    }
                                @endphp
                            </li>
                            <li><strong>Migrations:</strong> Applied</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-layout-text-window-reverse fs-2 text-info me-2"></i>
                            <h5 class="card-title mb-0">Blade Templates</h5>
                        </div>
                        <ul class="list-unstyled text-muted small mb-0">
                            <li><strong>Layout:</strong> <code>resources/views/layouts/app.blade.php</code></li>
                            <li><strong>Styling:</strong> Bootstrap 5 (CDN)</li>
                            <li><strong>Build step:</strong> None required</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Next Steps Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 fw-semibold">
                    <i class="bi bi-list-check me-2 text-primary"></i>Next Steps for Your Course Project
                </h5>
            </div>
            <div class="card-body">
                <ol class="mb-0 text-muted lh-lg">
                    <li>Define your course requirements and database models (e.g. <code>php artisan make:model -mcr ...</code>).</li>
                    <li>Add new Blade templates inside <a href="file:///C:/Users/Others/Desktop/eof-project/resources/views"><code>resources/views</code></a> extending <code>layouts.app</code>.</li>
                    <li>Register web routes in <a href="file:///C:/Users/Others/Desktop/eof-project/routes/web.php"><code>routes/web.php</code></a>.</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
