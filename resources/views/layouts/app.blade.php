<!DOCTYPE html>
<html>
<head>
    <title>Loan EMI Processing</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin Panel</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    @if(session('admin_id'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.loans') }}">Loans</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.emi.index') }}">EMI</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="{{ route('admin.logout') }}">Logout ({{ session('admin_username') }})</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
