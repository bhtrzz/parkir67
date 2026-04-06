<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - 67 Parkir')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --sidebar-width: 250px;
            --sidebar-bg: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }

        .admin-wrapper {
            display: flex;
            height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            border-right: 1px solid #dee2e6;
            overflow-y: auto;
            position: fixed;
            height: 100vh;
        }

        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid #dee2e6;
            margin-bottom: 1rem;
        }

        .sidebar-brand h5 {
            margin: 0;
            color: var(--primary-color);
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-nav li {
            margin: 0;
        }

        .sidebar-nav a {
            display: block;
            padding: 0.75rem 1.5rem;
            color: #495057;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-nav a:hover {
            background-color: #e9ecef;
            color: var(--primary-color);
            border-left-color: var(--primary-color);
        }

        .sidebar-nav a.active {
            background-color: #e7f1ff;
            color: var(--primary-color);
            border-left-color: var(--primary-color);
            font-weight: 500;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .admin-header {
            background: white;
            border-bottom: 1px solid #dee2e6;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header-user img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        /* Content Area */
        .content-area {
            flex: 1;
            overflow-y: auto;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                z-index: 1000;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .admin-header {
                padding: 1rem;
            }
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 8px;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            font-weight: 500;
        }

        /* Tables */
        .table-responsive {
            border-radius: 8px;
        }

        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        /* Alerts */
        .alert {
            border-radius: 6px;
        }

        /* Buttons */
        .btn {
            border-radius: 6px;
            font-weight: 500;
        }

        /* Badges */
        .badge {
            padding: 0.4rem 0.8rem;
            font-size: 0.75rem;
            font-weight: 500;
        }
    </style>
    
    @yield('extra-css')
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand">
                <h5><i class="fas fa-parking"></i> 67 Parkir</h5>
                <small class="text-muted">Admin Panel</small>
            </div>
            
            <ul class="sidebar-nav">
                <li>
                    <a href="{{ route('admin.dashboard') }}" 
                       class="@if(Route::currentRouteName() == 'admin.dashboard') active @endif">
                        <i class="fas fa-chart-line me-2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.parkirs') }}"
                       class="@if(Route::currentRouteName() == 'admin.parkirs') active @endif">
                        <i class="fas fa-car me-2"></i> Data Parkir
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.slots.index') }}"
                       class="@if(Route::currentRouteName() == 'admin.slots.index') active @endif">
                        <i class="fas fa-square me-2"></i> Manajemen Slot
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.audit_logs') }}"
                       class="@if(Route::currentRouteName() == 'admin.audit_logs') active @endif">
                        <i class="fas fa-history me-2"></i> Audit Log
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reports.index') }}"
                       class="@if(Route::currentRouteName() == 'admin.reports.index') active @endif">
                        <i class="fas fa-download me-2"></i> Export Laporan
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.users.index') }}"
                       class="@if(Route::currentRouteName() == 'admin.users.index') active @endif">
                        <i class="fas fa-users me-2"></i> Manajemen User
                    </a>
                </li>
                
                <hr class="my-3">
                
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger p-0"
                                style="display: block; width: 100%; text-align: left; padding: 0.75rem 1.5rem !important; border: none; background: none;">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="admin-header">
                <div>
                    <button class="btn btn-sm btn-outline-secondary d-md-none" id="toggleSidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
                
                <div class="header-user">
                    <div style="text-align: right;">
                        <div class="small text-muted">Logged in as</div>
                        <strong>{{ Auth::user()->name }}</strong>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=random" alt="avatar">
                </div>
            </div>

            <!-- Content Area -->
            <div class="content-area">
                @if($errors->any())
                    <div class="container-fluid p-4">
                        <div class="alert alert-danger alert-dismissible fade show">
                            <strong>Error!</strong>
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                @endif

                @if(session('success'))
                    <div class="container-fluid p-4">
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle sidebar on mobile
        document.getElementById('toggleSidebar')?.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });

        // Close sidebar when clicking outside
        document.addEventListener('click', function(e) {
            const sidebar = document.querySelector('.sidebar');
            const toggle = document.getElementById('toggleSidebar');
            if (sidebar && toggle && !sidebar.contains(e.target) && !toggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    </script>

    @yield('extra-js')
</body>
</html>
