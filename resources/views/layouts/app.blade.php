<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Absensi Security') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --security-navy: #0f2744;
            --security-blue: #1a4b8c;
            --security-accent: #f0a500;
        }
        body {
            background: linear-gradient(135deg, #0f2744 0%, #1a4b8c 50%, #0d1b2a 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .app-navbar {
            background: rgba(15, 39, 68, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--security-accent);
        }
        .main-card {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: none;
        }
        .card-header-custom {
            background: var(--security-navy);
            color: white;
            border-radius: 16px 16px 0 0 !important;
            padding: 1.25rem 1.5rem;
        }
        .badge-security {
            background: var(--security-accent);
            color: #0f2744;
        }
        .btn-absen {
            background: var(--security-accent);
            border: none;
            color: #0f2744;
            font-weight: 700;
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
        }
        .btn-absen:hover:not(:disabled) {
            background: #ffc233;
            color: #0f2744;
        }
        .btn-absen:disabled {
            opacity: 0.6;
        }
        #webcam, #photoPreview {
            width: 100%;
            max-width: 400px;
            border-radius: 12px;
            border: 3px solid var(--security-navy);
            background: #000;
        }
        .status-box {
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .status-open { background: #d1e7dd; border: 1px solid #badbcc; color: #0f5132; }
        .status-closed { background: #f8d7da; border: 1px solid #f5c2c7; color: #842029; }
        .status-wait { background: #fff3cd; border: 1px solid #ffecb5; color: #664d03; }
        .info-label { font-size: 0.8rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-value { font-weight: 600; color: var(--security-navy); }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-dark app-navbar mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('attendance.index') }}">
                <i class="bi bi-shield-check me-2"></i>Absensi Security GPA
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('attendance.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-camera-video"></i> Absensi
                </a>
                <a href="{{ route('attendance.history') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-clock-history"></i> Riwayat
                </a>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
