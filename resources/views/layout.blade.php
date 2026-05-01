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
            --text-muted: #9BA4B5;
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

        /* 3. Navigation */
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

        /* 4. Components (Cards & Buttons) */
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

        /* 5. Status & Priority Badges */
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
            font-weight: 600;
            font-size: 0.75rem;
            border: 1px solid currentColor;
            text-transform: uppercase;
        }

        .priority-high {
            background: rgba(255, 76, 76, 0.2);
            color: #ff4c4c;
        }

        .priority-medium {
            background: rgba(255, 204, 0, 0.2);
            color: #ffcc00;
        }

        .priority-low {
            background: rgba(0, 173, 181, 0.2);
            color: #00ADB5;
        }

        /* 6. Form Inputs (The Dark Theme Fix) */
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
            /* Make them the same bright white as main text */
            font-weight: 600 !important;
            font-size: 0.8rem !important;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            display: block;
            opacity: 0.9;
            /* Slight transparency so it's not "piercing" white, but very readable */
        }

        /* Fix for select arrow color */
        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23EEEEEE' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        }

        .task-desc {
            color: #ADB5BD !important;
            font-size: 0.85rem;
            line-height: 1.4;
        }

        /* Ensure that when you type in the Description box, the text is white */
        textarea.form-control {
            color: var(--text-light) !important;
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