<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Learning Platform')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
<body class="bg-gradient-to-br from-secondary-50 to-white min-h-screen flex flex-col">
    <!-- Header -->
    <header class="bg-white/80 backdrop-blur-md border-b border-secondary-200/50 shadow-sm z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-primary-600 flex items-center space-x-2">
                <i class="fas fa-graduation-cap"></i>
                <span>Learning Platform</span>
            </a>

            <nav class="hidden md:flex space-x-8">
                <a href="/" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">Home</a>
                <a href="/about" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">About</a>
                <a href="#" onclick="alert('Coming Soon!')" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">Courses</a>
                <a href="#" onclick="alert('Coming Soon!')" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">Instructors</a>
                <a href="/contact" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">Contact</a>
                <a href="/admin/login" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">Admin</a>
            </nav>

            <div class="hidden md:flex space-x-4">
                <a href="#" onclick="alert('Coming Soon!')" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">Sign In</a>
                <a href="#" onclick="alert('Coming Soon!')" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">Sign Up</a>
            </div>

            <button class="md:hidden text-secondary-700 focus:outline-none" id="mobile-menu-button">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>

        <!-- Mobile menu -->
        <div class="md:hidden hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="/" class="block px-3 py-2 text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 rounded-md transition-colors duration-200">Home</a>
                <a href="/about" class="block px-3 py-2 text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 rounded-md transition-colors duration-200">About</a>
                <a href="#" onclick="alert('Coming Soon!')" class="block px-3 py-2 text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 rounded-md transition-colors duration-200">Courses</a>
                <a href="#" onclick="alert('Coming Soon!')" class="block px-3 py-2 text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 rounded-md transition-colors duration-200">Instructors</a>
                <a href="/contact" class="block px-3 py-2 text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 rounded-md transition-colors duration-200">Contact</a>
                <a href="/admin/login" class="block px-3 py-2 text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 rounded-md transition-colors duration-200">Admin</a>
                <a href="#" onclick="alert('Coming Soon!')" class="block px-3 py-2 text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 rounded-md transition-colors duration-200">Sign In</a>
                <a href="#" onclick="alert('Coming Soon!')" class="block px-3 py-2 text-base font-medium text-white bg-primary-600 hover:bg-primary-700 rounded-md transition-colors duration-200">Sign Up</a>
            </div>
        </div>
    </header>

    <!-- Main content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-secondary-900 to-secondary-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-primary-400">Learning Platform</h3>
                    <p class="text-secondary-200">Empowering learners through innovative education technology.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-white hover:text-primary-400 transition-colors duration-200">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-white hover:text-primary-400 transition-colors duration-200">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-white hover:text-primary-400 transition-colors duration-200">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-white hover:text-primary-400 transition-colors duration-200">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="text-lg font-semibold text-primary-400 mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-secondary-200 hover:text-white transition-colors duration-200">Home</a></li>
                        <li><a href="/about" class="text-secondary-200 hover:text-white transition-colors duration-200">About Us</a></li>
                        <li><a href="#" onclick="alert('Coming Soon!')" class="text-secondary-200 hover:text-white transition-colors duration-200">Courses</a></li>
                        <li><a href="#" onclick="alert('Coming Soon!')" class="text-secondary-200 hover:text-white transition-colors duration-200">Instructors</a></li>
                        <li><a href="/contact" class="text-secondary-200 hover:text-white transition-colors duration-200">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold text-primary-400 mb-4">Services</h4>
                    <ul class="space-y-2">
                        <li><a href="#" onclick="alert('Coming Soon!')" class="text-secondary-200 hover:text-white transition-colors duration-200">Online Courses</a></li>
                        <li><a href="#" onclick="alert('Coming Soon!')" class="text-secondary-200 hover:text-white transition-colors duration-200">Certification</a></li>
                        <li><a href="#" onclick="alert('Coming Soon!')" class="text-secondary-200 hover:text-white transition-colors duration-200">Career Development</a></li>
                        <li><a href="#" onclick="alert('Coming Soon!')" class="text-secondary-200 hover:text-white transition-colors duration-200">Corporate Training</a></li>
                        <li><a href="#" onclick="alert('Coming Soon!')" class="text-secondary-200 hover:text-white transition-colors duration-200">Consulting</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold text-primary-400 mb-4">Contact Us</h4>
                    <ul class="space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-2"></i>
                            <span class="text-secondary-200">123 Education Street, Knowledge City, LC 12345</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-2"></i>
                            <span class="text-secondary-200">(123) 456-7890</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-2"></i>
                            <span class="text-secondary-200">info@learning.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-secondary-700/50 mt-8 pt-8 text-center text-secondary-300">
                <p>&copy; {{ date('Y') }} Learning Platform. All rights reserved.</p>
                <p class="mt-2 text-sm">Made with ❤️ by LaraCopilot</p>
            </div>
        </div>
    </footer>

    <script>
        $(document).ready(function() {
            // Mobile menu toggle
            $('#mobile-menu-button').click(function() {
                $('#mobile-menu').toggleClass('hidden');
            });

            // Close mobile menu when clicking on a link
            $('#mobile-menu a').click(function() {
                $('#mobile-menu').addClass('hidden');
            });
        });
    </script>
</body>
</html>