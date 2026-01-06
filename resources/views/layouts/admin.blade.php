<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Learning Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        secondary: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        },
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'bounce-gentle': 'bounceGentle 2s infinite'
                    },
                    backdropBlur: {
                        'xs': '2px'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <div class="flex flex-col md:flex-row flex-grow">
        <!-- Sidebar -->
        <aside class="bg-secondary-900 text-white w-full md:w-64 flex-shrink-0">
            <div class="p-6">
                <a href="/" class="text-2xl font-bold text-primary-400 flex items-center space-x-2">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Learning Platform</span>
                </a>
            </div>

            <nav class="mt-6 px-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-secondary-800 transition-colors duration-200 @if(Request::is('admin/dashboard')) bg-secondary-800 @endif">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.courses') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-secondary-800 transition-colors duration-200 @if(Request::is('admin/courses')) bg-secondary-800 @endif">
                    <i class="fas fa-book mr-3"></i>
                    <span>Courses</span>
                </a>
                <a href="{{ route('admin.instructors') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-secondary-800 transition-colors duration-200 @if(Request::is('admin/instructors')) bg-secondary-800 @endif">
                    <i class="fas fa-chalkboard-teacher mr-3"></i>
                    <span>Instructors</span>
                </a>
                <a href="{{ route('admin.students') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-secondary-800 transition-colors duration-200 @if(Request::is('admin/students')) bg-secondary-800 @endif">
                    <i class="fas fa-user-graduate mr-3"></i>
                    <span>Students</span>
                </a>
                <a href="{{ route('admin.enrollments') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-secondary-800 transition-colors duration-200 @if(Request::is('admin/enrollments')) bg-secondary-800 @endif">
                    <i class="fas fa-file-alt mr-3"></i>
                    <span>Enrollments</span>
                </a>
                <a href="{{ route('admin.certificates') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-secondary-800 transition-colors duration-200 @if(Request::is('admin/certificates')) bg-secondary-800 @endif">
                    <i class="fas fa-certificate mr-3"></i>
                    <span>Certificates</span>
                </a>
                <a href="{{ route('admin.settings') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-secondary-800 transition-colors duration-200 @if(Request::is('admin/settings')) bg-secondary-800 @endif">
                    <i class="fas fa-cog mr-3"></i>
                    <span>Settings</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="flex items-center px-4 py-3 rounded-lg hover:bg-secondary-800 transition-colors duration-200 w-full text-left">
                        <i class="fas fa-sign-out-alt mr-3"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </nav>

            <div class="mt-auto p-4 border-t border-secondary-800">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-primary-500 flex items-center justify-center text-white font-medium">
                        {{ strtoupper(substr(session('admin_user'), 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-medium">{{ session('admin_user') }}</p>
                        <p class="text-sm text-secondary-300">{{ session('admin_role') }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm z-10">
                <div class="flex justify-between items-center p-4">
                    <div class="flex items-center">
                        <button class="md:hidden text-secondary-700 focus:outline-none mr-4" id="sidebar-toggle">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h1 class="text-xl font-semibold text-secondary-800">@yield('page-title', 'Dashboard')</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="/" class="text-secondary-600 hover:text-primary-600 transition-colors duration-200">
                            <i class="fas fa-home"></i>
                            <span class="ml-1">Back to Website</span>
                        </a>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Sidebar toggle for mobile
            $('#sidebar-toggle').click(function() {
                $('aside').toggleClass('hidden');
            });

            // Close sidebar when clicking on a link (mobile)
            $('aside nav a').click(function() {
                if ($(window).width() < 768) {
                    $('aside').addClass('hidden');
                }
            });

            // Close sidebar when clicking outside (mobile)
            $(document).click(function(event) {
                if ($(window).width() < 768 &&
                    !$(event.target).closest('aside').length &&
                    !$(event.target).closest('#sidebar-toggle').length) {
                    $('aside').addClass('hidden');
                }
            });
        });
    </script>
</body>
</html>