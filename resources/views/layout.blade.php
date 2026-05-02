<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KIU Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-dark: #222831;
            --bg-sidebar: #393E46;
            --accent: #00ADB5;
            --text-light: #EEEEEE;
            --text-muted: #ADB5BD;
            /* Brightened silver-gray */
        }

        /* 1. Global Styles */
        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .accent-color {
            color: var(--accent);
        }

        /* 2. Layout (Sidebar & Content) */
        #sidebar {
            background-color: var(--bg-sidebar);
            min-height: 100vh;
            width: 260px;
            position: fixed;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            z-index: 1000;
        }

        #content {
            margin-left: 260px;
            padding: 40px;
        }

        .university-logo {
            max-width: 140px;
            height: auto;
            object-fit: contain;
        }

        /* 3. Navigation Links */
        .nav-link {
            color: var(--text-light);
            font-weight: 500;
            padding: 12px 25px;
            margin: 4px 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            transition: 0.2s ease;
        }

        .nav-link i {
            font-size: 1.2rem;
            margin-right: 12px;
            color: var(--text-muted);
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--accent);
            background: rgba(0, 173, 181, 0.1);
        }

        .nav-link:hover i,
        .nav-link.active i {
            color: var(--accent);
        }

        /* 4. Cards & Buttons */
        .custom-card {
            background-color: var(--bg-sidebar);
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .btn-accent {
            background-color: var(--accent);
            color: var(--bg-dark);
            font-weight: 600;
            border: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-accent:hover {
            background-color: #00cbd3;
            transform: translateY(-2px);
        }

        /* 5. Status Buttons & Priority Badges (The "Vibrant" Fix) */
        .btn-done {
            background-color: rgba(0, 215, 102, 0.15) !important;
            color: #00D766 !important;
            border: 1px solid #00D766 !important;
            width: 100px;
            font-weight: 600;
        }

        .btn-pending {
            background-color: transparent !important;
            color: var(--text-muted) !important;
            border: 1px solid var(--text-muted) !important;
            width: 100px;
        }

        .priority-badge {
            padding: 5px 12px;
            border-radius: 6px;
            font-weight: 700;
            /* Bold for readability */
            font-size: 0.75rem;
            border: 1px solid currentColor;
            text-transform: uppercase;
            display: inline-block;
        }

        .priority-high {
            background: rgba(255, 76, 76, 0.2) !important;
            color: #ff4c4c !important;
        }

        .priority-medium {
            background: rgba(255, 204, 0, 0.2) !important;
            color: #ffcc00 !important;
        }

        .priority-low {
            background: rgba(0, 173, 181, 0.2) !important;
            color: #00ADB5 !important;
        }

        /* 6. Form Styling (Dark Theme Inputs) */
        .form-control,
        .form-select {
            background-color: var(--bg-sidebar) !important;
            color: var(--text-light) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
        }

        .form-control::placeholder {
            color: var(--text-muted) !important;
        }

        .input-group-text {
            background-color: var(--bg-sidebar) !important;
            color: var(--text-muted) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-right: none !important;
        }

        .input-group .form-control {
            border-left: none !important;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: var(--bg-sidebar) !important;
            color: #ffffff !important;
            border-color: var(--accent) !important;
            box-shadow: 0 0 0 0.25rem rgba(0, 173, 181, 0.25) !important;
        }

        .form-label {
            color: var(--text-light) !important;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            display: block;
            opacity: 0.9;
        }

        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23EEEEEE' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        }

        /* 7. Typography & Muted Text Management */
        .task-desc {
            color: var(--text-muted) !important;
            font-size: 0.85rem;
            line-height: 1.4;
        }

        /* This rule handles general text inside Login/Register cards */
        .custom-card p,
        .custom-card .small,
        .custom-card .text-muted {
            color: var(--text-muted) !important;
        }

        /* We exclude spans that are badges from the gray-out rule */
        .custom-card span:not(.priority-badge) {
            color: var(--text-muted) !important;
        }

        .custom-card .form-label {
            color: var(--accent) !important;
        }

        .custom-card a.accent-color {
            color: var(--accent) !important;
            font-weight: 600;
        }

        .custom-card a.accent-color:hover {
            text-decoration: underline !important;
            color: #00cbd3 !important;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <nav id="sidebar">
            <div class="logo-container text-center py-5">
                <a href="{{ route('tasks.index') }}">
                    <img src="{{ asset('images/kiu-logo.png') }}" alt="KIU Logo" class="university-logo" style="cursor: pointer;">
                </a>
                {{-- Optional: Make the title below it clickable too --}}
                <a href="{{ route('tasks.index') }}" class="text-decoration-none">
                    <h6 class="fw-bold mt-2 accent-color text-uppercase">Task Manager</h6>
                </a>
            </div>
            <div class="nav flex-column">
                <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}">
                    <i class="bi bi-collection-play"></i> Dashboard
                </a>
                <a href="{{ route('tasks.create') }}" class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-square-dotted"></i> New Task
                </a>
                <a href="#" class="nav-link"><i class="bi bi-calendar4-week"></i> Schedule</a>
                <div class="mt-auto mb-4 px-4">
                    <hr class="text-secondary opacity-25">
                    <a href="#" class="nav-link px-2 mt-2"><i class="bi bi-gear"></i> Settings</a>
                </div>
                <div class="mt-auto mb-4 px-4">
                    <hr class="text-secondary opacity-25">

                    <div class="nav-link px-2 mb-0" style="cursor: default; opacity: 1;">
                        <i class="bi bi-person-circle accent-color"></i>
                        <span class="small fw-bold">{{ auth()->user()->name ?? 'Guest' }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link px-2 w-100 text-start border-0 bg-transparent text-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <div id="content" class="w-100">
            @if(session('success'))
            <div class="alert btn-accent alert-dismissible fade show border-0" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @yield('content')
        </div>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>