<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Admin Panel' }} - {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="http://127.0.0.1:8000/images/favicon.png" sizes="32x32"/>
    <!-- Bootstrap CSS (v5.3.3) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bs-body-font-family: 'Inter', sans-serif;
            --sidebar-width: 280px;
            --header-height: 64px;
        }

        body {
            font-family: var(--bs-body-font-family);
            background-color: var(--bs-secondary-bg);
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1040;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            background-color: var(--bs-body-bg);
            border-right: 1px solid var(--bs-border-color);
            display: flex;
            flex-direction: column;
        }
        
        #sidebar.collapsed {
            margin-left: calc(-1 * var(--sidebar-width));
        }

        /* Content Area */
        #content-wrapper {
            transition: margin 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        #content-wrapper.expanded {
            margin-left: 0;
        }

        /* Header Styling */
        .backend-header {
            height: var(--header-height);
            background-color: var(--bs-body-bg);
            border-bottom: 1px solid var(--bs-border-color);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .main-content {
            padding: 1.5rem;
            flex-grow: 1;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            #sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            #sidebar.show {
                margin-left: 0;
            }
            #content-wrapper {
                margin-left: 0;
            }
            /* Backdrop for mobile */
            .sidebar-backdrop {
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                background-color: rgba(0,0,0,0.5);
                z-index: 1035;
                display: none;
            }
            .sidebar-backdrop.show {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Mobile Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Sidebar Component -->
    <x-backend.sidebar />

    <!-- Main Wrapper -->
    <div id="content-wrapper">
        
        <!-- Header Component -->
        <x-backend.header />

        <!-- Main Content -->
        <main class="main-content">
            {{ $slot }}
        </main>
        
        <!-- Footer (Optional) -->
        <footer class="mt-auto py-3 bg-body border-top text-center text-muted small">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </footer>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Core UI Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const contentWrapper = document.getElementById('content-wrapper');
            const toggleBtns = document.querySelectorAll('.sidebar-toggle');
            const backdrop = document.getElementById('sidebarBackdrop');

            // Theme Toggle Logic
            const themeToggleBtn = document.getElementById('theme-toggle');
            const themeIcon = document.getElementById('theme-icon');
            
            const setTheme = (theme) => {
                document.documentElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('theme', theme);
                if (theme === 'dark') {
                    themeIcon.classList.remove('bi-moon');
                    themeIcon.classList.add('bi-sun');
                } else {
                    themeIcon.classList.remove('bi-sun');
                    themeIcon.classList.add('bi-moon');
                }
            };

            const savedTheme = localStorage.getItem('theme') || 'light';
            setTheme(savedTheme);

            if(themeToggleBtn) {
                themeToggleBtn.addEventListener('click', () => {
                    const currentTheme = document.documentElement.getAttribute('data-bs-theme');
                    setTheme(currentTheme === 'dark' ? 'light' : 'dark');
                });
            }

            // Sidebar Toggle Logic
            const toggleSidebar = () => {
                if (window.innerWidth >= 992) {
                    sidebar.classList.toggle('collapsed');
                    contentWrapper.classList.toggle('expanded');
                } else {
                    sidebar.classList.toggle('show');
                    backdrop.classList.toggle('show');
                }
            };

            toggleBtns.forEach(btn => btn.addEventListener('click', toggleSidebar));
            if(backdrop) {
                backdrop.addEventListener('click', toggleSidebar);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
