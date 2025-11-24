<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | MyPiketMuh Admin Panel</title>

    <link rel="icon" type="image/png" href="{{ asset('images/school-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/school-logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-<masukkan-integrity-jika-diperlukan>" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 dark:bg-gray-900 font-sans text-gray-800 dark:text-gray-200">

    <!-- Flicker-free dark-mode -->
    <script>
        (function() {
            const stored = localStorage.theme;
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <!-- Top Bar -->
    <header
        class="fixed top-0 left-0 right-0 z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur-lg border-b border-gray-200 dark:border-gray-700">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <!-- Left: Logo & Toggle -->
                <div class="flex items-center gap-3">
                    <button data-drawer-target="sidebar" data-drawer-toggle="sidebar" aria-controls="sidebar"
                        class="inline-flex items-center p-2 rounded-lg text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-primary-500 lg:hidden">
                        <i class="fas fa-bars"></i>
                    </button>

                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                        <div
                            class="w-9 h-9 rounded-lg bg-primary-600 flex items-center justify-center text-white shadow overflow-hidden">
                            <img src="{{ $setting->site_logo ? asset('storage/' . $setting->site_logo) : asset('images/logo.png') }}"
                                alt="Logo" class="w-9 h-9 object-contain">
                        </div>

                        <div class="flex flex-col leading-tight">
                            <span class="hidden sm:inline text-lg font-semibold text-gray-900 dark:text-white">
                                {{ $setting->site_title }}
                            </span>

                            <span class="hidden sm:inline text-xs text-gray-500 dark:text-gray-400">
                                {{ $setting->site_description ?? 'No description' }}
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Right: User & Dark Toggle -->
                <div class="flex items-center gap-3">
                    <!-- Dark Mode Toggle -->
                    <button id="theme-toggle"
                        class="text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 focus:outline-none">
                        <i id="theme-icon" class="fas fa-moon text-lg"></i>
                    </button>

                    <span class="hidden sm:block text-sm text-gray-600 dark:text-gray-400">Hi, <span
                            class="font-medium text-gray-900 dark:text-white">{{ Auth::user()->name }}</span></span>
                    <button id="user-menu-button" data-dropdown-toggle="user-dropdown"
                        class="flex items-center justify-center w-9 h-9 rounded-full bg-primary-100 dark:bg-primary-900 text-primary-700 dark:text-primary-300 hover:bg-primary-200 dark:hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <i class="fas fa-user"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- User Dropdown -->
        <div id="user-dropdown"
            class="hidden z-50 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-700">
            <div class="px-4 py-3">
                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email }}</p>
            </div>
            <ul class="py-1 text-sm text-gray-700 dark:text-gray-300">
                <li>
                    <a href="{{ route('admin.profile') }}"
                        class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                        <i class="fas fa-user-circle w-4"></i> Profil
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.settings.index') }}"
                        class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                        <i class="fas fa-cog w-4"></i> Pengaturan
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" class="w-full" id="logout-form">
                        @csrf
                        <button type="button" onclick="confirmLogout()"
                            class="flex items-center gap-2 w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <i class="fas fa-sign-out-alt w-4"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-screen pt-16 transition-transform -translate-x-full bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-700 lg:translate-x-0">
        <div class="h-full px-3 pb-4 overflow-y-auto flex flex-col">

            <!-- Nav -->
            <nav class="space-y-2 flex-1">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-400 group {{ request()->routeIs('admin.dashboard') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400' : '' }}">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <a href="{{ route('admin.teachers.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-400 group {{ request()->routeIs('admin.teachers.*') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400' : '' }}">
                    <i class="fas fa-chalkboard-teacher w-5"></i>
                    <span class="font-medium">Guru</span>
                </a>

                <a href="{{ route('admin.classrooms.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-400 group {{ request()->routeIs('admin.classrooms.*') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400' : '' }}">
                    <i class="fas fa-school w-5"></i>
                    <span class="font-medium">Kelas</span>
                </a>

                <a href="{{ route('admin.absences.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-400 group {{ request()->routeIs('admin.absences.*') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400' : '' }}">
                    <i class="fas fa-clipboard-list w-5"></i>
                    <span class="font-medium">Absensi</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-400 group {{ request()->routeIs('admin.users.*') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400' : '' }}">
                    <i class="fas fa-users w-5"></i>
                    <span class="font-medium">Pengguna</span>
                </a>

                <!-- Dropdown untuk Ekspor dan Import Data -->
                <div class="relative">
                    <button
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-400 group {{ request()->routeIs('admin.exports.*', 'admin.import') ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400' : '' }}"
                        onclick="toggleDropdown(event)">
                        <i class="fas fa-file w-5"></i>
                        <span class="font-medium">Data</span>
                        <i class="fas fa-chevron-down ml-2"></i>
                    </button>
                    <div id="dropdownMenu"
                        class="absolute left-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg hidden">
                        <a href="{{ route('admin.exports.form') }}"
                            class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-400">
                            <i class="fas fa-file-export mr-2"></i> Ekspor Data
                        </a>
                        <a href="{{ route('admin.import') }}"
                            class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-400">
                            <i class="fas fa-file-import mr-2"></i> Import Data
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Footer Sidebar -->
            <div class="mt-auto pt-4 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-3 px-3 py-2">
                    <div
                        class="w-9 h-9 rounded-full bg-primary-100 dark:bg-primary-900 text-primary-700 dark:text-primary-300 flex items-center justify-center font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="leading-tight">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                        <span class="text-xs text-gray-500 dark:text-gray-400">Administrator</span>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="lg:ml-64 pt-16 min-h-screen">
        <div class="p-4 sm:p-6 lg:p-8">

            <!-- Include Alerts Component -->
            {{-- @include('components.alerts') --}}

            <!-- Content -->
            <div
                class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 sm:p-6">
                @yield('content')
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>

    <!-- Include SweetAlert Component -->
    @include('components.sweetalert')

    <script>
        // Dark mode toggle
        const themeToggle = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');

        function updateIcon() {
            if (document.documentElement.classList.contains('dark')) {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            } else {
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
            }
        }
        updateIcon();

        themeToggle.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
            localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
            updateIcon();
        });

        // Auto-hide alerts
        setTimeout(() => {
            ['alert-success', 'alert-error', 'alert-warning'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.style.display = 'none';
            });
        }, 3000);

        function toggleDropdown(event) {
            event.preventDefault();
            document.getElementById('dropdownMenu').classList.toggle('hidden');
        }
    </script>
</body>

</html>
