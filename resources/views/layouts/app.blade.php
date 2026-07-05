<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Student Management System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        #sidebar-wrapper { min-height: 100vh; }
        .sidebar-heading { padding: 1rem; }
        .list-group-item { border: none; border-radius: 0; }
        .list-group-item:hover { background: #343a40 !important; }
        #page-content-wrapper { min-width: 0; width: 100%; }
        .navbar { padding: 0.5rem 1rem; }
        .card-dashboard { transition: 0.3s; }
        .card-dashboard:hover { transform: translateY(-5px); box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .badge-status { font-size: 0.8rem; }
        .table th, .table td { vertical-align: middle; }
        .passport-thumb { width: 40px; height: 40px; object-fit: cover; border-radius: 50%; }
        .profile-passport { width: 150px; height: 150px; object-fit: cover; border-radius: 50%; }
        .breadcrumb { background: transparent; padding: 0.5rem 0; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="bg-dark text-white" id="sidebar-wrapper" style="min-width: 250px;">
            <div class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold text-uppercase border-bottom">
                <i class="bi bi-mortarboard-fill me-2"></i>SMS
            </div>
            <div class="list-group list-group-flush my-3">
                <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action bg-transparent text-white {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a href="{{ route('faculties.index') }}" class="list-group-item list-group-item-action bg-transparent text-white {{ request()->routeIs('faculties*') ? 'active' : '' }}">
                    <i class="bi bi-building me-2"></i>Faculties
                </a>
                <a href="{{ route('departments.index') }}" class="list-group-item list-group-item-action bg-transparent text-white {{ request()->routeIs('departments*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3 me-2"></i>Departments
                </a>
                <a href="{{ route('programmes.index') }}" class="list-group-item list-group-item-action bg-transparent text-white {{ request()->routeIs('programmes*') ? 'active' : '' }}">
                    <i class="bi bi-book me-2"></i>Programmes
                </a>
                <a href="{{ route('students.index') }}" class="list-group-item list-group-item-action bg-transparent text-white {{ request()->routeIs('students*') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i>Students
                </a>
            </div>
        </div>
        <!-- Page Content -->
        <div id="page-content-wrapper" class="w-100">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="menu-toggle"><i class="bi bi-list"></i></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                    @auth
                                        <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                                    @endauth                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-gear"></i> Profile</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Logout</button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            <div class="container-fluid px-4">
                <!-- Breadcrumb -->
                @yield('breadcrumb')
                <!-- Notifications -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $("#menu-toggle").click(function(e) {
            e.preventDefault();
            $("#wrapper").toggleClass("toggled");
        });
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            $('.alert').alert('close');
        }, 5000);
    </script>
    @stack('scripts')
</body>
</html>