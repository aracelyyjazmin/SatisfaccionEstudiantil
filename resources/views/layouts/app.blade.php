<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Encuestas Institucionales</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjMyIiBoZWlnaHQ9IjMyIiByeD0iOCIgZmlsbD0iIzM3NzNkYyIvPgo8cGF0aCBkPSJNOCAxMGg0djJIOHYtMnptMCA0aDR2Mkg4di0yem0wIDRoNHYySDh2LTJ6bTggLThoNHYyaC00di0yem0wIDRoNHYyaC00di0yem0wIDRoNHYyaC00di0yem04IC04aDR2MmgtNHYtMnptMCA0aDR2MmgtNHYtMnptMCA0aDR2MmgtNHYtMnoiIGZpbGw9IndoaXRlIi8+Cjwvc3ZnPgo=">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style type="text/tailwindcss">
        @layer base {
            html {
                font-family: 'Poppins', sans-serif;
            }
        }
        
        .gradient-bg {
            @apply bg-gradient-to-r from-blue-700 to-indigo-800;
        }
        
        .btn-primary {
            @apply px-6 py-2 rounded-lg bg-blue-700 text-white font-medium hover:bg-blue-800 transition duration-300 ease-in-out;
        }
        
        .nav-link {
            @apply text-gray-700 hover:text-blue-700 transition duration-300;
        }
        
        .form-input {
            @apply w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent;
        }
        
        .btn-login {
            @apply px-4 py-2 rounded-md bg-blue-700 text-white font-medium hover:bg-blue-800 transition duration-300 ease-in-out;
        }
        
        /* Dropdown animation classes */
        .opacity-0 {
            opacity: 0;
        }
        
        .opacity-100 {
            opacity: 1;
        }
        
        .scale-95 {
            transform: scale(0.95);
        }
        
        .scale-100 {
            transform: scale(1);
        }
        
        #login-dropdown {
            transition: opacity 150ms ease-in-out, transform 150ms ease-in-out;
            transform-origin: top right;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <!-- Header -->
    <header class="bg-white shadow-md fixed top-0 left-0 right-0 z-50">
        <!-- Top Bar with Login -->
        <div class="bg-gray-800 text-white py-2">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex justify-end items-center">
                <div class="flex items-center space-x-4">
                    <div class="hidden md:flex items-center space-x-2">
                        <i class="fas fa-user-circle text-blue-400"></i>
                        <span class="text-sm">Acceso Institucional</span>
                    </div>
                    
                    <!-- Login/Register Dropdown -->
                    <div class="relative">
                        @auth
                            <div class="flex items-center space-x-3">
                                <span class="text-sm font-medium">{{ Auth::user()->nombre }} {{ Auth::user()->apellido }}</span>
                                <a href="{{ route('dashboard') }}" class="text-sm text-white hover:text-blue-300 transition duration-300">
                                    <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
                                </a>
                                <form action="{{ route('logout') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-sm text-white hover:text-red-300 transition duration-300">
                                        <i class="fas fa-sign-out-alt mr-1"></i> Cerrar Sesión
                                    </button>
                                </form>
                            </div>
                        @else
                            <button id="login-button" class="flex items-center text-sm font-medium bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-opacity-50 transition duration-150 ease-in-out shadow-sm">
                                <i class="fas fa-user-circle mr-1"></i>
                                <span>Iniciar Sesión</span>
                                <i class="fas fa-chevron-down ml-1 text-xs"></i>
                            </button>
                            
                            <!-- Login Form Dropdown -->
                            <div id="login-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl py-1 z-50 border border-gray-100 transform transition-all duration-300">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <div class="flex items-center justify-center mb-2">
                                        <div class="bg-blue-600 text-white p-2 rounded-full shadow-md">
                                            <i class="fas fa-user-circle text-xl"></i>
                                        </div>
                                    </div>
                                    <h3 class="text-center text-gray-800 font-bold">Acceso Institucional</h3>
                                </div>
                                <form class="px-5 py-4" action="{{ route('login') }}" method="POST">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico o Usuario</label>
                                        <div class="relative rounded-md shadow-sm">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <i class="fas fa-user text-gray-400"></i>
                                            </div>
                                            <input type="text" name="email" id="email" 
                                                class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out" 
                                                placeholder="usuario@institucion.edu o nombre_usuario" required>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
                                        <div class="relative rounded-md shadow-sm">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <i class="fas fa-lock text-gray-400"></i>
                                            </div>
                                            <input type="password" name="password" id="password" 
                                                class="pl-10 block w-full px-3 py-2 border border-gray-300 rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out" 
                                                placeholder="********" required>
                                        </div>
                                    </div>
                                    <div class="flex items-center mb-4">
                                        <input type="checkbox" name="remember" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded transition duration-150 ease-in-out" id="remember">
                                        <label for="remember" class="ml-2 block text-sm text-gray-700">Recordarme</label>
                                    </div>
                                    @if(session('error'))
                                        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 mb-4 rounded-r-md shadow-sm" role="alert">
                                            <div class="flex">
                                                <div class="flex-shrink-0">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                </div>
                                                <div class="ml-3">
                                                    <p class="text-sm">{{ session('error') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <button type="submit" class="w-full flex justify-center items-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out shadow-md">
                                        <i class="fas fa-sign-in-alt mr-2"></i>
                                        Iniciar Sesión
                                    </button>
                                </form>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Navigation -->
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center">
                        <i class="fas fa-chart-bar text-blue-700 text-3xl mr-3"></i>
                        <span class="text-xl font-bold text-gray-800">Análisis<span class="text-blue-700">Estudiantil</span></span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ url('/') }}" class="nav-link font-medium">Inicio</a>
                    <a href="{{ route('surveys.index') }}" class="nav-link font-medium">Encuestas</a>
                    <a href="{{ route('about') }}" class="nav-link font-medium">Sobre Nosotros</a>
                    @auth
                        @if(Auth::user()->rol === 'profesor')
                            <a href="{{ route('surveys.mysurveys') }}" class="nav-link font-medium">Mis Encuestas</a>
                        @endif
                    @endauth
                </nav>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button type="button" class="text-gray-500 hover:text-gray-600 focus:outline-none focus:text-gray-600" aria-label="Toggle menu" id="mobile-menu-button">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Navigation -->
            <div class="hidden md:hidden" id="mobile-menu">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="{{ url('/') }}" class="block px-3 py-2 rounded-md text-base font-medium nav-link">Inicio</a>
                    <a href="{{ route('surveys.index') }}" class="block px-3 py-2 rounded-md text-base font-medium nav-link">Encuestas</a>
                    <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md text-base font-medium nav-link">Sobre Nosotros</a>
                    @auth
                        @if(Auth::user()->rol === 'profesor')
                            <a href="{{ route('surveys.mysurveys') }}" class="block px-3 py-2 rounded-md text-base font-medium nav-link">Mis Encuestas</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Sobre la Plataforma</h3>
                    <p class="text-gray-300">Sistema institucional de Análisis de Satisfacción Estudiantil con inteligencia artificial para evaluar y mejorar la calidad educativa de su institución.</p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Enlaces Rápidos</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Inicio</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Cuestionarios</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Análisis</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Reportes</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contacto</h3>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-2 text-blue-400"></i>
                            <a href="mailto:info@analisisestudiantil.com" class="text-gray-300 hover:text-white transition duration-300">info@analisisestudiantil.com</a>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-2 text-blue-400"></i>
                            <span class="text-gray-300">+123 456 7890</span>
                        </li>
                    </ul>
                    <div class="mt-4 flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-white transition duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white transition duration-300">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white transition duration-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white transition duration-300">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Análisis Estudiantil. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
        
        // Login dropdown toggle with optimized animation
        const loginButton = document.getElementById('login-button');
        const loginDropdown = document.getElementById('login-dropdown');
        
        if (loginButton && loginDropdown) {
            loginButton.addEventListener('click', function(e) {
                e.stopPropagation();
                
                if (loginDropdown.classList.contains('hidden')) {
                    // Show dropdown with immediate animation
                    loginDropdown.classList.remove('hidden');
                    loginDropdown.classList.add('opacity-0', 'scale-95');
                    requestAnimationFrame(() => {
                        loginDropdown.classList.remove('opacity-0', 'scale-95');
                        loginDropdown.classList.add('opacity-100', 'scale-100');
                    });
                } else {
                    // Hide dropdown immediately
                    loginDropdown.classList.add('hidden');
                }
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {                
                if (loginDropdown && !loginButton.contains(event.target) && !loginDropdown.contains(event.target) && !loginDropdown.classList.contains('hidden')) {
                    // Hide dropdown immediately
                    loginDropdown.classList.add('hidden');
                }
            });
            
            // Focus first input when dropdown is shown
            loginButton.addEventListener('click', function() {
                requestAnimationFrame(() => {
                    if (!loginDropdown.classList.contains('hidden')) {
                        const emailInput = document.getElementById('email');
                        if (emailInput) emailInput.focus();
                    }
                });
            });
        }
    </script>
    
    <!-- Scripts de las vistas hijas -->
    @yield('scripts')
</body>
</html>