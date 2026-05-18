<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ERP Reports')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; }
        .sidebar { min-height: 100vh; background: #111827; }
        .sidebar a { color: #cbd5e1; text-decoration: none; display:block; padding: .75rem 1rem; border-radius: .5rem; }
        .sidebar a.active, .sidebar a:hover { background: #1f2937; color: #fff; }
        .page-shell { display: flex; }
        .content-shell { flex: 1; }
        .table td, .table th { vertical-align: middle; }
        .neg { color: #dc3545; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="page-shell">
        @include('partials.sidebar')
        <div class="content-shell">
            @include('partials.navbar')
            <main class="container-fluid py-4">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
